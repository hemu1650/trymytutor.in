<?php
// Shared mobile API authentication and response helpers.
const MOBILE_SCHEMA_VERSION = 2;

function apiResponse($success, $message, $data = [], $status = 200) {
    http_response_code($status);
    return array_merge(['success' => (bool)$success, $success ? 'message' : 'error' => $message], $data);
}

function accessTokenTtl() {
    $ttl = (int)(getenv('MOBILE_ACCESS_TTL') ?: 900);
    return max(300, min($ttl, 3600));
}

function refreshTokenTtl() {
    $ttl = (int)(getenv('MOBILE_REFRESH_TTL') ?: 2592000);
    return max(86400, min($ttl, 7776000));
}

const JWT_ISSUER = 'trymytutor-mobile-api';

// Signing secret from env (live) or config.local.php (dev). MOBILE_JWT_SECRET_PREVIOUS is accepted for
// verification only, so the secret can be rotated without signing everyone out.
function jwtSecrets() {
    $current = (string)(getenv('MOBILE_JWT_SECRET') ?: (defined('MOBILE_JWT_SECRET') ? MOBILE_JWT_SECRET : ''));
    $previous = (string)(getenv('MOBILE_JWT_SECRET_PREVIOUS') ?: '');
    return [$current, $previous];
}

function jwtConfigured() {
    return strlen(jwtSecrets()[0]) >= 32;
}

function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode($data) {
    $decoded = base64_decode(strtr($data, '-_', '+/') . str_repeat('=', (4 - strlen($data) % 4) % 4), true);
    return $decoded === false ? null : $decoded;
}

function jwtEncode(array $claims) {
    $segments = base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT'])) . '.' . base64UrlEncode(json_encode($claims));
    return $segments . '.' . base64UrlEncode(hash_hmac('sha256', $segments, jwtSecrets()[0], true));
}

// Returns the claims of a valid, unexpired HS256 token issued by this API, otherwise null.
// The algorithm is fixed server-side; the header's alg is checked, never trusted.
function jwtDecode($token) {
    $parts = explode('.', $token);
    if (count($parts) !== 3) return null;
    $header = json_decode((string)base64UrlDecode($parts[0]), true);
    $claims = json_decode((string)base64UrlDecode($parts[1]), true);
    $signature = base64UrlDecode($parts[2]);
    if (!is_array($header) || !is_array($claims) || $signature === null || ($header['alg'] ?? '') !== 'HS256' || ($header['typ'] ?? 'JWT') !== 'JWT') return null;
    $valid = false;
    foreach (jwtSecrets() as $secret) {
        if (strlen($secret) >= 32 && hash_equals(hash_hmac('sha256', $parts[0] . '.' . $parts[1], $secret, true), $signature)) $valid = true;
    }
    if (!$valid) return null;
    $now = time();
    if (($claims['iss'] ?? '') !== JWT_ISSUER || !is_int($claims['exp'] ?? null) || $claims['exp'] <= $now || !is_int($claims['iat'] ?? null) || $claims['iat'] > $now + 30
        || !in_array($claims['role'] ?? '', ['parent', 'tutor', 'admin'], true) || !ctype_digit((string)($claims['sub'] ?? '')) || !preg_match('/^[a-f0-9]{32}$/', (string)($claims['jti'] ?? ''))) return null;
    return $claims;
}

function bearerToken() {
    $header = isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
    if (!$header && function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) if (strcasecmp($name, 'Authorization') === 0) $header = $value;
    }
    return preg_match('/^Bearer\s+([A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+)$/', trim((string)$header), $m) && strlen($m[1]) <= 2048 ? $m[1] : '';
}

// Each role lives in its own table: parents in mobile_parents, tutors in tutors, admins in the CRM users table.
function accountExists($pdo, $type, $id) {
    if ($type === 'parent') $sql = 'SELECT 1 FROM mobile_parents WHERE parent_id = ? AND is_blocked = 0';
    elseif ($type === 'tutor') $sql = 'SELECT 1 FROM tutors WHERE tutor_id = ?';
    elseif ($type === 'admin') $sql = 'SELECT 1 FROM users WHERE user_id = ? AND is_admin = 1';
    else return false;
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return (bool)$stmt->fetchColumn();
}

function authenticateApiRequest($pdo, $requiredRole = null) {
    $token = bearerToken();
    if ($token === '') return apiResponse(false, 'Authentication required', [], 401);
    $claims = jwtDecode($token);
    if (!$claims) return apiResponse(false, 'Invalid or expired token', ['code' => 'token_expired'], 401);
    // Signature alone is not enough: the jti must still be active, which is what makes logout immediate.
    $stmt = $pdo->prepare('SELECT token_id, refresh_id, user_type, user_id FROM mobile_api_tokens WHERE token_hash = ? AND revoked_at IS NULL AND expires_at > NOW() LIMIT 1');
    $stmt->execute([hash('sha256', $claims['jti'])]);
    $user = $stmt->fetch();
    if (!$user || $user['user_type'] !== $claims['role'] || (int)$user['user_id'] !== (int)$claims['sub']) return apiResponse(false, 'Invalid or expired token', ['code' => 'token_expired'], 401);
    $roles = is_array($requiredRole) ? $requiredRole : ($requiredRole ? [$requiredRole] : []);
    if ($roles && !in_array($user['user_type'], $roles, true)) return apiResponse(false, 'Forbidden', [], 403);
    if (!accountExists($pdo, $user['user_type'], $user['user_id'])) return apiResponse(false, 'Account is unavailable', [], 401);
    $user['user_id'] = (int)$user['user_id'];
    return $user;
}

// Guest-browsable routes accept a token but never require one.
function optionalApiUser($pdo) {
    if (bearerToken() === '') return null;
    $user = authenticateApiRequest($pdo);
    return isset($user['success']) ? $user : null;
}

function issueTokenPair($pdo, $type, $id, $familyId = null) {
    $familyId = $familyId ?: bin2hex(random_bytes(16));
    $refresh = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare('INSERT INTO mobile_api_refresh_tokens (family_id, user_type, user_id, token_hash, expires_at, created_at) VALUES (?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? SECOND), NOW())');
    $stmt->execute([$familyId, $type, $id, hash('sha256', $refresh), refreshTokenTtl()]);
    $refreshId = (int)$pdo->lastInsertId();
    $jti = bin2hex(random_bytes(16));
    $now = time();
    $access = jwtEncode(['iss' => JWT_ISSUER, 'sub' => (string)$id, 'role' => $type, 'jti' => $jti, 'iat' => $now, 'exp' => $now + accessTokenTtl()]);
    $stmt = $pdo->prepare('INSERT INTO mobile_api_tokens (refresh_id, user_type, user_id, token_hash, expires_at, created_at) VALUES (?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? SECOND), NOW())');
    $stmt->execute([$refreshId, $type, $id, hash('sha256', $jti), accessTokenTtl()]);
    // "token" is kept for older app builds that read it instead of access_token.
    return ['token' => $access, 'access_token' => $access, 'token_type' => 'Bearer', 'expires_in' => accessTokenTtl(), 'refresh_token' => $refresh, 'refresh_expires_in' => refreshTokenTtl(), '_refresh_id' => $refreshId];
}

function publicTokenPair($pair) {
    unset($pair['_refresh_id']);
    return $pair;
}

function revokeTokenFamily($pdo, $familyId) {
    $pdo->prepare('UPDATE mobile_api_tokens SET revoked_at = NOW() WHERE revoked_at IS NULL AND refresh_id IN (SELECT refresh_id FROM mobile_api_refresh_tokens WHERE family_id = ?)')->execute([$familyId]);
    $pdo->prepare('UPDATE mobile_api_refresh_tokens SET revoked_at = NOW() WHERE family_id = ? AND revoked_at IS NULL')->execute([$familyId]);
}

function revokeAllUserTokens($pdo, $type, $id) {
    $pdo->prepare('UPDATE mobile_api_tokens SET revoked_at = NOW() WHERE user_type = ? AND user_id = ? AND revoked_at IS NULL')->execute([$type, $id]);
    $pdo->prepare('UPDATE mobile_api_refresh_tokens SET revoked_at = NOW() WHERE user_type = ? AND user_id = ? AND revoked_at IS NULL')->execute([$type, $id]);
}

// Rotates a refresh token. Presenting an already-rotated token revokes the whole family (theft detection).
function rotateRefreshToken($pdo, $refreshToken) {
    if (!preg_match('/^[A-Fa-f0-9]{64}$/', (string)$refreshToken)) return apiResponse(false, 'Invalid refresh token', [], 401);
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT * FROM mobile_api_refresh_tokens WHERE token_hash = ? LIMIT 1 FOR UPDATE');
        $stmt->execute([hash('sha256', strtolower($refreshToken))]);
        $row = $stmt->fetch();
        if (!$row) { $pdo->commit(); return apiResponse(false, 'Invalid refresh token', [], 401); }
        if ($row['revoked_at'] !== null) {
            if ($row['replaced_by'] !== null) revokeTokenFamily($pdo, $row['family_id']);
            $pdo->commit();
            return apiResponse(false, 'Refresh token has been revoked', [], 401);
        }
        if (strtotime($row['expires_at']) <= time() || !accountExists($pdo, $row['user_type'], $row['user_id'])) {
            revokeTokenFamily($pdo, $row['family_id']);
            $pdo->commit();
            return apiResponse(false, 'Session expired, please sign in again', [], 401);
        }
        $pair = issueTokenPair($pdo, $row['user_type'], (int)$row['user_id'], $row['family_id']);
        $pdo->prepare('UPDATE mobile_api_refresh_tokens SET revoked_at = NOW(), replaced_by = ? WHERE refresh_id = ?')->execute([$pair['_refresh_id'], $row['refresh_id']]);
        $pdo->prepare('UPDATE mobile_api_tokens SET revoked_at = NOW() WHERE refresh_id = ? AND revoked_at IS NULL')->execute([$row['refresh_id']]);
        $pdo->commit();
        return apiResponse(true, 'Token refreshed', ['role' => $row['user_type']] + publicTokenPair($pair));
    } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}

// CRM (software/admin) stores lead_assignments.status as numeric codes in a VARCHAR(5) column.
// The app keeps writing those codes so CRM screens stay correct, and maps them to app states on read.
const CRM_STATUS = ['open' => '1', 'requested' => '2', 'accepted' => '3', 'declined' => '4', 'completed' => '5', 'cancelled' => '10'];

function bookingStateFromCrm($code) {
    $code = (string)$code;
    if (in_array($code, ['3', '15'], true)) return 'accepted';
    if ($code === '5') return 'completed';
    if ($code === '4') return 'declined';
    if (in_array($code, ['10', '11', '12', '13', '14', '21'], true)) return 'cancelled';
    return 'requested';
}

function crmCodesFor(array $states) {
    $map = ['requested' => ['1','2','6','7','8','9','16','17','18','19','20'], 'accepted' => ['3','15'], 'completed' => ['5'], 'declined' => ['4'], 'cancelled' => ['10','11','12','13','14','21']];
    $codes = [];
    foreach ($states as $state) $codes = array_merge($codes, $map[$state]);
    return "'" . implode("','", $codes) . "'";
}

// Same round-robin the CRM uses (software/admin leads.php) so app-created leads land in a staff queue.
function crmAssignUser($pdo, $leadId) {
    $n = (int)$pdo->query("SELECT value FROM settings WHERE `key` = 'div_between_user' LIMIT 1")->fetchColumn();
    return $n > 0 ? 'User' . (($leadId % $n) + 1) : '';
}

// Fills the fields CRM screens read for an assignment: tutor label in reply_from ("Name-mobile", as staff enter it),
// a note in report, and the tutor_lead_refrences row the CRM inserts alongside every assignment.
function crmLinkAssignment($pdo, $assignmentId, $tutorId, $leadId, $note) {
    $tutor = $pdo->prepare('SELECT name, mobile FROM tutors WHERE tutor_id = ?');
    $tutor->execute([$tutorId]);
    $t = $tutor->fetch();
    $label = $t ? mb_substr($t['name'] . '-' . $t['mobile'], 0, 250) : '';
    $pdo->prepare('UPDATE lead_assignments SET reply_from = ?, report = ? WHERE assignment_id = ?')->execute([$label, mb_substr('[App] ' . $note, 0, 500), $assignmentId]);
    $pdo->prepare('INSERT INTO tutor_lead_refrences (tutor_id, lead_id, assignment_id) VALUES (?, ?, ?)')->execute([$tutorId, $leadId, $assignmentId]);
}

function crmAppendNote($pdo, $assignmentId, $note) {
    // Concatenated in PHP: lead_assignments is latin1, so SQL CONCAT with a utf8mb4 parameter fails (error 1270).
    $current = $pdo->prepare('SELECT report FROM lead_assignments WHERE assignment_id = ?');
    $current->execute([$assignmentId]);
    $report = trim((string)$current->fetchColumn());
    $pdo->prepare('UPDATE lead_assignments SET report = ? WHERE assignment_id = ?')->execute([mb_substr(($report !== '' ? $report . ' | ' : '') . '[App] ' . $note, -500), $assignmentId]);
}

function ensureMobileSecuritySchema($pdo) {
    $pdo->exec('CREATE TABLE IF NOT EXISTS mobile_api_schema (id TINYINT UNSIGNED NOT NULL PRIMARY KEY, version INT NOT NULL) ENGINE=InnoDB');
    $current = (int)$pdo->query('SELECT version FROM mobile_api_schema WHERE id = 1')->fetchColumn();
    if ($current >= MOBILE_SCHEMA_VERSION) return;

    $addColumn = function ($table, $columnName, $definition) use ($pdo) {
        $check = $pdo->prepare('SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1');
        $check->execute([$table, $columnName]);
        if (!$check->fetch()) $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$columnName}` {$definition}");
    };
    $columns = [
        'leads' => [
            'assign_user_id' => 'VARCHAR(20) NULL', 'email' => 'VARCHAR(50) NULL', 'edu_board' => 'VARCHAR(255) NULL',
            'latitude' => 'FLOAT NULL', 'longitude' => 'FLOAT NULL', 'lead_name_type' => 'VARCHAR(20) NULL',
            'lead_alternate_name_type' => 'VARCHAR(20) NULL', 'comission' => 'VARCHAR(20) NULL', 'last_performance' => 'VARCHAR(30) NULL',
            'mobile_parent_id' => 'INT UNSIGNED NULL', 'mobile_lead_type' => 'VARCHAR(12) NULL'
        ],
        'tutors' => [
            'profile_setup' => 'TINYINT(1) NOT NULL DEFAULT 0', 'id_verified' => 'TINYINT(1) NOT NULL DEFAULT 0',
            'subjects_setup' => 'TINYINT(1) NOT NULL DEFAULT 0', 'availability_setup' => 'TINYINT(1) NOT NULL DEFAULT 0',
            'agreement_accepted' => 'TINYINT(1) NOT NULL DEFAULT 0', 'travel_radius_km' => 'TINYINT UNSIGNED NULL',
            'teach_classes' => 'VARCHAR(255) NULL', 'teach_boards' => 'VARCHAR(255) NULL'
        ],
        'lead_assignments' => [
            'bid_amount' => 'DECIMAL(10,2) NULL', 'pitch' => 'TEXT NULL', 'demo_date' => 'DATE NULL',
            'demo_slot' => 'VARCHAR(50) NULL', 'rating' => 'INT NULL', 'rating_tags' => 'VARCHAR(255) NULL', 'attendance' => 'VARCHAR(10) NULL'
        ]
    ];
    foreach ($columns as $table => $defs) foreach ($defs as $columnName => $definition) $addColumn($table, $columnName, $definition);
    $index = $pdo->query("SHOW INDEX FROM leads WHERE Key_name = 'idx_leads_mobile_parent'")->fetch();
    if (!$index) $pdo->exec('ALTER TABLE leads ADD INDEX idx_leads_mobile_parent (mobile_parent_id)');

    $pdo->exec("CREATE TABLE IF NOT EXISTS chat_messages (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        sender_type VARCHAR(10) NOT NULL, sender_id INT NOT NULL,
        receiver_type VARCHAR(10) NOT NULL, receiver_id INT NOT NULL,
        message TEXT NOT NULL, attachment VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $addColumn('chat_messages', 'read_at', 'DATETIME NULL');
    if (!$pdo->query("SHOW INDEX FROM chat_messages WHERE Key_name = 'idx_mobile_chat_pair'")->fetch()) {
        $pdo->exec('ALTER TABLE chat_messages ADD INDEX idx_mobile_chat_pair (sender_type, sender_id, receiver_type, receiver_id, created_at)');
    }
    $assignment = $pdo->query("SHOW COLUMNS FROM lead_assignments LIKE 'assignment_id'")->fetch();
    if ($assignment && stripos($assignment['Extra'] ?? '', 'auto_increment') === false) {
        $duplicates = (int)$pdo->query('SELECT COUNT(*) FROM (SELECT assignment_id FROM lead_assignments GROUP BY assignment_id HAVING COUNT(*) > 1) duplicates')->fetchColumn();
        if ($duplicates !== 0) throw new RuntimeException('Duplicate assignment IDs prevent safe mobile migration');
        if (!$pdo->query("SHOW INDEX FROM lead_assignments WHERE Key_name = 'PRIMARY'")->fetchAll()) $pdo->exec('ALTER TABLE lead_assignments ADD PRIMARY KEY (assignment_id)');
        $pdo->exec('ALTER TABLE lead_assignments MODIFY assignment_id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT');
    }
    // Earlier app builds wrote words into the VARCHAR(5) status column and they were truncated.
    $pdo->exec("UPDATE lead_assignments SET status = CASE status WHEN 'pendi' THEN '1' WHEN 'reque' THEN '2' WHEN 'accep' THEN '3' WHEN 'compl' THEN '5' WHEN 'cance' THEN '10' ELSE status END WHERE status IN ('pendi','reque','accep','compl','cance')");

    $pdo->exec("CREATE TABLE IF NOT EXISTS mobile_parents (
        parent_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        mobile CHAR(10) NOT NULL UNIQUE,
        name VARCHAR(100) NULL, email VARCHAR(100) NULL, location VARCHAR(255) NULL,
        class_pref VARCHAR(50) NULL, board_pref VARCHAR(50) NULL, budget_pref VARCHAR(50) NULL,
        is_blocked TINYINT(1) NOT NULL DEFAULT 0,
        legacy_user_id INT NULL,
        created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mobile_lead_skips (
        tutor_id INT UNSIGNED NOT NULL, lead_id INT UNSIGNED NOT NULL, created_at DATETIME NOT NULL,
        PRIMARY KEY (tutor_id, lead_id)
    ) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mobile_api_tokens (
        token_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        user_type ENUM('parent','tutor','admin') NOT NULL, user_id INT NOT NULL,
        token_hash CHAR(64) NOT NULL UNIQUE, expires_at DATETIME NOT NULL, revoked_at DATETIME NULL, created_at DATETIME NOT NULL,
        INDEX idx_mobile_token_user (user_type, user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $addColumn('mobile_api_tokens', 'refresh_id', 'BIGINT UNSIGNED NULL');
    if (!$pdo->query("SHOW INDEX FROM mobile_api_tokens WHERE Key_name = 'idx_mobile_token_refresh'")->fetch()) {
        $pdo->exec('ALTER TABLE mobile_api_tokens ADD INDEX idx_mobile_token_refresh (refresh_id)');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS mobile_api_refresh_tokens (
        refresh_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        family_id CHAR(32) NOT NULL,
        user_type ENUM('parent','tutor','admin') NOT NULL, user_id INT NOT NULL,
        token_hash CHAR(64) NOT NULL UNIQUE, expires_at DATETIME NOT NULL, revoked_at DATETIME NULL,
        replaced_by BIGINT UNSIGNED NULL, created_at DATETIME NOT NULL,
        INDEX idx_mobile_refresh_family (family_id), INDEX idx_mobile_refresh_user (user_type, user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mobile_api_otps (
        otp_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        phone VARCHAR(20) NOT NULL, user_type ENUM('parent','tutor','admin') NOT NULL,
        otp_hash CHAR(64) NOT NULL, expires_at DATETIME NOT NULL, attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
        consumed_at DATETIME NULL, created_at DATETIME NOT NULL, network_key CHAR(64) NOT NULL DEFAULT '',
        INDEX idx_mobile_otp_lookup (phone, user_type, expires_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $addColumn('mobile_api_otps', 'network_key', "CHAR(64) NOT NULL DEFAULT ''");
    $pdo->exec("ALTER TABLE mobile_api_otps MODIFY user_type ENUM('parent','tutor','admin') NOT NULL");
    $pdo->exec('CREATE TABLE IF NOT EXISTS mobile_api_rate_limits (
        rate_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        scope_name VARCHAR(32) NOT NULL, key_hash CHAR(64) NOT NULL, created_at DATETIME NOT NULL,
        INDEX idx_mobile_rate_lookup (scope_name, key_hash, created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    if ($current < 2) {
        // Parent tokens issued before v2 point at CRM users.user_id; they must not resolve to mobile_parents ids.
        $pdo->exec("UPDATE mobile_api_tokens SET revoked_at = NOW() WHERE user_type = 'parent' AND revoked_at IS NULL AND refresh_id IS NULL");
    }
    $pdo->prepare('INSERT INTO mobile_api_schema (id, version) VALUES (1, ?) ON DUPLICATE KEY UPDATE version = VALUES(version)')->execute([MOBILE_SCHEMA_VERSION]);
}

function enforceApiRateLimit($pdo, $scope, $key, $limit, $windowSeconds) {
    $keyHash = hash('sha256', (string)$key);
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM mobile_api_rate_limits WHERE scope_name = ? AND key_hash = ? AND created_at >= DATE_SUB(NOW(), INTERVAL ? SECOND)');
    $stmt->execute([$scope, $keyHash, $windowSeconds]);
    if ((int)$stmt->fetchColumn() >= $limit) return false;
    $stmt = $pdo->prepare('INSERT INTO mobile_api_rate_limits (scope_name, key_hash, created_at) VALUES (?, ?, NOW())');
    $stmt->execute([$scope, $keyHash]);
    if (random_int(1, 100) === 1) $pdo->exec('DELETE FROM mobile_api_rate_limits WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 DAY)');
    return true;
}
