<?php
// One-time CLI migration: earlier app builds stored parents in the CRM `users` table and wrote the parent's
// users.user_id into leads.assign_user_id (a CRM staff field). This links those leads to mobile_parents instead.
// Usage: php tools/migrate_legacy_parents.php            (dry run, prints the plan)
//        php tools/migrate_legacy_parents.php --apply    (writes; take a DB backup first)
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

require __DIR__ . '/../db.php';
require __DIR__ . '/../security.php';
ensureMobileSecuritySchema($pdo);
$apply = in_array('--apply', $argv, true);

function tenDigits($mobile) {
    $digits = preg_replace('/\D+/', '', (string)$mobile);
    return strlen($digits) >= 10 ? substr($digits, -10) : '';
}

$candidates = $pdo->query("SELECT DISTINCT u.user_id, u.username, u.name, u.mobile, u.email, u.location, u.class_pref, u.board_pref, u.budget_pref, u.is_admin
    FROM users u
    WHERE u.username LIKE 'parent\\_%'
       OR u.user_id IN (SELECT CAST(assign_user_id AS UNSIGNED) FROM leads WHERE assign_user_id REGEXP '^[0-9]+$' AND mobile_parent_id IS NULL)")->fetchAll();

$map = []; $skipped = [];
foreach ($candidates as $u) {
    $phone = tenDigits($u['mobile']);
    if ((int)$u['is_admin'] === 1 || $phone === '') { $skipped[] = "user {$u['user_id']} ({$u['username']}): " . ((int)$u['is_admin'] === 1 ? 'is a CRM admin' : 'no usable mobile'); continue; }
    $map[(int)$u['user_id']] = ['user' => $u, 'phone' => $phone];
}

$pdo->beginTransaction();
try {
    $chatCase = [];
    foreach ($map as $userId => &$entry) {
        $find = $pdo->prepare('SELECT parent_id, legacy_user_id FROM mobile_parents WHERE mobile = ?');
        $find->execute([$entry['phone']]);
        $parent = $find->fetch();
        if (!$parent) {
            $u = $entry['user'];
            $pdo->prepare('INSERT INTO mobile_parents (mobile, name, email, location, class_pref, board_pref, budget_pref, legacy_user_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NULL, NOW(), NOW())')
                ->execute([$entry['phone'], $u['name'], $u['email'], $u['location'], $u['class_pref'], $u['board_pref'], $u['budget_pref']]);
            $parent = ['parent_id' => (int)$pdo->lastInsertId(), 'legacy_user_id' => null];
        }
        $entry['parent_id'] = (int)$parent['parent_id'];
        // legacy_user_id marks that this user's chat rows were already remapped (keeps re-runs idempotent).
        if ($parent['legacy_user_id'] === null) {
            $chatCase[$userId] = $entry['parent_id'];
            $pdo->prepare('UPDATE mobile_parents SET legacy_user_id = ? WHERE parent_id = ?')->execute([$userId, $entry['parent_id']]);
        }

        $leads = $pdo->prepare("SELECT l.lead_id, EXISTS (SELECT 1 FROM lead_assignments a WHERE a.lead_id = l.lead_id AND a.bid_amount IS NULL AND a.demo_date IS NOT NULL) AS is_demo
            FROM leads l WHERE l.assign_user_id = ? AND l.mobile_parent_id IS NULL");
        $leads->execute([(string)$userId]);
        $entry['leads'] = [];
        foreach ($leads->fetchAll() as $lead) {
            $entry['leads'][] = (int)$lead['lead_id'];
            $pdo->prepare('UPDATE leads SET mobile_parent_id = ?, mobile_lead_type = ?, assign_user_id = ?, other_refrence = COALESCE(NULLIF(other_refrence, \'\'), \'mobile_app\') WHERE lead_id = ?')
                ->execute([$entry['parent_id'], $lead['is_demo'] ? 'demo' : 'requirement', crmAssignUser($pdo, (int)$lead['lead_id']), $lead['lead_id']]);
        }
        echo "users.user_id {$userId} ({$entry['user']['username']}) -> mobile_parents.parent_id {$entry['parent_id']}; leads: " . (implode(',', $entry['leads']) ?: 'none') . PHP_EOL;
    }
    unset($entry);

    if ($chatCase) {
        $case = ''; $ids = [];
        foreach ($chatCase as $old => $new) { $case .= ' WHEN ' . (int)$old . ' THEN ' . (int)$new; $ids[] = (int)$old; }
        $in = implode(',', $ids);
        $sent = $pdo->exec("UPDATE chat_messages SET sender_id = CASE sender_id{$case} END WHERE sender_type = 'parent' AND sender_id IN ({$in})");
        $received = $pdo->exec("UPDATE chat_messages SET receiver_id = CASE receiver_id{$case} END WHERE receiver_type = 'parent' AND receiver_id IN ({$in})");
        echo "chat_messages remapped: {$sent} sent, {$received} received" . PHP_EOL;
    }
    // Older app rows left reply_from empty, so CRM showed no tutor name; also add the missing tutor_lead_refrences rows.
    $filled = $pdo->exec("UPDATE lead_assignments a JOIN leads l ON l.lead_id = a.lead_id JOIN tutors t ON t.tutor_id = a.tutor_id
        SET a.reply_from = LEFT(CONCAT(t.name, '-', t.mobile), 250) WHERE l.mobile_parent_id IS NOT NULL AND a.reply_from = ''");
    $refs = $pdo->exec("INSERT INTO tutor_lead_refrences (tutor_id, lead_id, assignment_id)
        SELECT a.tutor_id, a.lead_id, a.assignment_id FROM lead_assignments a JOIN leads l ON l.lead_id = a.lead_id
        WHERE l.mobile_parent_id IS NOT NULL AND a.tutor_id > 0 AND NOT EXISTS (SELECT 1 FROM tutor_lead_refrences r WHERE r.assignment_id = a.assignment_id)");
    echo "CRM backfill: {$filled} tutor names, {$refs} tutor-lead references" . PHP_EOL;
    foreach ($skipped as $line) echo "SKIPPED {$line}" . PHP_EOL;

    if ($apply) { $pdo->commit(); echo 'APPLIED. CRM users rows were left untouched; remove parent_* rows from `users` manually once verified.' . PHP_EOL; }
    else { $pdo->rollBack(); echo 'DRY RUN only - re-run with --apply to write.' . PHP_EOL; }
} catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); fwrite(STDERR, 'Migration failed: ' . $e->getMessage() . PHP_EOL); exit(1); }
