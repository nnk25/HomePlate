<?php
header('Content-Type: application/json');
require_once '../../includes/Auth.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$orderNumber = trim((string) ($input['orderNumber'] ?? $input['order_number'] ?? ''));
if ($orderNumber === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing order number']);
    exit;
}

require_once '../../includes/Order.php';
$orderObj = new Order();

try {
    $orderRes = $orderObj->getOrderByOrderId($orderNumber);
    if (!($orderRes['success'] ?? false) || empty($orderRes['data'])) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }
    $order = $orderRes['data'][0];

    // Ensure the current user owns this order
    if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] !== (int)($order['customer_id'] ?? 0)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    // Only allow for pickup orders
    if (($order['delivery_method'] ?? '') !== 'pickup') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Order is not a pickup order']);
        exit;
    }

    // Get numeric PK
    $idRes = $orderObj->getOrderIdByOrderNumber($orderNumber);
    if (!($idRes['success'] ?? false) || empty($idRes['data'])) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Could not resolve order id']);
        exit;
    }
    $orderId = (int)$idRes['data'][0]['id'];

    // Update order: set is_paid = 1
    $orderObj->updateOrder($orderId, ['is_paid' => 1]);
    // Update status to delivered
    $orderObj->updateOrderStatus($orderId, 'delivered');
    // Log status history
    $orderObj->logOrderStatus($orderId, 'delivered');

    echo json_encode(['success' => true, 'message' => 'Order marked as delivered']);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}

?>
