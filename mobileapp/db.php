<?php
// db.php - Database connection helper with automatic Local vs Live environment detection

$isLocal = false;

if (!isset($_SERVER['HTTP_HOST'])) {
    // CLI execution on local machine
    $isLocal = true;
} else if (in_array((string)($_SERVER['REMOTE_ADDR'] ?? ''), ['127.0.0.1', '::1'], true)
    && in_array(strtolower(preg_replace('/:\\d+$/', '', (string)$_SERVER['HTTP_HOST'])), ['localhost', '127.0.0.1', '::1'], true)) {
    // Localhost only when the TCP peer is also loopback; Host headers are client controlled.
    $isLocal = true;
}

// Developer-machine overrides (e.g. MOBILE_OTP_DEV). This file must never be uploaded to the live server.
if ($isLocal && is_file(__DIR__ . '/config.local.php')) require_once __DIR__ . '/config.local.php';

$host = getenv('MOBILE_DB_HOST') ?: 'localhost';
$db = getenv('MOBILE_DB_NAME') ?: ($isLocal ? 'trymytutor_delhi' : '');
$user = getenv('MOBILE_DB_USER') ?: ($isLocal ? 'root' : '');
$pass = getenv('MOBILE_DB_PASS') !== false ? getenv('MOBILE_DB_PASS') : '';

if (!$isLocal && ($db === '' || $user === '' || $pass === '')) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => 'Database environment is not configured']);
    exit;
}
if ($isLocal && ($db === '' || $user === '')) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => 'Local database environment is not configured']);
    exit;
}

$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     http_response_code(503);
     header('Content-Type: application/json');
     echo json_encode([
         'success' => false,
         'error' => 'Database connection unavailable'
     ]);
     exit;
}
