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
$db = new Database();

$instrExpr = "COALESCE(orders.delivery_instructions, '')";

$activeSql = "SELECT 
    orders.id,
    orders.order_number,
    orders.order_status AS status,
    orders.subtotal,
    orders.delivery_fee,
    orders.total_amount,
    $instrExpr AS special_instructions,
    orders.created_at,
    orders.delivery_agent_id,
    cook_profiles.business_name,
    customer_profiles.first_name AS customer_first_name,
    customer_profiles.last_name AS customer_last_name,
    users.phone AS customer_phone,
    customer_addresses.address_line1,
    customer_addresses.address_line2,
    customer_addresses.city,
    customer_addresses.state,
    GROUP_CONCAT(CONCAT(order_items.quantity, 'x ', meals.name) SEPARATOR '<br>') AS items
FROM orders 
LEFT JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id
LEFT JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
LEFT JOIN users ON customer_profiles.user_id = users.id
LEFT JOIN customer_addresses ON orders.delivery_address_id = customer_addresses.id
LEFT JOIN order_items ON orders.id = order_items.order_id
LEFT JOIN meals ON order_items.meal_id = meals.id
WHERE orders.order_status IN ('pending', 'confirmed', 'preparing', 'ready', 'picked_up')
  AND (
    orders.delivery_agent_id = ?
    OR (
      orders.delivery_agent_id IS NULL
      AND EXISTS (SELECT 1 FROM delivery_profiles dp WHERE dp.user_id = ? AND dp.is_online = 1)
    )
  )
GROUP BY orders.id
ORDER BY orders.created_at DESC";

$completedSql = "SELECT 
    orders.id,
    orders.order_number,
    orders.order_status AS status,
    orders.subtotal,
    orders.delivery_fee,
    orders.total_amount,
    orders.created_at,
    orders.actual_delivery_time,
    cook_profiles.business_name,
    customer_profiles.first_name AS customer_first_name,
    customer_profiles.last_name AS customer_last_name,
    GROUP_CONCAT(CONCAT(order_items.quantity, 'x ', meals.name) SEPARATOR '<br>') AS items
FROM orders 
LEFT JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id
LEFT JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
LEFT JOIN order_items ON orders.id = order_items.order_id
LEFT JOIN meals ON order_items.meal_id = meals.id
WHERE orders.order_status IN ('delivered', 'cancelled')
  AND orders.delivery_agent_id = ?
GROUP BY orders.id
ORDER BY orders.created_at DESC";

try {
    $activeResult = $db->runQuery($activeSql, [$agentId, $agentId]);
    $completedResult = $db->runQuery($completedSql, [$agentId]);
    $onlineRes = $db->runQuery('SELECT is_online FROM delivery_profiles WHERE user_id = ? LIMIT 1', [$agentId]);
    $isOnline = !empty($onlineRes['data'][0]['is_online']);

    echo json_encode([
        'success' => true,
        'active' => $activeResult['success'] ? $activeResult['data'] : [],
        'completed' => $completedResult['success'] ? $completedResult['data'] : [],
        'meta' => ['is_online' => $isOnline],
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
