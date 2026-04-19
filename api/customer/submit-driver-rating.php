<?php
require_once '../../includes/Auth.php';
require_once '../../includes/Order.php';
session_start();
header('Content-Type: application/json');

$session = Auth::isLoggedIn('customer');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: [];

if ($data == null) {
    $error_message = array('success' => false, 'message' => 'No data received');
    echo json_encode($error_message);
    exit;
}

if (!isset($data['order_id'])) {
    echo json_encode(['success' => false, 'message' => 'Order ID is missing']);
    exit;
}
if (!isset($data['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Customer ID is missing']);
    exit;
}
if (!isset($data['delivery_agent_id'])) {
    echo json_encode(['success' => false, 'message' => 'Delivery agent ID is missing']);
    exit;
}
if (!isset($data['rating'])) {
    echo json_encode(['success' => false, 'message' => 'Rating is missing']);
    exit;
}

$order_id = $data['order_id'];
$customer_id = $data['customer_id'];
$delivery_agent_id = $data['delivery_agent_id'];

$rating = (int) $data['rating'];

$review = '';
if (isset($data['review'])) {
    $review = trim($data['review']);
}

try {
    if ((int) $session['user_id'] !== (int) $customer_id) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Forbidden: customer mismatch']);
        exit;
    }

    $orderObj = new Order();
    $result = $orderObj->submitCustomerRating((int) $delivery_agent_id, (string) $order_id, (int) $customer_id, (int) $rating, (string) $review);
    if (!$result['success']) {
        http_response_code(400);
    }
    echo json_encode($result);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
