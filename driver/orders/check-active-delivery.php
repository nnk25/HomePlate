<?php
// This file checks if an order is still active (not delivered or cancelled)
header('Content-Type: application/json');

require_once '../../includes/Database.php';

// Get order_id from URL parameter
$orderNumber = $_GET['order_id'] ?? null;

// If no order ID provided
if (!$orderNumber) {
    echo json_encode(['success' => false, 'is_active' => false, 'message' => 'No order ID provided']);
    exit;
}

// Connect to database
$db = new Database();

// Query to check if order is still active
$sql = "SELECT order_status 
        FROM orders 
        WHERE order_number = :order_number 
        LIMIT 1";

$result = $db->runQuery($sql, ['order_number' => $orderNumber]);

// Check if query was successful and order exists
if (!$result['success'] || empty($result['data'])) {
    echo json_encode(['success' => false, 'is_active' => false, 'message' => 'Order not found']);
    exit;
}

$order = $result['data'][0];
$orderStatus = $order['order_status'];

// Check if order status is active (not delivered or cancelled)
$activeStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'picked_up'];
$isActive = in_array($orderStatus, $activeStatuses);

// Return result
echo json_encode([
    'success' => true,
    'is_active' => $isActive,
    'status' => $orderStatus
]);
?>
