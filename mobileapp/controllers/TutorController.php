<?php
// controllers/TutorController.php - Tutor operations on the shared tutors, tutor_skills, leads and lead_assignments tables.

class TutorController {

    private static function tutor($pdo, $tutorId) {
        $stmt = $pdo->prepare('SELECT * FROM tutors WHERE tutor_id = ?');
        $stmt->execute([$tutorId]);
        return $stmt->fetch();
    }

    private static function requireLive($pdo, $tutorId) {
        $t = self::tutor($pdo, $tutorId);
        return $t && $t['interviewed_flg'] === 'Yes' ? true : apiResponse(false, 'Your profile goes LIVE after the interview. Finish the checklist to see leads.', ['code' => 'tutor_not_live'], 403);
    }

    private static function listInput($request, $keys, $maxItems, $maxLen) {
        foreach ($keys as $key) {
            if (!isset($request[$key])) continue;
            $items = is_array($request[$key]) ? $request[$key] : explode(',', (string)$request[$key]);
            $items = array_values(array_unique(array_filter(array_map(function ($v) { return trim((string)$v); }, $items), 'strlen')));
            if (count($items) > $maxItems || mb_strlen(implode(', ', $items)) > $maxLen) return false;
            return $items;
        }
        return [];
    }

    public static function getChecklist($pdo, $request) {
        $t = self::tutor($pdo, (int)$request['tutor_id']);
        if (!$t) return apiResponse(false, 'Tutor not found', [], 404);
        $steps = [
            ['key' => 'profile_setup', 'title' => 'Basics & rate', 'description' => 'Name, bio, hourly rate', 'done' => (bool)$t['profile_setup']],
            ['key' => 'subjects_setup', 'title' => 'Subjects, classes & boards', 'description' => 'Same catalogue students search', 'done' => (bool)$t['subjects_setup']],
            ['key' => 'availability_setup', 'title' => 'Availability & radius', 'description' => 'When and how far you teach', 'done' => (bool)$t['availability_setup']],
            ['key' => 'agreement_accepted', 'title' => 'Agreement check', 'description' => 'Then we call you within 48 hrs', 'done' => (bool)$t['agreement_accepted']],
        ];
        $done = count(array_filter(array_column($steps, 'done')));
        return ['success' => true, 'progress_percent' => $done * 25, 'live' => $t['interviewed_flg'] === 'Yes', 'checklist' => $steps];
    }

    // Writes to tutor_skills (what the website search reads) instead of overwriting the public bio.
    public static function updateSubjects($pdo, $request) {
        $tutorId = (int)$request['tutor_id'];
        $skillIds = self::listInput($request, ['skill_ids'], 30, 400);
        $names = self::listInput($request, ['subjects'], 30, 1000);
        $classes = self::listInput($request, ['classes'], 20, 255);
        $boards = self::listInput($request, ['boards'], 10, 255);
        if ($skillIds === false || $names === false || $classes === false || $boards === false || (!$skillIds && !$names) || !$classes) {
            return apiResponse(false, 'Pick at least one subject and one class (max 30 subjects)', [], 422);
        }
        if ($skillIds && array_filter($skillIds, function ($v) { return !ctype_digit($v); })) return apiResponse(false, 'skill_ids must be integers', [], 422);
        if ($skillIds) {
            $stmt = $pdo->prepare('SELECT skill_id FROM skills WHERE skill_id IN (' . implode(',', array_fill(0, count($skillIds), '?')) . ')');
            $stmt->execute($skillIds);
        } else {
            $stmt = $pdo->prepare('SELECT MIN(skill_id) AS skill_id FROM skills WHERE skill_name IN (' . implode(',', array_fill(0, count($names), '?')) . ') GROUP BY skill_name');
            $stmt->execute($names);
        }
        $resolved = array_map('intval', array_column($stmt->fetchAll(), 'skill_id'));
        $expected = $skillIds ? count($skillIds) : count($names);
        if (count($resolved) !== $expected) return apiResponse(false, 'One or more subjects are not in the catalogue', [], 422);

        $pdo->beginTransaction();
        try {
            $pdo->prepare('DELETE FROM tutor_skills WHERE tutor_id = ?')->execute([$tutorId]);
            $insert = $pdo->prepare('INSERT INTO tutor_skills (tutor_id, skill_id) VALUES (?, ?)');
            foreach ($resolved as $skillId) $insert->execute([$tutorId, $skillId]);
            $pdo->prepare('UPDATE tutors SET teach_classes = ?, teach_boards = ?, subjects_setup = 1 WHERE tutor_id = ?')->execute([implode(', ', $classes), $boards ? implode(', ', $boards) : null, $tutorId]);
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        return ['success' => true, 'message' => 'Subjects updated', 'skill_ids' => $resolved];
    }

    public static function updateAvailability($pdo, $request) {
        $tutorId = (int)$request['tutor_id'];
        $slots = self::listInput($request, ['available_slots', 'slots'], 30, 100);
        $radius = (int)($request['radius_km'] ?? $request['travel_radius_km'] ?? 6);
        $rate = isset($request['hourly_rate']) ? (float)$request['hourly_rate'] : null;
        if ($slots === false || !$slots || $radius < 1 || $radius > 50 || ($rate !== null && ($rate < 1 || $rate > 100000))) {
            return apiResponse(false, 'Slots (max 100 chars total) and a 1-50 km radius are required', [], 422);
        }
        $stmt = $pdo->prepare('UPDATE tutors SET available_slots = ?, travel_radius_km = ?, hourly_rate = COALESCE(?, hourly_rate), availability_setup = 1 WHERE tutor_id = ?');
        $stmt->execute([implode(', ', $slots), $radius, $rate !== null ? (string)round($rate) : null, $tutorId]);
        return ['success' => true, 'message' => 'Availability updated'];
    }

    public static function acceptAgreement($pdo, $request) {
        if (empty($request['accepted']) || $request['accepted'] === 'false') return apiResponse(false, 'You must accept the tutor agreement', [], 422);
        $pdo->prepare('UPDATE tutors SET agreement_accepted = 1 WHERE tutor_id = ?')->execute([(int)$request['tutor_id']]);
        return ['success' => true, 'message' => 'Agreement accepted. Our team will call you within 48 hours.'];
    }

    // Open marketplace leads: CRM leads and app requirements, never another parent's direct demo request.
    private static function leadVisibilitySql() {
        return "l.lead_status = 1 AND (l.mobile_lead_type IS NULL OR l.mobile_lead_type = 'requirement')";
    }

    private static function formatLead($l) {
        return [
            'lead_id' => (int)$l['lead_id'],
            'subject_class' => trim(($l['subject'] ?: '') . ' · ' . ($l['lead_class'] ?: ''), ' ·'),
            'board' => $l['edu_board'] ?: null,
            'location' => null,
            'distance_km' => null,
            'budget' => $l['rate'] ?: null,
            'timing' => $l['regular_class_time'] ?: null,
            // CRM remarks are staff notes; only parent-written app requirements expose them.
            'remarks' => $l['mobile_lead_type'] === 'requirement' ? $l['remarks'] : null,
            'posted_at' => $l['created_date'] ? date('c', (int)$l['created_date']) : null,
            'match_score' => null,
            'seconds_remaining' => null
        ];
    }

    public static function getMatchingLeads($pdo, $request) {
        $tutorId = (int)$request['tutor_id'];
        $live = self::requireLive($pdo, $tutorId);
        if ($live !== true) return $live;
        $page = max(1, min(20, (int)($request['page'] ?? 1)));
        $stmt = $pdo->prepare("SELECT l.lead_id, l.subject, l.lead_class, l.edu_board, l.rate, l.regular_class_time, l.remarks, l.created_date, l.mobile_lead_type,
                EXISTS (SELECT 1 FROM lead_assignments a WHERE a.lead_id = l.lead_id AND a.tutor_id = ? AND a.bid_amount IS NOT NULL) AS already_bid,
                (SELECT AVG(a2.bid_amount) FROM lead_assignments a2 WHERE a2.lead_id = l.lead_id AND a2.bid_amount IS NOT NULL) AS avg_bid
            FROM leads l
            WHERE " . self::leadVisibilitySql() . " AND NOT EXISTS (SELECT 1 FROM mobile_lead_skips k WHERE k.tutor_id = ? AND k.lead_id = l.lead_id)
            ORDER BY l.lead_id DESC LIMIT 20 OFFSET " . (($page - 1) * 20));
        $stmt->execute([$tutorId, $tutorId]);
        $leads = [];
        foreach ($stmt->fetchAll() as $l) $leads[] = self::formatLead($l) + ['already_bid' => (bool)$l['already_bid'], 'avg_bid' => $l['avg_bid'] !== null ? round((float)$l['avg_bid']) : null];
        return ['success' => true, 'page' => $page, 'leads' => $leads];
    }

    public static function getLeadDetails($pdo, $request) {
        $tutorId = (int)$request['tutor_id'];
        $live = self::requireLive($pdo, $tutorId);
        if ($live !== true) return $live;
        $stmt = $pdo->prepare('SELECT l.* FROM leads l WHERE l.lead_id = ? AND ' . self::leadVisibilitySql());
        $stmt->execute([(int)($request['lead_id'] ?? 0)]);
        $lead = $stmt->fetch();
        if (!$lead) return apiResponse(false, 'Lead not found', [], 404);
        $bid = $pdo->prepare('SELECT bid_amount, pitch FROM lead_assignments WHERE lead_id = ? AND tutor_id = ? AND bid_amount IS NOT NULL LIMIT 1');
        $bid->execute([$lead['lead_id'], $tutorId]);
        $mine = $bid->fetch();
        $avg = $pdo->prepare('SELECT AVG(bid_amount) FROM lead_assignments WHERE lead_id = ? AND bid_amount IS NOT NULL');
        $avg->execute([$lead['lead_id']]);
        $avgBid = $avg->fetchColumn();
        return ['success' => true, 'lead' => self::formatLead($lead) + [
            'id' => (int)$lead['lead_id'],
            'avg_bid' => $avgBid !== null ? round((float)$avgBid) : null,
            'my_bid' => $mine ? ['amount' => (float)$mine['bid_amount'], 'pitch' => $mine['pitch']] : null,
            'match_reason' => null
        ]];
    }

    public static function skipLead($pdo, $request) {
        $leadId = (int)($request['lead_id'] ?? 0);
        if ($leadId <= 0) return apiResponse(false, 'Lead ID is required', [], 422);
        if (!empty($request['undo'])) {
            $pdo->prepare('DELETE FROM mobile_lead_skips WHERE tutor_id = ? AND lead_id = ?')->execute([(int)$request['tutor_id'], $leadId]);
            return ['success' => true, 'message' => 'Lead restored'];
        }
        $pdo->prepare('INSERT IGNORE INTO mobile_lead_skips (tutor_id, lead_id, created_at) VALUES (?, ?, NOW())')->execute([(int)$request['tutor_id'], $leadId]);
        return ['success' => true, 'message' => 'Lead skipped'];
    }

    public static function submitBid($pdo, $request) {
        $leadId = (int)($request['lead_id'] ?? $request['requirement_id'] ?? 0);
        $tutorId = (int)$request['tutor_id'];
        $bidAmount = (float)($request['bid_amount'] ?? 0);
        $pitch = trim((string)($request['pitch'] ?? ''));
        if ($leadId <= 0 || $bidAmount < 1 || $bidAmount > 100000 || mb_strlen($pitch) > 500) return apiResponse(false, 'Lead ID and a bid amount (1-100000) are required; pitch max 500 chars', [], 422);
        $live = self::requireLive($pdo, $tutorId);
        if ($live !== true) return $live;

        $pdo->beginTransaction();
        try {
            $leadCheck = $pdo->prepare('SELECT l.lead_id FROM leads l WHERE l.lead_id = ? AND ' . self::leadVisibilitySql() . ' FOR UPDATE');
            $leadCheck->execute([$leadId]);
            if (!$leadCheck->fetchColumn()) { $pdo->rollBack(); return apiResponse(false, 'Lead is unavailable', [], 404); }
            // One bid per lead; a demo booking row for the same tutor is never turned into a bid.
            $existing = $pdo->prepare('SELECT 1 FROM lead_assignments WHERE lead_id = ? AND tutor_id = ? AND bid_amount IS NOT NULL');
            $existing->execute([$leadId, $tutorId]);
            if ($existing->fetchColumn()) { $pdo->rollBack(); return apiResponse(false, 'You have already bid on this lead', [], 409); }
            $stmt = $pdo->prepare("INSERT INTO lead_assignments (lead_id, tutor_id, bid_amount, pitch, status, report, assignment_dt, reply_from, assign_to) VALUES (?, ?, ?, ?, ?, '', ?, '', '')");
            $stmt->execute([$leadId, $tutorId, round($bidAmount, 2), $pitch, CRM_STATUS['open'], time()]);
            $bidId = (int)$pdo->lastInsertId();
            crmLinkAssignment($pdo, $bidId, $tutorId, $leadId, 'Bid Rs ' . round($bidAmount) . '/hr' . ($pitch !== '' ? ": {$pitch}" : ''));
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        return ['success' => true, 'message' => 'Bid placed - parent notified', 'bid_id' => $bidId];
    }

    private static function ownBooking($pdo, $tutorId, $bookingId) {
        $stmt = $pdo->prepare('SELECT * FROM lead_assignments WHERE assignment_id = ? AND tutor_id = ? AND bid_amount IS NULL');
        $stmt->execute([$bookingId, $tutorId]);
        return $stmt->fetch();
    }

    public static function respondBooking($pdo, $request) {
        $action = (string)($request['action_type'] ?? $request['response'] ?? '');
        if (!in_array($action, ['accept', 'decline'], true)) return apiResponse(false, 'response must be accept or decline', [], 422);
        $booking = self::ownBooking($pdo, (int)$request['tutor_id'], (int)($request['booking_id'] ?? 0));
        if (!$booking || bookingStateFromCrm($booking['status']) !== 'requested') return apiResponse(false, 'Booking not found or already answered', [], 404);
        $stmt = $pdo->prepare('UPDATE lead_assignments SET status = ? WHERE assignment_id = ? AND status = ?');
        $stmt->execute([$action === 'accept' ? CRM_STATUS['accepted'] : CRM_STATUS['declined'], $booking['assignment_id'], $booking['status']]);
        if (!$stmt->rowCount()) return apiResponse(false, 'Booking changed, refresh and retry', [], 409);
        crmAppendNote($pdo, $booking['assignment_id'], $action === 'accept' ? 'Tutor accepted demo' : 'Tutor declined demo');
        return ['success' => true, 'message' => $action === 'accept' ? 'Demo accepted' : 'Demo declined'];
    }

    // "Mark demo done": moves an accepted booking to CRM "Demo Given"; the parent then rates it.
    public static function completeBooking($pdo, $request) {
        $booking = self::ownBooking($pdo, (int)$request['tutor_id'], (int)($request['booking_id'] ?? 0));
        if (!$booking || bookingStateFromCrm($booking['status']) !== 'accepted' || $booking['status'] === '15') return apiResponse(false, 'Only accepted demos can be marked done', [], 404);
        if ($booking['demo_date'] && $booking['demo_date'] > date('Y-m-d')) return apiResponse(false, 'The demo date has not arrived yet', [], 409);
        $pdo->prepare('UPDATE lead_assignments SET status = ? WHERE assignment_id = ?')->execute([CRM_STATUS['completed'], $booking['assignment_id']]);
        crmAppendNote($pdo, $booking['assignment_id'], 'Tutor marked demo done');
        return ['success' => true, 'message' => 'Demo complete - parent asked to rate'];
    }

    public static function getAgenda($pdo, $request) {
        $stmt = $pdo->prepare("SELECT a.*, l.lead_from AS student_name, l.mobile AS student_phone, l.address AS location, l.subject, l.lead_class
            FROM lead_assignments a JOIN leads l ON a.lead_id = l.lead_id
            WHERE a.tutor_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['requested', 'accepted']) . ")
            ORDER BY COALESCE(a.demo_date, FROM_UNIXTIME(a.assignment_dt)) ASC, a.assignment_id DESC LIMIT 100");
        $stmt->execute([(int)$request['tutor_id']]);
        $agenda = [];
        foreach ($stmt->fetchAll() as $b) {
            $state = bookingStateFromCrm($b['status']);
            $agenda[] = [
                'booking_id' => (int)$b['assignment_id'],
                'lead_id' => (int)$b['lead_id'],
                'student_name' => $b['student_name'],
                // Contact details are shared only once the tutor has accepted the booking.
                'student_phone' => $state === 'accepted' ? $b['student_phone'] : null,
                'location' => $state === 'accepted' ? $b['location'] : null,
                'subject_class' => trim(($b['subject'] ?: '') . ' · ' . ($b['lead_class'] ?: ''), ' ·'),
                'date' => $b['demo_date'] ?: date('Y-m-d', (int)$b['assignment_dt']),
                'slot' => $b['demo_slot'],
                'status' => $state,
                'remarks' => $b['report'] ?: null
            ];
        }
        return ['success' => true, 'agenda' => $agenda];
    }

    public static function getProfile($pdo, $request) {
        $t = self::tutor($pdo, (int)($request['tutor_id'] ?? 0));
        if (!$t) return apiResponse(false, 'Tutor not found', [], 404);
        $skills = $pdo->prepare('SELECT s.skill_id, s.skill_name FROM tutor_skills ts JOIN skills s ON s.skill_id = ts.skill_id WHERE ts.tutor_id = ? ORDER BY s.skill_name');
        $skills->execute([$t['tutor_id']]);
        $stats = $pdo->prepare("SELECT ROUND(AVG(rating),1) AS rating, COUNT(rating) AS reviews, COUNT(*) AS total, SUM(status IN ('3','5','15')) AS hired, SUM(attendance='present') AS present, SUM(attendance IS NOT NULL) AS marked FROM lead_assignments WHERE tutor_id = ? AND bid_amount IS NULL");
        $stats->execute([$t['tutor_id']]);
        $s = $stats->fetch();
        return ['success' => true, 'profile' => [
            'tutor_id' => (int)$t['tutor_id'],
            'name' => $t['name'],
            'mobile' => $t['mobile'],
            'email' => $t['email'],
            'hourly_rate' => $t['hourly_rate'],
            'about' => $t['about_tutor'],
            'physical_address' => $t['physical_address'],
            'verified' => $t['interviewed_flg'] === 'Yes',
            'subjects' => $skills->fetchAll(),
            'classes' => $t['teach_classes'],
            'boards' => $t['teach_boards'],
            'available_slots' => $t['available_slots'],
            'radius_km' => $t['travel_radius_km'] !== null ? (int)$t['travel_radius_km'] : null,
            'stats' => [
                'rating' => $s['rating'] !== null ? (float)$s['rating'] : null,
                'reviews' => (int)$s['reviews'],
                'active_students' => (int)$t['student_taught'],
                'hire_rate' => (int)$s['total'] >= 5 ? round(100 * (int)$s['hired'] / (int)$s['total']) : null,
                'attendance' => (int)$s['marked'] >= 5 ? round(100 * (int)$s['present'] / (int)$s['marked']) : null
            ]
        ]];
    }

    public static function updateProfile($pdo, $request) {
        $tutorId = (int)$request['tutor_id'];
        $name = trim((string)($request['name'] ?? ''));
        $about = trim((string)($request['about_tutor'] ?? $request['about'] ?? ''));
        $hourlyRate = trim((string)($request['hourly_rate'] ?? ''));
        $address = trim((string)($request['physical_address'] ?? ''));
        $email = trim((string)($request['email'] ?? ''));
        if (mb_strlen($name) > 50 || mb_strlen($about) > 4000 || mb_strlen($address) > 1000 || ($email !== '' && (mb_strlen($email) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL)))
            || ($hourlyRate !== '' && (!is_numeric($hourlyRate) || (float)$hourlyRate < 1 || (float)$hourlyRate > 100000))) {
            return apiResponse(false, 'Invalid profile fields', [], 422);
        }
        if ($name === '' && $about === '' && $hourlyRate === '' && $address === '' && $email === '') return apiResponse(false, 'At least one profile field is required', [], 422);
        $stmt = $pdo->prepare("UPDATE tutors SET name = COALESCE(NULLIF(?, ''), name), about_tutor = COALESCE(NULLIF(?, ''), about_tutor),
            hourly_rate = COALESCE(NULLIF(?, ''), hourly_rate), physical_address = COALESCE(NULLIF(?, ''), physical_address), email = COALESCE(NULLIF(?, ''), email)
            WHERE tutor_id = ?");
        $stmt->execute([$name, $about, $hourlyRate !== '' ? (string)round((float)$hourlyRate) : '', $address, $email, $tutorId]);
        $pdo->prepare("UPDATE tutors SET profile_setup = 1 WHERE tutor_id = ? AND name <> '' AND name <> 'New Tutor' AND about_tutor <> '' AND CAST(hourly_rate AS UNSIGNED) > 0")->execute([$tutorId]);
        return self::getProfile($pdo, $request) + ['message' => 'Profile updated'];
    }
}
