<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Order.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$raw = json_decode(file_get_contents('php://input'), true) ?: [];
$orderNumber = $raw['order_number'] ?? $raw['order_id'] ?? null;
$action = $raw['action'] ?? null;

if (!$orderNumber || !$action) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'order_number and action are required']);
    exit;
}

$order = new Order();
$result = $order->performDeliveryAgentAction((int) $session['user_id'], (string) $orderNumber, (string) $action);

$labels = [
    'accept' => 'Order accepted successfully',
    'pickup' => 'Order marked as picked up successfully',
    'complete' => 'Delivery completed successfully',
    'cancel' => 'Order released successfully',
];
if (!empty($result['success']) && isset($labels[$action])) {
    $result['message'] = $labels[$action];
}

http_response_code($result['success'] ? 200 : 400);
echo json_encode($result);
