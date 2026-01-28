<?php
require_once '../../includes/Order.php';
require_once '../../includes/Users/Customer.php';
require_once '../../includes/Auth.php';

// Initialize necessary classes
$auth = new Auth();
$orderObj = new Order();
$cartObj = new CustomerCart();

// Check if the user is logged in
$userSession = $auth->isLoggedIn("customer");
if (!$userSession) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get the customer ID from the session
$customerId = $userSession['user_id'];

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the order number from the POST request
    $input = json_decode(file_get_contents('php://input'), true);
    $orderNumber = $input['order_number'] ?? null;

    if (!$orderNumber) {
        echo json_encode(['success' => false, 'message' => 'Order number is required']);
        exit();
    }

    try {
        // Get meals from the order
        $orderItems = $orderObj->getOrderItemsByOrderNumber($orderNumber);

        if (empty($orderItems["data"])) {
            echo json_encode(['success' => false, 'message' => 'No meals found for the given order number']);
            exit();
        }
        $orderItems = $orderItems["data"];
        // Add each meal to the cart
        $cartObj->clearCart($customerId); 
        foreach ($orderItems as $item) {
            $mealId = $item['meal_id'];
            $quantity = $item['quantity'];
            $cartObj->addToCart($customerId, $mealId, $quantity);
        }

        echo json_encode(['success' => true, 'cartId' => intval($customerId)]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>