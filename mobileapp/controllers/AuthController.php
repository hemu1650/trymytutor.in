<?php
require_once __DIR__ . '/../security.php';

class AuthController {
    private static function normalizePhone($phone) {
        $raw = (string)$phone;
        if (strlen($raw) > 24) return '';
        $digits = preg_replace('/\D+/', '', $raw);
        if (strlen($digits) === 12 && substr($digits, 0, 2) === '91') $digits = substr($digits, 2);
        if (strlen($digits) === 11 && $digits[0] === '0') $digits = substr($digits, 1);
        return preg_match('/^[6-9]\d{9}$/', $digits) ? $digits : '';
    }

    // Matches the last 10 digits of legacy free-form mobile columns (e.g. "+91 98123 45231").
    private static function phoneSql($column) {
        return "RIGHT(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE({$column}, '+', ''), ' ', ''), '-', ''), '(', ''), ')', ''), 10) = ?";
    }

    private static function devOtpEnabled() {
        $host = strtolower(preg_replace('/:\\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
        return defined('MOBILE_OTP_DEV') && MOBILE_OTP_DEV === true
            && in_array((string)($_SERVER['REMOTE_ADDR'] ?? ''), ['127.0.0.1', '::1'], true)
            && in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    }

    // Hook for the production SMS gateway; returns false until MOBILE_SMS_* is configured.
    private static function deliverOtp($phone, $otp) {
        $url = getenv('MOBILE_SMS_URL');
        if (!$url || stripos($url, 'https://') !== 0) return false;
        $body = http_build_query([
            (getenv('MOBILE_SMS_PHONE_FIELD') ?: 'mobile') => '91' . $phone,
            (getenv('MOBILE_SMS_TEXT_FIELD') ?: 'message') => "Your TryMyTutor OTP is {$otp}. Valid for 5 minutes. Do not share it.",
            'apikey' => (string)getenv('MOBILE_SMS_KEY'), 'sender' => (string)(getenv('MOBILE_SMS_SENDER') ?: 'TUTION')
        ]);
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_SSL_VERIFYPEER => true]);
        curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $status >= 200 && $status < 300;
    }

    public static function sendOtp($pdo, $request) {
        $phone = self::normalizePhone($request['phone'] ?? '');
        $role = (string)($request['role'] ?? 'parent');
        if ($phone === '' || !in_array($role, ['parent', 'tutor', 'admin'], true)) return apiResponse(false, 'Valid 10-digit Indian mobile and role are required', [], 422);
        $dev = self::devOtpEnabled();
        if (!$dev && !getenv('MOBILE_SMS_URL')) return apiResponse(false, 'OTP delivery is not configured', [], 503);

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM mobile_api_otps WHERE phone = ? AND user_type = ? AND created_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)');
        $stmt->execute([$phone, $role]);
        $perPhone = (int)$stmt->fetchColumn();
        $networkKey = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM mobile_api_otps WHERE created_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE) AND network_key = ?');
        $stmt->execute([$networkKey]);
        if ($perPhone >= 3 || (int)$stmt->fetchColumn() >= 20) return apiResponse(false, 'Too many OTP requests. Try again later.', [], 429);

        // Admin OTPs are only created for numbers that belong to a CRM admin; respond identically either way.
        if ($role === 'admin') {
            $stmt = $pdo->prepare('SELECT user_id FROM users WHERE is_admin = 1 AND ' . self::phoneSql('mobile') . ' LIMIT 1');
            $stmt->execute([$phone]);
            if (!$stmt->fetchColumn()) return apiResponse(true, 'If this number is registered, an OTP has been sent');
        }

        $otp = (string)random_int(100000, 999999);
        $stmt = $pdo->prepare('INSERT INTO mobile_api_otps (phone, user_type, otp_hash, expires_at, created_at, network_key) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE), NOW(), ?)');
        $stmt->execute([$phone, $role, password_hash($otp, PASSWORD_DEFAULT), $networkKey]);
        $pdo->prepare('DELETE FROM mobile_api_otps WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 DAY)')->execute();
        if ($dev) return apiResponse(true, 'Development OTP generated', ['dev_otp' => $otp]);
        if (!self::deliverOtp($phone, $otp)) return apiResponse(false, 'Could not send OTP, try again', [], 502);
        return apiResponse(true, $role === 'admin' ? 'If this number is registered, an OTP has been sent' : 'OTP sent');
    }

    private static function consumeOtp($pdo, $phone, $role, $otp) {
        $attemptKey = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown') . '|' . $phone . '|' . $role);
        if (!enforceApiRateLimit($pdo, 'login-otp', $attemptKey, 10, 900)) return apiResponse(false, 'Too many verification attempts. Try later.', [], 429);
        $stmt = $pdo->prepare('SELECT otp_id, otp_hash FROM mobile_api_otps WHERE phone = ? AND user_type = ? AND consumed_at IS NULL AND expires_at > NOW() AND attempts < 5 ORDER BY otp_id DESC LIMIT 1');
        $stmt->execute([$phone, $role]);
        $otpRow = $stmt->fetch();
        if (!$otpRow || !password_verify($otp, $otpRow['otp_hash'])) {
            $pdo->prepare('UPDATE mobile_api_otps SET attempts = attempts + 1 WHERE phone = ? AND user_type = ? AND consumed_at IS NULL AND expires_at > NOW()')->execute([$phone, $role]);
            return apiResponse(false, 'Invalid or expired OTP', [], 401);
        }
        $used = $pdo->prepare('UPDATE mobile_api_otps SET consumed_at = NOW() WHERE otp_id = ? AND consumed_at IS NULL AND attempts < 5');
        $used->execute([$otpRow['otp_id']]);
        if ($used->rowCount() !== 1) return apiResponse(false, 'Invalid or expired OTP', [], 401);
        return true;
    }

    public static function loginOrSignup($pdo, $request) {
        $phone = self::normalizePhone($request['phone'] ?? '');
        $otp = trim((string)($request['otp'] ?? ''));
        $role = (string)($request['role'] ?? 'parent');
        $name = trim((string)($request['name'] ?? ''));
        $maxName = $role === 'tutor' ? 50 : 100;
        if ($phone === '' || mb_strlen($name) > $maxName || !preg_match('/^\d{6}$/', $otp) || !in_array($role, ['parent', 'tutor'], true)) return apiResponse(false, 'Valid phone, OTP and role are required', [], 422);
        $verified = self::consumeOtp($pdo, $phone, $role, $otp);
        if ($verified !== true) return $verified;

        if ($role === 'parent') {
            $stmt = $pdo->prepare('SELECT * FROM mobile_parents WHERE mobile = ? LIMIT 1');
            $stmt->execute([$phone]); $user = $stmt->fetch();
            $isNew = !$user;
            if ($isNew) {
                $stmt = $pdo->prepare('INSERT INTO mobile_parents (mobile, name, location, created_at, updated_at) VALUES (?, ?, NULL, NOW(), NOW())');
                $stmt->execute([$phone, $name !== '' ? $name : null]);
                $stmt = $pdo->prepare('SELECT * FROM mobile_parents WHERE parent_id = ?'); $stmt->execute([$pdo->lastInsertId()]); $user = $stmt->fetch();
            }
            if ((int)$user['is_blocked'] === 1) return apiResponse(false, 'Account is unavailable', [], 403);
            $id = (int)$user['parent_id'];
            $extra = ['is_new_user' => $isNew, 'user' => ['id'=>$id, 'name'=>$user['name'], 'phone'=>$user['mobile'], 'email'=>$user['email'], 'location'=>$user['location']]];
        } else {
            $stmt = $pdo->prepare('SELECT * FROM tutors WHERE ' . self::phoneSql('mobile') . ' ORDER BY tutor_id LIMIT 1');
            $stmt->execute([$phone]); $user = $stmt->fetch();
            $isNew = !$user;
            if ($isNew) {
                $stmt = $pdo->prepare("INSERT INTO tutors (name, mobile, alternate_mobile, email, gender, dob, job_type, hourly_rate, student_taught, teaching_since, english_fluency, commuting_method, teaching_method, paid_member, priority, physical_address, address_pincode, current_profession, interviewed_flg, interview_reason, marital_status, accomodation, reffered_by_name, reffered_by_number, age, accent, available_slots, profile_status_reason, personality, source, reg_date, short_link, from_website_flg, website_tutor_id, about_tutor, bank_acc_no, bank_acc_name, bank_ifsc_code, relationship_manager, address_proof_doc_name, password, otp, reg_fee, message_state, profile_setup, id_verified, subjects_setup, availability_setup) VALUES (?, ?, '', '', '', 0, '', '0', 0, 0, '', '', '', 0, 0, '', '', '', 'No', '', '', '', '', '', 0, '', '', '', '', 'mobile_app', ?, '', 0, 0, '', '', '', '', '', '', NULL, 0, NULL, 0, 0, 0, 0, 0)");
                $stmt->execute([$name !== '' ? $name : 'New Tutor', $phone, time()]);
                $stmt = $pdo->prepare('SELECT * FROM tutors WHERE tutor_id = ?'); $stmt->execute([$pdo->lastInsertId()]); $user = $stmt->fetch();
            }
            $id = (int)$user['tutor_id'];
            $extra = ['is_new_user' => $isNew, 'user'=>['id'=>$id, 'name'=>$user['name'], 'mobile'=>$user['mobile'], 'email'=>$user['email'], 'hourly_rate'=>$user['hourly_rate'], 'live'=>$user['interviewed_flg'] === 'Yes']];
        }
        $pair = issueTokenPair($pdo, $role, $id);
        return apiResponse(true, 'Login successful', ['role'=>$role] + publicTokenPair($pair) + $extra);
    }

    public static function adminLogin($pdo, $request) {
        $phone = self::normalizePhone($request['phone'] ?? '');
        $otp = trim((string)($request['otp'] ?? ''));
        if ($phone === '' || !preg_match('/^\d{6}$/', $otp)) return apiResponse(false, 'Valid phone and OTP are required', [], 422);
        $verified = self::consumeOtp($pdo, $phone, 'admin', $otp);
        if ($verified !== true) return $verified;
        $stmt = $pdo->prepare('SELECT user_id, name, username, mobile FROM users WHERE is_admin = 1 AND ' . self::phoneSql('mobile') . ' ORDER BY user_id LIMIT 1');
        $stmt->execute([$phone]); $admin = $stmt->fetch();
        if (!$admin) return apiResponse(false, 'Admin account required', [], 403);
        $pair = issueTokenPair($pdo, 'admin', (int)$admin['user_id']);
        return apiResponse(true, 'Admin login successful', ['role'=>'admin'] + publicTokenPair($pair) + ['user'=>['id'=>(int)$admin['user_id'], 'name'=>$admin['name'] ?: $admin['username'], 'phone'=>$admin['mobile']]]);
    }

    public static function refresh($pdo, $request) {
        return rotateRefreshToken($pdo, (string)($request['refresh_token'] ?? ''));
    }

    // Revokes the presented access token and the refresh-token family it was issued from.
    public static function logout($pdo, $request) {
        $actor = authenticateApiRequest($pdo);
        if (isset($actor['success'])) return $actor;
        if (!empty($request['all_devices'])) {
            revokeAllUserTokens($pdo, $actor['user_type'], $actor['user_id']);
            return apiResponse(true, 'Logged out from all devices');
        }
        $pdo->prepare('UPDATE mobile_api_tokens SET revoked_at = NOW() WHERE token_id = ?')->execute([$actor['token_id']]);
        if ($actor['refresh_id']) {
            $family = $pdo->prepare('SELECT family_id FROM mobile_api_refresh_tokens WHERE refresh_id = ?');
            $family->execute([$actor['refresh_id']]);
            if ($familyId = $family->fetchColumn()) revokeTokenFamily($pdo, $familyId);
        }
        return apiResponse(true, 'Logged out');
    }

    public static function me($pdo, $actor) {
        if ($actor['user_type'] === 'parent') return ParentController::getProfile($pdo, ['parent_id' => $actor['user_id']]) + ['role' => 'parent'];
        if ($actor['user_type'] === 'tutor') return TutorController::getProfile($pdo, ['tutor_id' => $actor['user_id']]) + ['role' => 'tutor'];
        $stmt = $pdo->prepare('SELECT user_id, name, username, mobile FROM users WHERE user_id = ?');
        $stmt->execute([$actor['user_id']]); $admin = $stmt->fetch();
        return ['success'=>true, 'role'=>'admin', 'profile'=>['id'=>(int)$admin['user_id'], 'name'=>$admin['name'] ?: $admin['username'], 'phone'=>$admin['mobile']]];
    }
}
