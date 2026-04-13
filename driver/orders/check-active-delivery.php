<?php
session_start();
header('Content-Type: application/json');

require_once '../../includes/Auth.php';
require_once '../../includes/Order.php';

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

$orderObj = new Order();
$result = $orderObj->isActiveDeliveryForDriver((int) $session['user_id'], (string) $orderNumber);
echo json_encode($result);
