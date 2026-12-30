<?php
// End-to-end API test against a LOCAL install. Creates test parents/tutors/leads in the local database.
// Usage: php tools/api_smoke_test.php [base_url]   (default http://localhost/trymytutor.in/mobileapp/api/v1)
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$base = rtrim($argv[1] ?? 'http://localhost/trymytutor.in/mobileapp/api/v1', '/');
if (!preg_match('#^http://(localhost|127\.0\.0\.1)[:/]#', $base . '/')) { fwrite(STDERR, "Refusing to run against a non-local URL\n"); exit(1); }

require __DIR__ . '/../db.php';
// Local-only reset so repeated runs are not throttled.
$pdo->exec('DELETE FROM mobile_api_otps');
$pdo->exec('DELETE FROM mobile_api_rate_limits');
$pdo->exec("UPDATE users SET mobile = '9811100001' WHERE user_id = 1 AND (mobile IS NULL OR mobile = '')");

$pass = 0; $fail = 0;
function call($method, $path, $body = null, $token = null) {
    global $base;
    $ch = curl_init($base . '/' . $path . ($method === 'GET' && $body ? '?' . http_build_query($body) : ''));
    $headers = ['Content-Type: application/json'];
    if ($token) $headers[] = 'Authorization: Bearer ' . $token;
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $headers]);
    if ($method === 'POST') curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body ?: new stdClass()));
    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, json_decode($raw, true), $raw];
}
function check($name, $cond, $detail = '') {
    global $pass, $fail;
    if ($cond) { $pass++; echo "  PASS  {$name}\n"; }
    else { $fail++; echo "  FAIL  {$name}  " . substr((string)$detail, 0, 300) . "\n"; }
}
function expect($name, $res, $code) { check($name . " [{$code}]", $res[0] === $code, $res[0] . ' ' . $res[2]); return $res[1]; }
function login($role, $phone, $name = '') {
    $otp = call('POST', 'auth/send-otp', ['phone' => $phone, 'role' => $role])[1]['dev_otp'] ?? '';
    $path = $role === 'admin' ? 'auth/admin-login' : 'auth/login';
    return call('POST', $path, ['phone' => $phone, 'otp' => $otp, 'role' => $role, 'name' => $name]);
}
$rand = function () { return '7' . str_pad((string)random_int(0, 999999999), 9, '0', STR_PAD_LEFT); };
$tomorrow = date('Y-m-d', strtotime('+1 day'));

echo "Guest browsing\n";
expect('categories without token', call('GET', 'discovery/categories'), 200);
expect('skills search', call('GET', 'discovery/skills', ['query' => 'Class']), 200);
$search = expect('search tutors as guest', call('GET', 'public/search-tutors'), 200);
check('search only returns approved tutors', count($search['tutors'] ?? []) > 0 && !array_filter($search['tutors'], function ($t) { return $t['id'] < 100; }));
check('search hides phone numbers', strpos(json_encode($search), '98990') === false);
expect('tutor profile as guest', call('GET', 'public/tutor-profile', ['tutor_id' => 101]), 200);
expect('unapproved tutor profile hidden', call('GET', 'public/tutor-profile', ['tutor_id' => 3]), 404);

echo "Auth\n";
expect('protected route without token', call('GET', 'parent/profile'), 401);
expect('garbage token', call('GET', 'parent/profile', null, str_repeat('a', 64)), 401);
expect('invalid phone rejected', call('POST', 'auth/send-otp', ['phone' => '12345', 'role' => 'parent']), 422);
$p1Phone = $rand();
$otp = call('POST', 'auth/send-otp', ['phone' => $p1Phone, 'role' => 'parent'])[1]['dev_otp'];
expect('wrong OTP', call('POST', 'auth/login', ['phone' => $p1Phone, 'otp' => $otp === '111111' ? '222222' : '111111', 'role' => 'parent']), 401);
$p1 = expect('parent signup', call('POST', 'auth/login', ['phone' => $p1Phone, 'otp' => $otp, 'role' => 'parent', 'name' => 'Test Parent']), 200);
expect('OTP cannot be reused', call('POST', 'auth/login', ['phone' => $p1Phone, 'otp' => $otp, 'role' => 'parent']), 401);
check('login returns access + refresh token', !empty($p1['access_token']) && !empty($p1['refresh_token']) && $p1['expires_in'] <= 86400);
$P1 = $p1['access_token'];
expect('auth/me', call('GET', 'auth/me', null, $P1), 200);
$P2 = login('parent', $rand(), 'Other Parent')[1]['access_token'];
$T1 = login('tutor', '9899012345')[1]['access_token'];
$T4 = login('tutor', '9899012348')[1]['access_token'];
$newTutor = login('tutor', $rand(), 'Fresh Tutor')[1];
$TN = $newTutor['access_token'];

echo "JWT\n";
require_once __DIR__ . '/../security.php';
[$h64, $c64] = explode('.', $P2);
$jwtHeader = json_decode(base64UrlDecode($h64), true);
$jwtClaims = json_decode(base64UrlDecode($c64), true);
check('access token is HS256 JWT with 15 min expiry', $jwtHeader === ['alg' => 'HS256', 'typ' => 'JWT'] && $jwtClaims['exp'] - $jwtClaims['iat'] === 900 && $jwtClaims['role'] === 'parent', json_encode([$jwtHeader, $jwtClaims]));
check('refresh token is opaque with 30 day expiry', preg_match('/^[a-f0-9]{64}$/', $p1['refresh_token']) && $p1['refresh_expires_in'] === 2592000 && $p1['expires_in'] === 900);
$forge = function ($header, $claims, $secret) {
    $s = base64UrlEncode(json_encode($header)) . '.' . base64UrlEncode(json_encode($claims));
    return $s . '.' . base64UrlEncode(hash_hmac('sha256', $s, $secret, true));
};
$none = base64UrlEncode(json_encode(['alg' => 'none', 'typ' => 'JWT'])) . '.' . $c64 . '.';
expect('alg:none token rejected', call('GET', 'parent/profile', null, $none . 'x'), 401);
expect('payload tampered (role -> admin) rejected', call('GET', 'admin/ops-overview', null, base64UrlEncode(json_encode($jwtHeader)) . '.' . base64UrlEncode(json_encode(['role' => 'admin'] + $jwtClaims)) . '.' . explode('.', $P2)[2]), 401);
expect('token signed with wrong secret rejected', call('GET', 'parent/profile', null, $forge($jwtHeader, $jwtClaims, str_repeat('k', 64))), 401);
expect('expired token rejected even with live jti', call('GET', 'parent/profile', null, $forge($jwtHeader, ['exp' => time() - 10] + $jwtClaims, jwtSecrets()[0])), 401);
expect('validly signed token whose role differs from the session rejected', call('GET', 'admin/ops-overview', null, $forge($jwtHeader, ['role' => 'admin', 'sub' => '1'] + $jwtClaims, jwtSecrets()[0])), 401);
expect('validly signed token with unknown jti rejected', call('GET', 'parent/profile', null, $forge($jwtHeader, ['jti' => str_repeat('0', 32)] + $jwtClaims, jwtSecrets()[0])), 401);
expect('genuine token accepted', call('GET', 'parent/profile', null, $P2), 200);

echo "Role-based authorization\n";
expect('parent on tutor route', call('GET', 'tutor/agenda', null, $P1), 403);
expect('tutor on parent route', call('GET', 'parent/my-tutors', null, $T1), 403);
expect('parent on admin route', call('GET', 'admin/pending-approvals', null, $P1), 403);
expect('tutor on admin route', call('GET', 'admin/ops-overview', null, $T1), 403);
expect('admin OTP for non-admin number gives no token', call('POST', 'auth/admin-login', ['phone' => $p1Phone, 'otp' => '123456']), 401);

echo "Parent booking flow\n";
expect('past date rejected', call('POST', 'parent/book-demo', ['tutor_id' => 101, 'date' => '2020-01-01', 'slot' => '5:00 pm'], $P1), 422);
expect('unapproved tutor cannot be booked', call('POST', 'parent/book-demo', ['tutor_id' => 3, 'date' => $tomorrow, 'slot' => '5:00 pm'], $P1), 404);
$b = expect('book demo', call('POST', 'parent/book-demo', ['tutor_id' => 101, 'date' => $tomorrow, 'slot' => '5:00 pm', 'subject' => 'Maths', 'parent_id' => 1], $P1), 200);
$bookingId = $b['booking_id'] ?? 0;
expect('duplicate active booking', call('POST', 'parent/book-demo', ['tutor_id' => 101, 'date' => $tomorrow, 'slot' => '6:00 pm'], $P1), 409);
$row = $pdo->query('SELECT a.status, l.mobile_parent_id, l.assign_user_id, l.other_refrence FROM lead_assignments a JOIN leads l ON l.lead_id = a.lead_id WHERE a.assignment_id = ' . (int)$bookingId)->fetch();
check('booking stored with CRM status code 2', ($row['status'] ?? '') === '2', json_encode($row));
check('lead routed to CRM staff queue, owner in mobile_parent_id', preg_match('/^User\d+$/', (string)$row['assign_user_id']) && (int)$row['mobile_parent_id'] === (int)$p1['user']['id'], json_encode($row));
$crm = $pdo->query('SELECT reply_from, report, (SELECT COUNT(*) FROM tutor_lead_refrences r WHERE r.assignment_id = a.assignment_id AND r.tutor_id = 101) AS refs FROM lead_assignments a WHERE assignment_id = ' . (int)$bookingId)->fetch();
check('CRM sees tutor name, note and tutor-lead reference', strpos($crm['reply_from'], 'Rakesh Sharma-') === 0 && strpos($crm['report'], '[App] Demo requested') === 0 && (int)$crm['refs'] === 1, json_encode($crm));
expect('other parent cannot cancel (IDOR)', call('POST', 'parent/cancel-booking', ['booking_id' => $bookingId], $P2), 404);
expect('other parent cannot reschedule (IDOR)', call('POST', 'parent/reschedule-booking', ['booking_id' => $bookingId, 'new_date' => $tomorrow, 'new_slot' => '4 pm'], $P2), 404);
expect('cannot rate before acceptance', call('POST', 'parent/rate-booking', ['booking_id' => $bookingId, 'rating' => 5], $P1), 404);
$mine = expect('my tutors', call('GET', 'parent/my-tutors', null, $P1), 200);
check('booking shows as requested', ($mine['bookings'][0]['status'] ?? '') === 'requested');

echo "Tutor handles the booking\n";
$agenda = expect('tutor agenda', call('GET', 'tutor/agenda', null, $T1), 200);
$item = array_values(array_filter($agenda['agenda'], function ($a) use ($bookingId) { return $a['booking_id'] === $bookingId; }))[0] ?? null;
check('phone hidden before accept', $item && $item['student_phone'] === null);
expect('other tutor cannot accept (IDOR)', call('POST', 'tutor/respond-booking', ['booking_id' => $bookingId, 'response' => 'accept'], $T4), 404);
expect('accept booking', call('POST', 'tutor/respond-booking', ['booking_id' => $bookingId, 'response' => 'accept'], $T1), 200);
$agenda = call('GET', 'tutor/agenda', null, $T1)[1];
$item = array_values(array_filter($agenda['agenda'], function ($a) use ($bookingId) { return $a['booking_id'] === $bookingId; }))[0] ?? null;
check('phone visible after accept', $item && $item['student_phone'] === $p1Phone);
expect('cannot complete a future demo', call('POST', 'tutor/complete-booking', ['booking_id' => $bookingId], $T1), 409);
expect('parent reschedules to today', call('POST', 'parent/reschedule-booking', ['booking_id' => $bookingId, 'new_date' => date('Y-m-d'), 'new_slot' => '5:00 pm'], $P1), 200);
expect('tutor marks demo done', call('POST', 'tutor/complete-booking', ['booking_id' => $bookingId], $T1), 200);
expect('rating out of range', call('POST', 'parent/rate-booking', ['booking_id' => $bookingId, 'rating' => 9], $P1), 422);
expect('parent rates', call('POST', 'parent/rate-booking', ['booking_id' => $bookingId, 'rating' => 5, 'tags' => ['On time', 'Patient']], $P1), 200);
expect('cannot rate twice', call('POST', 'parent/rate-booking', ['booking_id' => $bookingId, 'rating' => 1], $P1), 404);
$crm = $pdo->query('SELECT status, report FROM lead_assignments WHERE assignment_id = ' . (int)$bookingId)->fetch();
check('CRM status is 5 (Demo Given)', $crm['status'] === '5');
check('CRM note has full history', strpos($crm['report'], 'Tutor accepted demo') && strpos($crm['report'], 'Tutor marked demo done') && strpos($crm['report'], 'Parent rated 5/5'), $crm['report']);

echo "Chat\n";
expect('parent sends message', call('POST', 'chat/send', ['receiver_id' => 101, 'message' => 'Hello tutor'], $P1), 200);
expect('unconnected tutor cannot message parent', call('POST', 'chat/send', ['receiver_id' => $p1['user']['id'], 'message' => 'spam'], $T4), 403);
expect('unconnected parent cannot read history', call('GET', 'chat/history', ['tutor_id' => 101], $P2), 404);
$conv = expect('tutor conversations', call('GET', 'chat/conversations', null, $T1), 200);
$c = array_values(array_filter($conv['conversations'], function ($x) use ($p1) { return $x['peer_id'] === $p1['user']['id']; }))[0] ?? null;
check('conversation preview + unread count correct', $c && $c['last_message'] === 'Hello tutor' && $c['unread_count'] === 1, json_encode($c));
$hist = expect('tutor reads history', call('GET', 'chat/history', ['parent_id' => $p1['user']['id']], $T1), 200);
check('history contains message', end($hist['messages'])['message'] === 'Hello tutor');
expect('admin cannot use chat', call('GET', 'chat/conversations', null, 'x'), 401);

echo "Requirement + bidding\n";
$req = expect('post requirement', call('POST', 'parent/post-requirement', ['subject_class' => 'Physics Class 12', 'timing' => 'Tue/Thu 6 pm', 'budget' => '400-500', 'remarks' => 'Need help with optics'], $P1), 200);
$reqId = $req['requirement_id'] ?? 0;
expect('unapproved tutor cannot see leads', call('GET', 'tutor/matching-leads', null, $TN), 403);
$leads = expect('approved tutor sees leads', call('GET', 'tutor/matching-leads', null, $T1), 200);
check('requirement visible to tutors', in_array($reqId, array_column($leads['leads'], 'lead_id'), true));
check('direct demo leads are not in the marketplace', !in_array($b['lead_id'] ?? -1, array_column($leads['leads'], 'lead_id'), true));
expect('direct demo lead details hidden', call('GET', 'tutor/lead-details', ['lead_id' => $b['lead_id'] ?? 0], $T4), 404);
expect('submit bid', call('POST', 'tutor/submit-bid', ['lead_id' => $reqId, 'bid_amount' => 450, 'pitch' => 'Fundamentals first'], $T1), 200);
expect('one bid per lead', call('POST', 'tutor/submit-bid', ['lead_id' => $reqId, 'bid_amount' => 300], $T1), 409);
expect('second tutor bids', call('POST', 'tutor/submit-bid', ['lead_id' => $reqId, 'bid_amount' => 420], $T4), 200);
$bids = expect('parent sees bids', call('GET', 'parent/auction-bids', ['requirement_id' => $reqId, 'sort' => 'price'], $P1), 200);
check('two bids, sorted by price', count($bids['bids']) === 2 && $bids['bids'][0]['bid_amount'] == 420 && $bids['stats']['avg_bid'] == 435, json_encode($bids['stats'] ?? null));
expect('other parent cannot see bids (IDOR)', call('GET', 'parent/auction-bids', ['requirement_id' => $reqId], $P2), 404);
expect('book bidder from requirement', call('POST', 'parent/book-demo', ['tutor_id' => 104, 'requirement_id' => $reqId, 'date' => $tomorrow, 'slot' => '6:00 pm'], $P1), 200);
expect('cannot book on someone else\'s requirement', call('POST', 'parent/book-demo', ['tutor_id' => 102, 'requirement_id' => $reqId, 'date' => $tomorrow, 'slot' => '6:00 pm'], $P2), 404);
expect('skip lead', call('POST', 'tutor/skip-lead', ['lead_id' => $reqId], $T4), 200);
$leads = call('GET', 'tutor/matching-leads', null, $T4)[1];
check('skipped lead hidden', !in_array($reqId, array_column($leads['leads'], 'lead_id'), true));
expect('requirements list', call('GET', 'parent/requirements', null, $P1), 200);
call('POST', 'parent/post-requirement', ['subject_class' => 'A', 'timing' => 'x', 'budget' => '1'], $P1);
call('POST', 'parent/post-requirement', ['subject_class' => 'B', 'timing' => 'x', 'budget' => '1'], $P1);
expect('max 3 open requirements', call('POST', 'parent/post-requirement', ['subject_class' => 'C', 'timing' => 'x', 'budget' => '1'], $P1), 409);

echo "Tutor onboarding + website data sync\n";
$aboutBefore = $pdo->query('SELECT about_tutor FROM tutors WHERE tutor_id = 101')->fetchColumn();
expect('unknown subject rejected', call('POST', 'tutor/update-subjects', ['subjects' => ['Not A Real Subject'], 'classes' => ['10']], $T1), 422);
$skills = $pdo->query('SELECT skill_name FROM skills ORDER BY skill_id LIMIT 2')->fetchAll(PDO::FETCH_COLUMN);
expect('update subjects', call('POST', 'tutor/update-subjects', ['subjects' => $skills, 'classes' => ['9', '10'], 'boards' => ['CBSE']], $T1), 200);
check('subjects written to tutor_skills (website search table)', (int)$pdo->query('SELECT COUNT(*) FROM tutor_skills WHERE tutor_id = 101')->fetchColumn() === 2);
check('bio not overwritten', $pdo->query('SELECT about_tutor FROM tutors WHERE tutor_id = 101')->fetchColumn() === $aboutBefore);
expect('availability with radius', call('POST', 'tutor/update-availability', ['slots' => ['Mon 5pm', 'Wed 5pm'], 'radius_km' => 6], $TN), 200);
expect('accept agreement', call('POST', 'tutor/accept-agreement', ['accepted' => true], $TN), 200);
expect('long tutor name rejected', call('POST', 'tutor/update-profile', ['name' => str_repeat('x', 60)], $TN), 422);
expect('tutor profile update', call('POST', 'tutor/update-profile', ['name' => 'Fresh Tutor', 'about_tutor' => 'Bio', 'hourly_rate' => 400], $TN), 200);
$chk = expect('checklist', call('GET', 'tutor/checklist', null, $TN), 200);
check('checklist 75% (subjects pending)', ($chk['progress_percent'] ?? 0) === 75, json_encode($chk));

echo "Admin\n";
$admin = login('admin', '9811100001')[1];
$A = $admin['access_token'] ?? '';
check('admin login', $A !== '', json_encode($admin));
expect('admin pending approvals', call('GET', 'admin/pending-approvals', null, $A), 200);
expect('admin on parent route', call('GET', 'parent/profile', null, $A), 403);
expect('approve tutor', call('POST', 'admin/approve-tutor', ['tutor_id' => $newTutor['user']['id']], $A), 200);
expect('approved tutor now sees leads', call('GET', 'tutor/matching-leads', null, $TN), 200);
expect('ops overview', call('GET', 'admin/ops-overview', null, $A), 200);

echo "Refresh rotation, reuse detection, logout\n";
$r1 = expect('refresh', call('POST', 'auth/refresh', ['refresh_token' => $p1['refresh_token']]), 200);
expect('old access token revoked after refresh', call('GET', 'parent/profile', null, $P1), 401);
expect('new access token works', call('GET', 'parent/profile', null, $r1['access_token']), 200);
expect('reusing rotated refresh token rejected', call('POST', 'auth/refresh', ['refresh_token' => $p1['refresh_token']]), 401);
expect('reuse detection revoked the whole family', call('GET', 'parent/profile', null, $r1['access_token']), 401);
expect('rotated-out refresh token also dead', call('POST', 'auth/refresh', ['refresh_token' => $r1['refresh_token']]), 401);
expect('logout', call('POST', 'auth/logout', null, $T4), 200);
expect('token dead after logout', call('GET', 'tutor/agenda', null, $T4), 401);
$T1b = login('tutor', '9899012345')[1]['access_token'];
expect('logout all devices', call('POST', 'auth/logout', ['all_devices' => true], $T1), 200);
expect('second device session dead after logout-all', call('GET', 'tutor/agenda', null, $T1b), 401);
expect('other users unaffected by logout-all', call('GET', 'tutor/agenda', null, $TN), 200);

echo "Input hardening\n";
expect('array in scalar field', call('POST', 'parent/book-demo', ['tutor_id' => [1]], $P2), 422);
expect('non-integer id', call('GET', 'public/tutor-profile', ['tutor_id' => '1 OR 1=1']), 422);
expect('SQL meta characters are inert', call('GET', 'public/search-tutors', ['subject' => "' OR '1'='1"]), 200);
expect('wrong HTTP method', call('GET', 'parent/book-demo', null, $P2), 405);
expect('unknown route', call('GET', 'nope/nothing'), 404);

echo "\n{$pass} passed, {$fail} failed\n";
exit($fail ? 1 : 0);
