<?php
require_once '../../includes/Order.php';
require_once '../../includes/Users/Customer.php';
require_once '../../includes/Auth.php';

$auth = new Auth();
$orderObj = new Order();
$cartObj = new CustomerCart();

$userSession = $auth->isLoggedIn("customer");
if (!$userSession) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$customerId = $userSession['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if(!empty($input['complaintType'])) {
        $complaintType = $input['complaintType'] ?? null;
        $orderId = $input['orderId'] ?? null;
        $complaintAgainstId = $input['complaintAgainstId'] ?? null;
        $complaintText = $input['complaintText'] ?? null;
        if(!($complaintType && $orderId && $complaintText && $complaintAgainstId)) {
            echo json_encode(['success' => false, 'message' => 'All complaint fields are required']);
            exit();
        } 
    
        try {
            $orderObj->fileComplaint($orderId, $customerId, $complaintType,$complaintAgainstId, $complaintText);
            echo json_encode(['success' => true, 'message' => 'Complaint filed successfully']);
            exit();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    } else if($input['action'] == 'cancelOrder') {
        $orderId = $input['orderId'] ?? null;
        if(!$orderId) {
            echo json_encode(['success' => false, 'message' => 'Order ID is required to cancel order']);
            exit();
        } 

        try {
            $orderObj->updateOrderStatus($orderId, "cancelled");
            echo json_encode(['success' => true, 'message' => 'Order cancelled successfully']);
            exit();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            exit;
        }
    }
    
    $orderNumber = $input['order_number'] ?? null;

    if (!$orderNumber) {
        echo json_encode(['success' => false, 'message' => 'Order number is required']);
        exit();
    }

    try {
        $orderItems = $orderObj->getOrderItemsByOrderNumber($orderNumber);

        if (empty($orderItems["data"])) {
            echo json_encode(['success' => false, 'message' => 'No meals found for the given order number']);
            exit();
        }
        $orderItems = $orderItems["data"];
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