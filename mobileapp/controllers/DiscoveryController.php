<?php
// controllers/DiscoveryController.php

class DiscoveryController {

    public static function getCategories($pdo, $request) {
        $stmt = $pdo->query("SELECT skill_category_id as id, skill_category_name as name FROM skill_categories ORDER BY skill_category_id ASC LIMIT 20");
        $cats = $stmt->fetchAll();

        $icons = ['📐', '🔬', '🔢', '🌍', '📜', '🗣️', '⚙️', '💻', '💼', '🎸'];
        $formatted = [];
        foreach ($cats as $idx => $c) {
            $formatted[] = [
                'id' => $c['id'],
                'name' => $c['name'],
                'icon' => isset($icons[$idx]) ? $icons[$idx] : '📚'
            ];
        }

        return [
            'success' => true,
            'categories' => $formatted
        ];
    }

    public static function getSkills($pdo, $request) {
        $catId = isset($request['category_id']) ? intval($request['category_id']) : 0;
        $search = trim((string)($request['query'] ?? ''));
        if (mb_strlen($search) > 80) return ['success'=>false, 'error'=>'Search query is too long'];
        if ($search !== '') {
            $stmt = $pdo->prepare("SELECT skill_id as id, skill_name as name, skill_category_id as category_id FROM skills WHERE skill_name LIKE ? AND (? = 0 OR skill_category_id = ?) ORDER BY skill_name LIMIT 50");
            $stmt->execute(['%' . $search . '%', $catId, $catId]);
        } elseif ($catId > 0) {
            $stmt = $pdo->prepare("SELECT skill_id as id, skill_name as name, skill_category_id as category_id FROM skills WHERE skill_category_id = ? LIMIT 50");
            $stmt->execute([$catId]);
        } else {
            $stmt = $pdo->query("SELECT skill_id as id, skill_name as name, skill_category_id as category_id FROM skills LIMIT 50");
        }
        $skills = $stmt->fetchAll();

        return [
            'success' => true,
            'skills' => $skills
        ];
    }

    public static function getLocations($pdo, $request) {
        $search = isset($request['query']) ? trim($request['query']) : '';
        if (strlen($search) > 80) return ['success'=>false, 'error'=>'Search query is too long'];
        if (!empty($search)) {
            $stmt = $pdo->prepare("SELECT area_id as id, area_name as name, pincode FROM area_pincode WHERE area_name LIKE ? OR pincode LIKE ? LIMIT 20");
            $stmt->execute(["%$search%", "%$search%"]);
        } else {
            $stmt = $pdo->query("SELECT area_id as id, area_name as name, pincode FROM area_pincode LIMIT 20");
        }
        $areas = $stmt->fetchAll();

        return [
            'success' => true,
            'locations' => $areas
        ];
    }
}
