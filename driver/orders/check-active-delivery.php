<?php
session_start();
header('Content-Type: application/json');

require_once '../../includes/Auth.php';
require_once '../../includes/Database.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    echo json_encode(['success' => false, 'is_active' => false, 'message' => 'Not authenticated']);
    exit;
}

$orderNumber = $_GET['order_id'] ?? null;
if (!$orderNumber) {
    echo json_encode(['success' => false, 'is_active' => false, 'message' => 'No order ID provided']);
    exit;
}

$userId = (int) $session['user_id'];
$db = new Database();
$result = $db->runQuery(
    "SELECT order_status, delivery_agent_id FROM orders WHERE order_number = ? LIMIT 1",
    [$orderNumber]
);

if (!$result['success'] || empty($result['data'])) {
    echo json_encode(['success' => false, 'is_active' => false, 'message' => 'Order not found']);
    exit;
}

$order = $result['data'][0];
$assigned = isset($order['delivery_agent_id']) && $order['delivery_agent_id'] !== '' && $order['delivery_agent_id'] !== null
    ? (int) $order['delivery_agent_id']
    : null;

if ($assigned !== $userId) {
    echo json_encode(['success' => false, 'is_active' => false, 'message' => 'Forbidden']);
    exit;
}

$orderStatus = $order['order_status'];
$activeStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'picked_up'];
$isActive = in_array($orderStatus, $activeStatuses, true);

echo json_encode([
    'success' => true,
    'is_active' => $isActive,
    'status' => $orderStatus,
]);
