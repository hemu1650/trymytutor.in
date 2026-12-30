<?php
// controllers/ChatController.php - Parent <-> tutor chat. A pair may chat once a demo booking exists
// that has not been cancelled or declined.

class ChatController {

    private static function connected($pdo, $parentId, $tutorId) {
        $stmt = $pdo->prepare("SELECT 1 FROM lead_assignments a JOIN leads l ON l.lead_id = a.lead_id
            WHERE l.mobile_parent_id = ? AND a.tutor_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['requested', 'accepted', 'completed']) . ") LIMIT 1");
        $stmt->execute([$parentId, $tutorId]);
        return (bool)$stmt->fetchColumn();
    }

    private static function pairSql() {
        return "((sender_type = 'parent' AND sender_id = ? AND receiver_type = 'tutor' AND receiver_id = ?)
              OR (sender_type = 'tutor' AND sender_id = ? AND receiver_type = 'parent' AND receiver_id = ?))";
    }

    public static function getConversations($pdo, $request) {
        $userType = $request['user_type'];
        $userId = (int)$request['user_id'];
        if ($userType === 'parent') {
            $stmt = $pdo->prepare("SELECT DISTINCT a.tutor_id AS peer_id, t.name AS peer_name FROM lead_assignments a JOIN leads l ON l.lead_id = a.lead_id JOIN tutors t ON t.tutor_id = a.tutor_id
                WHERE l.mobile_parent_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['requested', 'accepted', 'completed']) . ")");
        } else {
            $stmt = $pdo->prepare("SELECT DISTINCT p.parent_id AS peer_id, p.name AS peer_name FROM lead_assignments a JOIN leads l ON l.lead_id = a.lead_id JOIN mobile_parents p ON p.parent_id = l.mobile_parent_id
                WHERE a.tutor_id = ? AND a.bid_amount IS NULL AND a.status IN (" . crmCodesFor(['requested', 'accepted', 'completed']) . ")");
        }
        $stmt->execute([$userId]);
        $last = $pdo->prepare('SELECT message, created_at FROM chat_messages WHERE ' . self::pairSql() . ' ORDER BY id DESC LIMIT 1');
        $unread = $pdo->prepare('SELECT COUNT(*) FROM chat_messages WHERE sender_type = ? AND sender_id = ? AND receiver_type = ? AND receiver_id = ? AND read_at IS NULL');
        $formatted = [];
        foreach ($stmt->fetchAll() as $c) {
            $parentId = $userType === 'parent' ? $userId : (int)$c['peer_id'];
            $tutorId = $userType === 'tutor' ? $userId : (int)$c['peer_id'];
            $last->execute([$parentId, $tutorId, $tutorId, $parentId]);
            $m = $last->fetch();
            $peerType = $userType === 'parent' ? 'tutor' : 'parent';
            $unread->execute([$peerType, (int)$c['peer_id'], $userType, $userId]);
            $formatted[] = [
                'peer_id' => (int)$c['peer_id'],
                'peer_name' => $c['peer_name'] ?: 'User',
                'peer_type' => $peerType,
                'last_message' => $m ? $m['message'] : null,
                'last_time' => $m ? date('c', strtotime($m['created_at'])) : null,
                'unread_count' => (int)$unread->fetchColumn()
            ];
        }
        usort($formatted, function ($a, $b) { return strcmp((string)$b['last_time'], (string)$a['last_time']); });
        return ['success' => true, 'conversations' => $formatted];
    }

    public static function getHistory($pdo, $request) {
        $parentId = (int)($request['parent_id'] ?? 0);
        $tutorId = (int)($request['tutor_id'] ?? 0);
        $afterId = max(0, (int)($request['after_id'] ?? 0));
        if ($parentId <= 0 || $tutorId <= 0) return apiResponse(false, 'Peer ID is required (tutor_id for parents, parent_id for tutors)', [], 422);
        if (!self::connected($pdo, $parentId, $tutorId)) return apiResponse(false, 'Conversation not found', [], 404);

        $stmt = $pdo->prepare('SELECT * FROM (SELECT * FROM chat_messages WHERE ' . self::pairSql() . ' AND id > ? ORDER BY id DESC LIMIT 200) recent ORDER BY id ASC');
        $stmt->execute([$parentId, $tutorId, $tutorId, $parentId, $afterId]);
        $messages = [];
        foreach ($stmt->fetchAll() as $m) {
            $messages[] = ['id' => (int)$m['id'], 'sender' => $m['sender_type'], 'message' => $m['message'], 'attachment' => null, 'timestamp' => date('c', strtotime($m['created_at']))];
        }
        $me = $request['user_type'];
        $pdo->prepare("UPDATE chat_messages SET read_at = NOW() WHERE sender_type = ? AND sender_id = ? AND receiver_type = ? AND receiver_id = ? AND read_at IS NULL")
            ->execute($me === 'parent' ? ['tutor', $tutorId, 'parent', $parentId] : ['parent', $parentId, 'tutor', $tutorId]);
        return ['success' => true, 'messages' => $messages];
    }

    public static function sendMessage($pdo, $request) {
        $senderType = $request['sender_type'];
        $senderId = (int)$request['sender_id'];
        $receiverId = (int)($request['receiver_id'] ?? 0);
        $receiverType = $senderType === 'parent' ? 'tutor' : 'parent';
        $message = trim((string)($request['message'] ?? ''));
        if ($receiverId <= 0 || $message === '' || mb_strlen($message) > 2000) return apiResponse(false, 'receiver_id and a message (max 2000 chars) are required', [], 422);
        $parentId = $senderType === 'parent' ? $senderId : $receiverId;
        $tutorId = $senderType === 'tutor' ? $senderId : $receiverId;
        if (!self::connected($pdo, $parentId, $tutorId)) return apiResponse(false, 'Messaging is available only after a demo booking', [], 403);
        if (!enforceApiRateLimit($pdo, 'chat-send', $senderType . ':' . $senderId, 30, 60)) return apiResponse(false, 'You are sending messages too fast', [], 429);

        $stmt = $pdo->prepare('INSERT INTO chat_messages (sender_type, sender_id, receiver_type, receiver_id, message, attachment) VALUES (?, ?, ?, ?, ?, NULL)');
        $stmt->execute([$senderType, $senderId, $receiverType, $receiverId, $message]);
        return ['success' => true, 'message' => 'Message sent', 'message_id' => (int)$pdo->lastInsertId()];
    }
}
