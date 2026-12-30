<?php
// api.php - Master REST API Router for TryMyTutor Mobile Application
ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(function (Throwable $error) {
    error_log('Mobile API unhandled exception: ' . $error->getMessage() . ' @ ' . $error->getFile() . ':' . $error->getLine());
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store, private');
    }
    echo json_encode(['success'=>false, 'error'=>'Internal server error']);
    exit;
});
// Enable CORS and JSON Content-Type
if (!empty($_SERVER['HTTP_ORIGIN'])) {
    $origin = strtolower(rtrim((string)$_SERVER['HTTP_ORIGIN'], '/'));
    $allowedOrigins = ['https://trymytutor.in', 'https://www.trymytutor.in'];
    if (in_array($origin, $allowedOrigins, true)) header('Access-Control-Allow-Origin: ' . $origin);
    elseif (strcasecmp((string)($_SERVER['REQUEST_METHOD'] ?? ''), 'OPTIONS') === 0) { http_response_code(403); exit; }
}
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header('Vary: Origin');
header("Content-Type: application/json; charset=UTF-8");

// Handle OPTIONS preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST, OPTIONS');
    echo json_encode(['success'=>false, 'error'=>'Method not allowed']); exit;
}
$requestHost = strtolower(preg_replace('/:\\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
$isLoopback = in_array((string)($_SERVER['REMOTE_ADDR'] ?? ''), ['127.0.0.1', '::1'], true);
$isLocalHost = $isLoopback && in_array($requestHost, ['localhost', '127.0.0.1', '::1'], true);
$trustedProxies = array_filter(array_map('trim', explode(',', (string)(getenv('MOBILE_TRUSTED_PROXIES') ?: ''))));
$forwardedHttps = in_array((string)($_SERVER['REMOTE_ADDR'] ?? ''), $trustedProxies, true)
    && strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
$isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
    || $forwardedHttps;
if (!$isLocalHost && !empty($_SERVER['HTTP_HOST']) && !$isHttps) {
    http_response_code(400);
    echo json_encode(['success'=>false, 'error'=>'HTTPS is required']); exit;
}

require_once 'db.php';
require_once 'security.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/DiscoveryController.php';
require_once 'controllers/ParentController.php';
require_once 'controllers/TutorController.php';
require_once 'controllers/ChatController.php';
require_once 'controllers/AdminController.php';

try { ensureMobileSecuritySchema($pdo); } catch (Throwable $e) {
    error_log('Mobile API schema migration failed: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode(['success'=>false, 'error'=>'API storage is unavailable']); exit;
}

if (!jwtConfigured()) {
    error_log('Mobile API: MOBILE_JWT_SECRET is missing or shorter than 32 characters');
    http_response_code(503);
    echo json_encode(['success'=>false, 'error'=>'Authentication is not configured']); exit;
}

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, private');
header('Pragma: no-cache');

function failFast($status, $message) {
    http_response_code($status);
    echo json_encode(['success'=>false, 'error'=>$message]); exit;
}

// Bound request size and reject malformed JSON rather than silently treating it as empty input.
function getRequestData() {
    if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 65536) failFast(413, 'Request body is too large');
    $json = file_get_contents('php://input', false, null, 0, 65537);
    if (strlen($json) > 65536) failFast(413, 'Request body is too large');
    if ($json !== '' && stripos((string)($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') !== false) {
        $data = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) failFast(400, 'Invalid JSON request body');
        return array_merge($_GET, $_POST, $data);
    }
    return array_merge($_GET, $_POST);
}

$request = getRequestData();
// Reject arrays/objects where scalar fields are expected to keep controller validation predictable.
$arrayFields = ['subjects', 'skill_ids', 'classes', 'boards', 'available_slots', 'slots', 'tags'];
foreach ($request as $key => $value) {
    if (is_array($value)) {
        if (!in_array((string)$key, $arrayFields, true) || count($value) > 100) failFast(422, 'Invalid request field: ' . (string)$key);
        foreach ($value as $item) if (!is_scalar($item) || strlen((string)$item) > 4000) failFast(422, 'Invalid request field: ' . (string)$key);
    } elseif (is_object($value) || strlen((string)$value) > 8000) {
        failFast(422, 'Invalid request field: ' . (string)$key);
    }
}
$integerFields = ['tutor_id','parent_id','user_id','lead_id','requirement_id','booking_id','assignment_id','category_id','rating','max_rate','radius_km','travel_radius_km','item_id','receiver_id','after_id','page'];
foreach ($integerFields as $field) {
    if (array_key_exists($field, $request) && filter_var($request[$field], FILTER_VALIDATE_INT) === false) failFast(422, 'Invalid integer field: ' . $field);
}
foreach (['bid_amount','hourly_rate'] as $field) {
    if (array_key_exists($field, $request) && (!is_numeric($request[$field]) || !is_finite((float)$request[$field]))) failFast(422, 'Invalid numeric field: ' . $field);
}
if (array_key_exists('endpoint', $_GET) || array_key_exists('action', $_GET) || array_key_exists('action', $_POST)) failFast(404, 'Query-string route selection is disabled');

// Resolve the route endpoint
function resolveEndpoint() {
    if (!empty($_SERVER['PATH_INFO'])) return '/' . trim(str_replace('api/', '', $_SERVER['PATH_INFO']), '/');
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $pos = strpos($uri, 'mobileapp/');
    if ($pos !== false) {
        $sub = trim(str_replace('api.php', '', substr($uri, $pos + strlen('mobileapp/'))), '/');
        if ($sub !== '') return '/' . str_replace('api/', '', $sub);
    }
    return '/';
}
$normalizedRoute = trim(preg_replace('#^/(api/)?v1(/|$)#', '', resolveEndpoint()), '/');

// route => [method, access, handler]. access: 'public' | 'any' (any signed-in role) | role name | 'chat'.
// For role routes the caller's id is injected as parent_id / tutor_id, overriding any client-supplied value.
$routes = [
    'auth/send-otp'             => ['POST', 'public', ['AuthController', 'sendOtp']],
    'auth/login'                => ['POST', 'public', ['AuthController', 'loginOrSignup']],
    'auth/admin-login'          => ['POST', 'public', ['AuthController', 'adminLogin']],
    'auth/refresh'              => ['POST', 'public', ['AuthController', 'refresh']],
    'auth/logout'               => ['POST', 'public', ['AuthController', 'logout']],
    'auth/me'                   => ['GET',  'any',    null],

    'discovery/categories'      => ['GET',  'public', ['DiscoveryController', 'getCategories']],
    'discovery/skills'          => ['GET',  'public', ['DiscoveryController', 'getSkills']],
    'discovery/locations'       => ['GET',  'public', ['DiscoveryController', 'getLocations']],
    'public/search-tutors'      => ['GET',  'public', ['ParentController', 'searchTutors']],
    'public/tutor-profile'      => ['GET',  'public', ['ParentController', 'getTutor']],

    'parent/book-demo'          => ['POST', 'parent', ['ParentController', 'bookDemo']],
    'parent/post-requirement'   => ['POST', 'parent', ['ParentController', 'postRequirement']],
    'parent/requirements'       => ['GET',  'parent', ['ParentController', 'getRequirements']],
    'parent/close-requirement'  => ['POST', 'parent', ['ParentController', 'closeRequirement']],
    'parent/auction-bids'       => ['GET',  'parent', ['ParentController', 'getAuctionBids']],
    'parent/my-tutors'          => ['GET',  'parent', ['ParentController', 'getMyTutors']],
    'parent/reschedule-booking' => ['POST', 'parent', ['ParentController', 'rescheduleBooking']],
    'parent/cancel-booking'     => ['POST', 'parent', ['ParentController', 'cancelBooking']],
    'parent/rate-booking'       => ['POST', 'parent', ['ParentController', 'rateBooking']],
    'parent/profile'            => ['GET',  'parent', ['ParentController', 'getProfile']],
    'parent/update-profile'     => ['POST', 'parent', ['ParentController', 'updateProfile']],

    'tutor/checklist'           => ['GET',  'tutor',  ['TutorController', 'getChecklist']],
    'tutor/update-subjects'     => ['POST', 'tutor',  ['TutorController', 'updateSubjects']],
    'tutor/update-availability' => ['POST', 'tutor',  ['TutorController', 'updateAvailability']],
    'tutor/accept-agreement'    => ['POST', 'tutor',  ['TutorController', 'acceptAgreement']],
    'tutor/matching-leads'      => ['GET',  'tutor',  ['TutorController', 'getMatchingLeads']],
    'tutor/lead-details'        => ['GET',  'tutor',  ['TutorController', 'getLeadDetails']],
    'tutor/skip-lead'           => ['POST', 'tutor',  ['TutorController', 'skipLead']],
    'tutor/submit-bid'          => ['POST', 'tutor',  ['TutorController', 'submitBid']],
    'tutor/respond-booking'     => ['POST', 'tutor',  ['TutorController', 'respondBooking']],
    'tutor/complete-booking'    => ['POST', 'tutor',  ['TutorController', 'completeBooking']],
    'tutor/agenda'              => ['GET',  'tutor',  ['TutorController', 'getAgenda']],
    'tutor/profile'             => ['GET',  'tutor',  ['TutorController', 'getProfile']],
    'tutor/update-profile'      => ['POST', 'tutor',  ['TutorController', 'updateProfile']],

    'chat/conversations'        => ['GET',  'chat',   ['ChatController', 'getConversations']],
    'chat/history'              => ['GET',  'chat',   ['ChatController', 'getHistory']],
    'chat/send'                 => ['POST', 'chat',   ['ChatController', 'sendMessage']],

    'admin/ops-overview'        => ['GET',  'admin',  ['AdminController', 'getOpsOverview']],
    'admin/resolve-action'      => ['POST', 'admin',  ['AdminController', 'resolveOpsAction']],
    'admin/pending-approvals'   => ['GET',  'admin',  ['AdminController', 'getPendingApprovals']],
    'admin/approve-tutor'       => ['POST', 'admin',  ['AdminController', 'approveTutor']],
];

$clientIp = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
// Rate limits run before any handler so throttled requests have no side effects.
if (!enforceApiRateLimit($pdo, 'api-ip', $clientIp, 300, 60)) failFast(429, 'Too many requests');
if (strpos($normalizedRoute, 'auth/') === 0 && $normalizedRoute !== 'auth/me' && !enforceApiRateLimit($pdo, 'auth-ip', $clientIp, 30, 60)) failFast(429, 'Too many authentication requests');

$response = null;
if ($normalizedRoute === '') {
    $index = [];
    foreach ($routes as $path => $def) $index[] = $def[0] . ' /api/v1/' . $path . ($def[1] === 'public' ? '' : ' [' . $def[1] . ']');
    $response = ['success' => true, 'service' => 'TryMyTutor Mobile REST API v1', 'version' => '1.1.0', 'endpoints' => $index];
} elseif (!isset($routes[$normalizedRoute])) {
    $response = apiResponse(false, 'Endpoint not found', [], 404);
} else {
    [$method, $access, $handler] = $routes[$normalizedRoute];
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method . ', OPTIONS');
        $response = apiResponse(false, 'Method not allowed', [], 405);
    } elseif ($access === 'public') {
        if (in_array($normalizedRoute, ['public/search-tutors', 'public/tutor-profile', 'discovery/locations'], true)
            && bearerToken() === '' && !enforceApiRateLimit($pdo, 'guest-ip', $clientIp, 60, 60)) failFast(429, 'Too many requests');
        unset($request['parent_id'], $request['user_id'], $request['user_type'], $request['role_id']);
        $response = call_user_func($handler, $pdo, $request);
    } else {
        $roles = $access === 'any' ? null : ($access === 'chat' ? ['parent', 'tutor'] : $access);
        $actor = authenticateApiRequest($pdo, $roles);
        if (isset($actor['success'])) {
            $response = $actor;
        } elseif ($handler === null) {
            $response = AuthController::me($pdo, $actor);
        } else {
            if ($access === 'parent') $request['parent_id'] = $actor['user_id'];
            if ($access === 'tutor') $request['tutor_id'] = $actor['user_id'];
            if ($access === 'chat') {
                $request['user_type'] = $request['sender_type'] = $actor['user_type'];
                $request['user_id'] = $request['sender_id'] = $actor['user_id'];
                if ($actor['user_type'] === 'parent') $request['parent_id'] = $actor['user_id'];
                else $request['tutor_id'] = $actor['user_id'];
            }
            $response = call_user_func($handler, $pdo, $request);
        }
    }
}

if (!isset($response['success'])) $response = apiResponse(false, 'Unexpected API response', [], 500);
if ($response['success'] === false && http_response_code() < 400) http_response_code(422);

echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
