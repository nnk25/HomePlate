<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Database.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$agentId = (int) $session['user_id'];
$since = $_GET['since'] ?? '';

$db = new Database();

if ($since === '') {
    $res = $db->runQuery(
        "SELECT MAX(o.updated_at) AS max_updated FROM orders o
         WHERE o.order_status IN ('pending','confirmed','preparing','ready','picked_up')
           AND (
             o.delivery_agent_id = ?
             OR (
               o.delivery_agent_id IS NULL
               AND EXISTS (SELECT 1 FROM delivery_profiles dp WHERE dp.user_id = ? AND dp.is_online = 1)
             )
           )",
        [$agentId, $agentId]
    );
    $max = ($res['success'] && !empty($res['data'])) ? ($res['data'][0]['max_updated'] ?? null) : null;
    echo json_encode(['success' => true, 'max_updated_at' => $max, 'changes' => []]);
    exit;
}

$sql = "SELECT o.order_number, o.order_status, o.updated_at, o.delivery_agent_id
        FROM orders o
        WHERE o.updated_at > ?
          AND o.order_status IN ('pending','confirmed','preparing','ready','picked_up','delivered','cancelled')
          AND (
            o.delivery_agent_id = ?
            OR (
              o.delivery_agent_id IS NULL
              AND EXISTS (SELECT 1 FROM delivery_profiles dp WHERE dp.user_id = ? AND dp.is_online = 1)
            )
          )
        ORDER BY o.updated_at DESC
        LIMIT 50";

try {
    $res = $db->runQuery($sql, [$since, $agentId, $agentId]);
    echo json_encode([
        'success' => true,
        'changes' => $res['success'] ? $res['data'] : [],
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
