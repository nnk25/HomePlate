<?php
session_start();
require_once '../../includes/Auth.php';
require_once '../../includes/Order.php';

header('Content-Type: application/json');

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $data = $_POST;
} else {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
}

if (empty($data['order_id']) || empty($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Missing order_id or action']);
    exit;
}

$order = new Order();
$result = $order->performDeliveryAgentAction((int) $session['user_id'], $data['order_id'], $data['action']);

$messages = [
    'accept' => 'Order accepted successfully',
    'pickup' => 'Order marked as picked up successfully',
    'complete' => 'Delivery completed successfully',
    'cancel' => 'Order released successfully',
];
if ($result['success'] && isset($messages[$data['action']])) {
    $result['message'] = $messages[$data['action']];
}

echo json_encode($result);
