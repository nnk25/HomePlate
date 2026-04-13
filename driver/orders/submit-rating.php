<?php
require_once '../../includes/Auth.php';
require_once '../../includes/Order.php';
session_start();
header('Content-Type: application/json');

// ===================================
// STEP 2: Get data from JavaScript
// ===================================
// When JavaScript sends data, we read it here
$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: [];

// ===================================
// STEP 3: Check if we received data
// ===================================
// If no data received
if ($data == null) {
    $error_message = array('success' => false, 'message' => 'No data received');
    echo json_encode($error_message);
    exit;
}

// Check if order_id is in the data
if (!isset($data['order_id'])) {
    $error_message = array('success' => false, 'message' => 'Order ID is missing');
    echo json_encode($error_message);
    exit;
}

// Check if customer_id is in the data
if (!isset($data['customer_id'])) {
    $error_message = array('success' => false, 'message' => 'Customer ID is missing');
    echo json_encode($error_message);
    exit;
}

// Check if rating is in the data
if (!isset($data['rating'])) {
    $error_message = array('success' => false, 'message' => 'Rating is missing');
    echo json_encode($error_message);
    exit;
}

// ===================================
// STEP 4: Get values from data array
// ===================================
$order_id = $data['order_id'];
$customer_id = $data['customer_id'];

// Convert rating to integer number
$rating = (int) $data['rating'];

// Get review text if it exists
$review = '';
if (isset($data['review'])) {
    // Remove extra spaces from beginning and end
    $review = trim($data['review']);
}

try {
    $orderObj = new Order();
    $result = $orderObj->submitDriverRating((int) $session['user_id'], (string) $order_id, (int) $customer_id, (int) $rating, (string) $review);
    if (!$result['success']) {
        http_response_code(400);
    }
    echo json_encode($result);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
