<?php
// controllers/ParentController.php - Parent operations. Parents live in mobile_parents; their leads and bookings
// are written to the CRM's leads / lead_assignments tables (linked by leads.mobile_parent_id).

class ParentController {
    const MAX_ACTIVE_DEMOS = 5;
    const MAX_OPEN_REQUIREMENTS = 3;

    private static function str($request, $key, $max, $default = '') {
        if (!isset($request[$key])) return $default;
        if (!is_scalar($request[$key])) return false;
        $value = trim((string)$request[$key]);
        return mb_strlen($value) > $max ? false : $value;
    }

    private static function validDate($date) {
        $value = DateTime::createFromFormat('!Y-m-d', $date);
        return $value && $value->format('Y-m-d') === $date && $date >= date('Y-m-d') && $date <= date('Y-m-d', strtotime('+90 days'));
    }

    private static function parent($pdo, $parentId) {
        $stmt = $pdo->prepare('SELECT * FROM mobile_parents WHERE parent_id = ?');
        $stmt->execute([$parentId]);
        return $stmt->fetch();
    }

    private static function ratingStats($pdo, array $tutorIds) {
        if (!$tutorIds) return [];
        $in = implode(',', array_map('intval', $tutorIds));
        $rows = $pdo->query("SELECT tutor_id, ROUND(AVG(rating), 1) AS rating, COUNT(rating) AS reviews FROM lead_assignments WHERE rating IS NOT NULL AND tutor_id IN ({$in}) GROUP BY tutor_id")->fetchAll();
        $stats = [];
        foreach ($rows as $r) $stats[(int)$r['tutor_id']] = ['rating' => (float)$r['rating'], 'reviews' => (int)$r['reviews']];
        return $stats;
    }

    private static function slots($value) {
        return $value ? array_values(array_filter(array_map('trim', explode(',', $value)))) : [];
    }

    public static function searchTutors($pdo, $request) {
        $subject = self::str($request, 'subject', 80);
        $gender = self::str($request, 'gender', 6);
        $maxRate = filter_var($request['max_rate'] ?? 0, FILTER_VALIDATE_INT);
        $categoryId = filter_var($request['category_id'] ?? 0, FILTER_VALIDATE_INT);
        $page = max(1, min(50, (int)($request['page'] ?? 1)));
        if ($subject === false || $gender === false || $maxRate === false || $maxRate < 0 || $maxRate > 100000 || $categoryId === false || !in_array($gender, ['', 'M', 'F', 'Male', 'Female'], true)) return apiResponse(false, 'Invalid tutor search filters', [], 422);

        $query = "SELECT t.tutor_id, t.name, t.hourly_rate, t.student_taught, t.teaching_since, t.area_name, t.about_tutor, t.gender, t.available_slots, t.teach_classes, t.teach_boards,
            GROUP_CONCAT(DISTINCT s.skill_name ORDER BY s.skill_name SEPARATOR ', ') AS subjects
            FROM tutors t LEFT JOIN tutor_skills ts ON ts.tutor_id = t.tutor_id LEFT JOIN skills s ON s.skill_id = ts.skill_id
            WHERE t.interviewed_flg = 'Yes'";
        $params = [];
        if ($subject !== '') {
            $query .= ' AND t.tutor_id IN (SELECT ts2.tutor_id FROM tutor_skills ts2 JOIN skills s2 ON s2.skill_id = ts2.skill_id WHERE s2.skill_name LIKE ?)';
            $params[] = '%' . $subject . '%';
        }
        if ($categoryId > 0) {
            $query .= ' AND t.tutor_id IN (SELECT ts3.tutor_id FROM tutor_skills ts3 JOIN skills s3 ON s3.skill_id = ts3.skill_id WHERE s3.skill_category_id = ?)';
            $params[] = $categoryId;
        }
        if ($maxRate > 0) { $query .= ' AND CAST(t.hourly_rate AS UNSIGNED) <= ?'; $params[] = $maxRate; }
        if ($gender !== '') { $query .= ' AND t.gender = ?'; $params[] = substr($gender, 0, 1); }
        $query .= ' GROUP BY t.tutor_id ORDER BY t.paid_member DESC, t.tutor_id DESC LIMIT 20 OFFSET ' . (($page - 1) * 20);
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $tutors = $stmt->fetchAll();
        $stats = self::ratingStats($pdo, array_column($tutors, 'tutor_id'));

        $formatted = [];
        foreach ($tutors as $t) {
            $id = (int)$t['tutor_id'];
            $slots = self::slots($t['available_slots']);
            $formatted[] = [
                'id' => $id,
                'name' => $t['name'],
                'rating' => $stats[$id]['rating'] ?? null,
                'reviews_count' => $stats[$id]['reviews'] ?? 0,
                'subject' => $t['subjects'] ?: '',
                'classes' => $t['teach_classes'],
                'boards' => $t['teach_boards'],
                'experience_years' => (int)$t['teaching_since'] > 1950 ? (int)date('Y') - (int)$t['teaching_since'] : null,
                'distance_km' => null,
                'hourly_rate' => $t['hourly_rate'],
                'next_free_slot' => $slots[0] ?? null,
                'location' => $t['area_name'],
                'about' => mb_substr((string)$t['about_tutor'], 0, 200)
            ];
        }
        return ['success' => true, 'page' => $page, 'tutors' => $formatted];
    }

    public static function getTutor($pdo, $request) {
        $tutorId = (int)($request['tutor_id'] ?? 0);
        if ($tutorId <= 0) return apiResponse(false, 'Tutor ID is required', [], 422);
        $stmt = $pdo->prepare("SELECT tutor_id, name, hourly_rate, student_taught, teaching_since, area_name, about_tutor, gender, available_slots, teach_classes, teach_boards FROM tutors WHERE tutor_id = ? AND interviewed_flg = 'Yes'");
        $stmt->execute([$tutorId]);
        $t = $stmt->fetch();
        if (!$t) return apiResponse(false, 'Tutor not found', [], 404);

        $skills = $pdo->prepare('SELECT s.skill_name FROM tutor_skills ts JOIN skills s ON s.skill_id = ts.skill_id WHERE ts.tutor_id = ? ORDER BY s.skill_name');
        $skills->execute([$tutorId]);
        $stats = self::ratingStats($pdo, [$tutorId]);
        $funnel = $pdo->prepare("SELECT COUNT(*) AS total, SUM(status IN ('3','5','15')) AS hired, SUM(attendance = 'present') AS present, SUM(attendance IS NOT NULL) AS marked FROM lead_assignments WHERE tutor_id = ? AND bid_amount IS NULL");
        $funnel->execute([$tutorId]);
        $f = $funnel->fetch();
        // Reviewer names are reduced to a first name and initial.
        $reviews = $pdo->prepare("SELECT a.rating, a.rating_tags, l.lead_from FROM lead_assignments a JOIN leads l ON l.lead_id = a.lead_id WHERE a.tutor_id = ? AND a.rating IS NOT NULL ORDER BY a.assignment_id DESC LIMIT 10");
        $reviews->execute([$tutorId]);
        $reviewList = [];
        foreach ($reviews->fetchAll() as $r) {
            $parts = preg_split('/\s+/', trim((string)$r['lead_from']));
            $reviewList[] = ['rating' => (int)$r['rating'], 'tags' => self::slots($r['rating_tags']), 'by' => trim(($parts[0] ?? 'Parent') . ' ' . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) . '.' : ''))];
        }

        return ['success' => true, 'tutor' => [
            'id' => (int)$t['tutor_id'],
            'name' => $t['name'],
            'hourly_rate' => $t['hourly_rate'],
            'location' => $t['area_name'],
            'distance_km' => null,
            'rating' => $stats[$tutorId]['rating'] ?? null,
            'reviews_count' => $stats[$tutorId]['reviews'] ?? 0,
            'students_count' => (int)$t['student_taught'],
            'experience_years' => (int)$t['teaching_since'] > 1950 ? (int)date('Y') - (int)$t['teaching_since'] : null,
            'hire_rate' => (int)$f['total'] >= 5 ? round(100 * (int)$f['hired'] / (int)$f['total']) : null,
            'attendance_rate' => (int)$f['marked'] >= 5 ? round(100 * (int)$f['present'] / (int)$f['marked']) : null,
            'reply_time' => null,
            'about' => $t['about_tutor'],
            'subjects' => array_column($skills->fetchAll(), 'skill_name'),
            'classes' => $t['teach_classes'],
            'board' => $t['teach_boards'],
            'slots' => self::slots($t['available_slots']),
            'reviews' => $reviewList
        ]];
    }

    private static function insertLead($pdo, $parent, $type, array $fields) {
        $stmt = $pdo->prepare("INSERT INTO leads (lead_from, mobile, email, subject, lead_class, address, regular_class_time, rate, remarks,
                created_date, lead_status, edu_board, assign_user_id, latitude, longitude, lead_name_type, lead_alternate_name_type, comission,
                last_performance, other_refrence, mobile_parent_id, mobile_lead_type)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, '', 0, 0, '', '', '', '', 'mobile_app', ?, ?)");
        $stmt->execute([
            mb_substr($parent['name'] ?: 'Parent', 0, 100), $parent['mobile'], (string)$parent['email'],
            $fields['subject'], $fields['lead_class'], $parent['location'] ?: '', $fields['timing'], $fields['budget'], $fields['remarks'],
            time(), (string)$fields['board'], (int)$parent['parent_id'], $type
        ]);
        $leadId = (int)$pdo->lastInsertId();
        $pdo->prepare('UPDATE leads SET assign_user_id = ? WHERE lead_id = ?')->execute([crmAssignUser($pdo, $leadId), $leadId]);
        return $leadId;
    }

    public static function bookDemo($pdo, $request) {
        $parentId = (int)($request['parent_id'] ?? 0);
        $tutorId = (int)($request['tutor_id'] ?? 0);
        $requirementId = (int)($request['requirement_id'] ?? 0);
        $date = self::str($request, 'date', 10);
        $slot = self::str($request, 'slot', 50);
        $remarks = self::str($request, 'remarks', 500);
        $subject = self::str($request, 'subject', 255, 'Demo Request');
        $leadClass = self::str($request, 'lead_class', 100);
        $board = self::str($request, 'board', 255);
        $budget = self::str($request, 'budget', 20);
        if (in_array(false, [$date, $slot, $remarks, $subject, $leadClass, $board, $budget], true) || $tutorId <= 0 || $slot === '' || !self::validDate($date)) {
            return apiResponse(false, 'Valid tutor, future date (within 90 days) and slot are required', [], 422);
        }
        $parent = self::parent($pdo, $parentId);
        if (!$parent) return apiResponse(false, 'Parent not found', [], 404);
        $stmtTutor = $pdo->prepare("SELECT tutor_id FROM tutors WHERE tutor_id = ? AND interviewed_flg = 'Yes'");
        $stmtTutor->execute([$tutorId]);
        if (!$stmtTutor->fetchColumn()) return apiResponse(false, 'Tutor unavailable', [], 404);

        $pdo->beginTransaction();
        try {
            // Lock the parent row so concurrent requests cannot exceed the hold limit.
            $pdo->prepare('SELECT parent_id FROM mobile_parents WHERE parent_id = ? FOR UPDATE')->execute([$parentId]);
            $active = $pdo->prepare("SELECT a.tutor_id FROM lead_assignments a JOIN leads l ON l.lead_id = a.lead_id WHERE l.mobile_parent_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['requested', 'accepted']) . ")");
            $active->execute([$parentId]);
            $activeTutors = array_map('intval', array_column($active->fetchAll(), 'tutor_id'));
            if (in_array($tutorId, $activeTutors, true)) { $pdo->rollBack(); return apiResponse(false, 'An active booking already exists for this tutor', [], 409); }
            if (count($activeTutors) >= self::MAX_ACTIVE_DEMOS) { $pdo->rollBack(); return apiResponse(false, 'You can hold up to ' . self::MAX_ACTIVE_DEMOS . ' demo requests at a time', [], 409); }

            if ($requirementId > 0) {
                // Booking a tutor who bid on the parent's own requirement reuses that lead.
                $own = $pdo->prepare("SELECT lead_id FROM leads WHERE lead_id = ? AND mobile_parent_id = ? AND mobile_lead_type = 'requirement'");
                $own->execute([$requirementId, $parentId]);
                if (!$own->fetchColumn()) { $pdo->rollBack(); return apiResponse(false, 'Requirement not found', [], 404); }
                $leadId = $requirementId;
            } else {
                $leadId = self::insertLead($pdo, $parent, 'demo', ['subject' => $subject, 'lead_class' => $leadClass ?: null, 'timing' => $slot, 'budget' => $budget ?: null, 'remarks' => $remarks, 'board' => $board]);
            }
            $stmt = $pdo->prepare("INSERT INTO lead_assignments (lead_id, tutor_id, bid_amount, pitch, demo_date, demo_slot, report, status, assignment_dt, reply_from, assign_to) VALUES (?, ?, NULL, NULL, ?, ?, ?, ?, ?, '', '')");
            $stmt->execute([$leadId, $tutorId, $date, $slot, mb_substr($remarks, 0, 500), CRM_STATUS['requested'], time()]);
            $bookingId = (int)$pdo->lastInsertId();
            crmLinkAssignment($pdo, $bookingId, $tutorId, $leadId, "Demo requested for {$date} {$slot}" . ($remarks !== '' ? ". Parent note: {$remarks}" : ''));
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        return ['success' => true, 'message' => 'Demo requested successfully. Tutor notified.', 'booking_id' => $bookingId, 'lead_id' => $leadId];
    }

    public static function postRequirement($pdo, $request) {
        $parentId = (int)($request['parent_id'] ?? 0);
        $subjectClass = self::str($request, 'subject_class', 255);
        $timing = self::str($request, 'timing', 255);
        $budget = self::str($request, 'budget', 20);
        $remarks = self::str($request, 'remarks', 500);
        $leadClass = self::str($request, 'lead_class', 100);
        $board = self::str($request, 'board', 255);
        if (in_array(false, [$subjectClass, $timing, $budget, $remarks, $leadClass, $board], true) || $subjectClass === '' || $timing === '' || $budget === '') {
            return apiResponse(false, 'Subject/class, timing and budget are required', [], 422);
        }
        $parent = self::parent($pdo, $parentId);
        if (!$parent) return apiResponse(false, 'Parent not found', [], 404);

        $pdo->beginTransaction();
        try {
            $pdo->prepare('SELECT parent_id FROM mobile_parents WHERE parent_id = ? FOR UPDATE')->execute([$parentId]);
            $open = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE mobile_parent_id = ? AND mobile_lead_type = 'requirement' AND lead_status = 1");
            $open->execute([$parentId]);
            if ((int)$open->fetchColumn() >= self::MAX_OPEN_REQUIREMENTS) { $pdo->rollBack(); return apiResponse(false, 'You can keep ' . self::MAX_OPEN_REQUIREMENTS . ' requirements open at a time', [], 409); }
            $leadId = self::insertLead($pdo, $parent, 'requirement', ['subject' => $subjectClass, 'lead_class' => $leadClass ?: null, 'timing' => $timing, 'budget' => $budget, 'remarks' => $remarks, 'board' => $board]);
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        return ['success' => true, 'message' => 'Requirement posted. Matching tutors can now bid.', 'requirement_id' => $leadId];
    }

    public static function getRequirements($pdo, $request) {
        $stmt = $pdo->prepare("SELECT l.lead_id, l.subject, l.lead_class, l.regular_class_time, l.rate, l.lead_status, l.created_date,
                (SELECT COUNT(*) FROM lead_assignments a WHERE a.lead_id = l.lead_id AND a.bid_amount IS NOT NULL) AS bids_count
            FROM leads l WHERE l.mobile_parent_id = ? AND l.mobile_lead_type = 'requirement' ORDER BY l.lead_id DESC LIMIT 50");
        $stmt->execute([(int)$request['parent_id']]);
        $list = [];
        foreach ($stmt->fetchAll() as $r) $list[] = ['requirement_id' => (int)$r['lead_id'], 'subject_class' => $r['subject'], 'lead_class' => $r['lead_class'], 'timing' => $r['regular_class_time'], 'budget' => $r['rate'], 'open' => (int)$r['lead_status'] === 1, 'bids_count' => (int)$r['bids_count'], 'posted_at' => date('c', (int)$r['created_date'])];
        return ['success' => true, 'requirements' => $list];
    }

    public static function closeRequirement($pdo, $request) {
        $stmt = $pdo->prepare("UPDATE leads SET lead_status = 2 WHERE lead_id = ? AND mobile_parent_id = ? AND mobile_lead_type = 'requirement' AND lead_status = 1");
        $stmt->execute([(int)($request['requirement_id'] ?? 0), (int)$request['parent_id']]);
        if (!$stmt->rowCount()) return apiResponse(false, 'Requirement not found or already closed', [], 404);
        return ['success' => true, 'message' => 'Requirement closed'];
    }

    public static function getAuctionBids($pdo, $request) {
        $reqId = (int)($request['requirement_id'] ?? $request['lead_id'] ?? 0);
        $sort = (string)($request['sort'] ?? 'best');
        if ($reqId <= 0 || !in_array($sort, ['best', 'price', 'rating'], true)) return apiResponse(false, 'Requirement ID is required', [], 422);
        $owner = $pdo->prepare("SELECT lead_id FROM leads WHERE lead_id = ? AND mobile_parent_id = ? AND mobile_lead_type = 'requirement'");
        $owner->execute([$reqId, (int)$request['parent_id']]);
        if (!$owner->fetchColumn()) return apiResponse(false, 'Requirement not found', [], 404);

        $stmt = $pdo->prepare("SELECT a.assignment_id, a.tutor_id, a.bid_amount, a.pitch, a.assignment_dt, t.name AS tutor_name, t.hourly_rate, t.about_tutor, t.student_taught, t.area_name
            FROM lead_assignments a JOIN tutors t ON a.tutor_id = t.tutor_id
            WHERE a.lead_id = ? AND a.bid_amount IS NOT NULL AND t.interviewed_flg = 'Yes'");
        $stmt->execute([$reqId]);
        $bids = $stmt->fetchAll();
        $stats = self::ratingStats($pdo, array_column($bids, 'tutor_id'));
        $avgBid = $bids ? round(array_sum(array_column($bids, 'bid_amount')) / count($bids)) : 0;

        $formatted = [];
        foreach ($bids as $b) {
            $tid = (int)$b['tutor_id'];
            $formatted[] = [
                'bid_id' => (int)$b['assignment_id'],
                'tutor_id' => $tid,
                'tutor_name' => $b['tutor_name'],
                'rating' => $stats[$tid]['rating'] ?? null,
                'bid_amount' => (float)$b['bid_amount'],
                'vs_avg_percent' => $avgBid > 0 ? (int)round(100 * ((float)$b['bid_amount'] - $avgBid) / $avgBid) : 0,
                'pitch' => $b['pitch'] ?: mb_substr((string)$b['about_tutor'], 0, 140),
                'tutor_profile' => ['hourly_rate' => $b['hourly_rate'], 'students_count' => (int)$b['student_taught'], 'location' => $b['area_name']],
                'bid_at' => date('c', (int)$b['assignment_dt'])
            ];
        }
        usort($formatted, function ($a, $b) use ($sort) {
            if ($sort === 'price') return $a['bid_amount'] <=> $b['bid_amount'];
            if ($sort === 'rating') return ($b['rating'] ?? 0) <=> ($a['rating'] ?? 0);
            return [($b['rating'] ?? 0), -$b['bid_amount']] <=> [($a['rating'] ?? 0), -$a['bid_amount']];
        });
        return ['success' => true, 'stats' => ['bids_count' => count($bids), 'avg_bid' => $avgBid, 'notified_count' => null, 'batch_countdown_min' => null], 'bids' => $formatted];
    }

    public static function getMyTutors($pdo, $request) {
        $stmt = $pdo->prepare("SELECT a.*, l.subject, l.lead_class, t.name AS tutor_name
            FROM lead_assignments a JOIN leads l ON a.lead_id = l.lead_id JOIN tutors t ON a.tutor_id = t.tutor_id
            WHERE l.mobile_parent_id = ? AND a.bid_amount IS NULL ORDER BY a.assignment_id DESC LIMIT 100");
        $stmt->execute([(int)$request['parent_id']]);
        $formatted = [];
        foreach ($stmt->fetchAll() as $b) {
            $state = bookingStateFromCrm($b['status']);
            if ($state === 'cancelled') continue;
            $date = $b['demo_date'] ?: date('Y-m-d', (int)$b['assignment_dt']);
            $formatted[] = [
                'booking_id' => (int)$b['assignment_id'],
                'lead_id' => (int)$b['lead_id'],
                'tutor_id' => (int)$b['tutor_id'],
                'tutor_name' => $b['tutor_name'],
                'subject' => $b['subject'],
                'date' => $date,
                'slot' => $b['demo_slot'],
                'status' => $state,
                'rating' => $b['rating'] !== null ? (int)$b['rating'] : null,
                'rating_tags' => $b['rating_tags'],
                'attendance' => $b['attendance'],
                'can_reschedule' => in_array($state, ['requested', 'accepted'], true),
                'can_rate' => in_array($state, ['accepted', 'completed'], true) && $b['rating'] === null,
                'timeline' => [
                    ['title' => 'Requested', 'time' => date('c', (int)$b['assignment_dt']), 'done' => true],
                    ['title' => 'Tutor accepted', 'time' => null, 'done' => in_array($state, ['accepted', 'completed'], true)],
                    ['title' => 'Demo completed', 'time' => trim($date . ' ' . $b['demo_slot']), 'done' => $state === 'completed']
                ]
            ];
        }
        return ['success' => true, 'bookings' => $formatted];
    }

    public static function rescheduleBooking($pdo, $request) {
        $bookingId = (int)($request['booking_id'] ?? 0);
        $newDate = self::str($request, 'new_date', 10);
        $newSlot = self::str($request, 'new_slot', 50);
        if ($bookingId <= 0 || $newDate === false || $newSlot === false || $newSlot === '' || !self::validDate($newDate)) return apiResponse(false, 'Booking ID, new date and slot are required', [], 422);
        $stmt = $pdo->prepare("UPDATE lead_assignments a JOIN leads l ON l.lead_id = a.lead_id SET a.demo_date = ?, a.demo_slot = ? WHERE a.assignment_id = ? AND l.mobile_parent_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['requested', 'accepted']) . ")");
        $stmt->execute([$newDate, $newSlot, $bookingId, (int)$request['parent_id']]);
        if (!$stmt->rowCount()) return apiResponse(false, 'Booking not found or cannot be changed', [], 404);
        crmAppendNote($pdo, $bookingId, "Parent rescheduled to {$newDate} {$newSlot}");
        return ['success' => true, 'message' => 'Booking rescheduled'];
    }

    public static function cancelBooking($pdo, $request) {
        $bookingId = (int)($request['booking_id'] ?? 0);
        if ($bookingId <= 0) return apiResponse(false, 'Booking ID is required', [], 422);
        $stmt = $pdo->prepare("UPDATE lead_assignments a JOIN leads l ON l.lead_id = a.lead_id SET a.status = ? WHERE a.assignment_id = ? AND l.mobile_parent_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['requested', 'accepted']) . ")");
        $stmt->execute([CRM_STATUS['cancelled'], $bookingId, (int)$request['parent_id']]);
        if (!$stmt->rowCount()) return apiResponse(false, 'Booking not found or cannot be cancelled', [], 404);
        crmAppendNote($pdo, $bookingId, 'Parent cancelled');
        return ['success' => true, 'message' => 'Booking cancelled'];
    }

    // "Mark present & save" (attendance=present + rating) or "Tutor didn't come" (attendance=absent, no rating).
    public static function rateBooking($pdo, $request) {
        $bookingId = (int)($request['booking_id'] ?? 0);
        $attendance = (string)($request['attendance'] ?? 'present');
        $rating = isset($request['rating']) ? (int)$request['rating'] : null;
        $tags = isset($request['tags']) ? (is_array($request['tags']) ? implode(', ', array_slice(array_map('trim', $request['tags']), 0, 8)) : trim((string)$request['tags'])) : '';
        if ($bookingId <= 0 || !in_array($attendance, ['present', 'absent'], true) || mb_strlen($tags) > 255 || ($attendance === 'present' && ($rating === null || $rating < 1 || $rating > 5))) {
            return apiResponse(false, 'Booking ID, attendance and a 1-5 rating are required', [], 422);
        }
        if ($attendance === 'absent') {
            $stmt = $pdo->prepare("UPDATE lead_assignments a JOIN leads l ON l.lead_id = a.lead_id SET a.attendance = 'absent' WHERE a.assignment_id = ? AND l.mobile_parent_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['accepted', 'completed']) . ") AND a.rating IS NULL");
            $stmt->execute([$bookingId, (int)$request['parent_id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE lead_assignments a JOIN leads l ON l.lead_id = a.lead_id SET a.status = IF(a.status = '15', a.status, ?), a.rating = ?, a.rating_tags = ?, a.attendance = 'present' WHERE a.assignment_id = ? AND l.mobile_parent_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['accepted', 'completed']) . ") AND a.rating IS NULL");
            $stmt->execute([CRM_STATUS['completed'], $rating, $tags, $bookingId, (int)$request['parent_id']]);
        }
        if (!$stmt->rowCount()) return apiResponse(false, 'Booking not found or not rateable', [], 404);
        crmAppendNote($pdo, $bookingId, $attendance === 'absent' ? 'Parent reported tutor absent' : "Parent rated {$rating}/5" . ($tags !== '' ? " ({$tags})" : ''));
        return ['success' => true, 'message' => $attendance === 'absent' ? 'Marked absent - recorded' : 'Attendance and rating saved'];
    }

    public static function getProfile($pdo, $request) {
        $user = self::parent($pdo, (int)($request['parent_id'] ?? 0));
        if (!$user) return apiResponse(false, 'Parent not found', [], 404);
        return ['success' => true, 'profile' => [
            'id' => (int)$user['parent_id'], 'name' => $user['name'], 'phone' => $user['mobile'], 'email' => $user['email'],
            'location' => $user['location'], 'class_pref' => $user['class_pref'], 'board_pref' => $user['board_pref'], 'budget_pref' => $user['budget_pref']
        ]];
    }

    public static function updateProfile($pdo, $request) {
        $fields = ['name' => 100, 'email' => 100, 'location' => 255, 'class_pref' => 50, 'board_pref' => 50, 'budget_pref' => 50];
        $set = []; $params = [];
        foreach ($fields as $field => $max) {
            if (!array_key_exists($field, $request)) continue;
            $value = self::str($request, $field, $max);
            if ($value === false || ($field === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL))) return apiResponse(false, 'Invalid profile field: ' . $field, [], 422);
            $set[] = "{$field} = ?"; $params[] = $value === '' ? null : $value;
        }
        if (!$set) return apiResponse(false, 'At least one profile field is required', [], 422);
        $params[] = (int)$request['parent_id'];
        $pdo->prepare('UPDATE mobile_parents SET ' . implode(', ', $set) . ', updated_at = NOW() WHERE parent_id = ?')->execute($params);
        return self::getProfile($pdo, $request) + ['message' => 'Profile updated'];
    }
}
