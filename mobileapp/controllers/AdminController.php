<?php
class AdminController {
    public static function getOpsOverview($pdo, $request) {
        $pending = (int)$pdo->query("SELECT COUNT(*) FROM tutors WHERE interviewed_flg = 'No'")->fetchColumn();
        $stuck = $pdo->prepare("SELECT l.lead_id, l.subject, l.lead_class, l.address, l.created_date FROM leads l WHERE l.lead_status = 1 AND l.created_date < ? AND NOT EXISTS (SELECT 1 FROM lead_assignments a WHERE a.lead_id = l.lead_id) ORDER BY l.created_date LIMIT 20");
        $stuck->execute([time() - 86400]);
        $items = [];
        foreach ($stuck->fetchAll() as $lead) $items[] = ['id'=>(int)$lead['lead_id'], 'type'=>'stuck_requirement', 'title'=>trim(($lead['subject'] ?: 'Requirement') . ' · ' . ($lead['lead_class'] ?: '')), 'meta'=>$lead['address'] ?: 'Address unavailable', 'age'=>max(0, round((time()-(int)$lead['created_date'])/3600)).' hrs', 'action_label'=>'Assign in-house'];
        $tutors = $pdo->query("SELECT tutor_id, name, reg_date FROM tutors WHERE interviewed_flg = 'No' ORDER BY reg_date LIMIT 20")->fetchAll();
        foreach ($tutors as $tutor) $items[] = ['id'=>(int)$tutor['tutor_id'], 'type'=>'interview_overdue', 'title'=>$tutor['name'], 'meta'=>'Interview pending', 'age'=>max(0, round((time()-(int)$tutor['reg_date'])/3600)).' hrs', 'action_label'=>'Pass / Fail'];
        return ['success'=>true, 'stats'=>['interviews_due'=>$pending, 'stuck_requirements'=>count($items)-count($tutors), 'reported_leads'=>0, 'hire_conversion_rate'=>null], 'action_items'=>$items, 'approvals_queue_count'=>$pending];
    }

    public static function resolveOpsAction($pdo, $request) {
        $id = (int)($request['item_id'] ?? 0); $type = (string)($request['type'] ?? ''); $resolution = (string)($request['resolution'] ?? '');
        if ($id <= 0) return ['success'=>false, 'error'=>'Valid item ID required'];
        if ($type === 'interview_overdue' && in_array($resolution, ['pass','fail'], true)) {
            $pass = $resolution === 'pass';
            $stmt = $pdo->prepare('UPDATE tutors SET interviewed_flg = ?, interview_reason = ?, id_verified = ? WHERE tutor_id = ? AND interviewed_flg = \'No\'');
            $stmt->execute([$pass?'Yes':'Failed', $pass?'Passed':'Failed', $pass?1:0, $id]);
        } elseif ($type === 'stuck_requirement' && $resolution === 'assign') {
            $stmt = $pdo->prepare("UPDATE leads SET lead_status = 2 WHERE lead_id = ? AND lead_status = 1 AND NOT EXISTS (SELECT 1 FROM lead_assignments WHERE lead_assignments.lead_id = leads.lead_id)");
            $stmt->execute([$id]);
        } else return ['success'=>false, 'error'=>'Unsupported admin action'];
        if (!$stmt->rowCount()) return ['success'=>false, 'error'=>'Item not found or already resolved'];
        return ['success'=>true, 'message'=>'Action resolved'];
    }

    public static function getPendingApprovals($pdo, $request) {
        $rows = $pdo->query("SELECT tutor_id, name, available_slots, physical_address, reg_date FROM tutors WHERE interviewed_flg = 'No' ORDER BY reg_date ASC LIMIT 100")->fetchAll();
        $formatted = [];
        foreach ($rows as $t) $formatted[] = ['tutor_id'=>(int)$t['tutor_id'], 'name'=>$t['name'], 'details'=>$t['physical_address'] ?: 'Delhi', 'mcq_score'=>null, 'waiting_hours'=>max(0, round((time()-(int)$t['reg_date'])/3600)).' hrs'];
        return ['success'=>true, 'pending_approvals'=>$formatted];
    }

    public static function approveTutor($pdo, $request) {
        $id = (int)($request['tutor_id'] ?? 0);
        if ($id <= 0) return ['success'=>false, 'error'=>'Tutor ID is required'];
        $stmt = $pdo->prepare("UPDATE tutors SET interviewed_flg='Yes', interview_reason='Passed', id_verified=1 WHERE tutor_id=? AND interviewed_flg='No'");
        $stmt->execute([$id]);
        if (!$stmt->rowCount()) return ['success'=>false, 'error'=>'Tutor not found or already approved'];
        return ['success'=>true, 'message'=>'Tutor approved'];
    }
}
