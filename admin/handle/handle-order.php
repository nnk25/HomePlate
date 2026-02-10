<?php
session_start();
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Order.php';

$auth = new Auth();
if (!$auth->isLoggedIn('admin')) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'errors' => ['Unauthorized']]);
  exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $orderId = $_POST['order_id'] ?? '';
    $order = new Order();
    
    if ($action === 'get_details') {
        $result = $order->getOrderDetailsById($orderId);
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }
    
    if ($action === 'cancel') {
        $order->cancelOrder($orderId);
        echo json_encode(['ok' => true, 'message' => 'Order cancelled successfully']);
    }
}
?>