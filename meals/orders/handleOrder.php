<?php
    header('Content-Type: application/json');
    require_once '../../includes/Order.php ';

    // Only allow POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(["success" => false, "message" => "Method not allowed. Only POST requests are accepted."]);
        exit;
    }

    // Get POST data
    $postData = json_decode(file_get_contents('php://input'), true);
    
    // Validate action parameter
    if (!isset($postData['action'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Missing required parameter: action"]);
        exit;
    }

    $action = $postData['action'];
    $order = new Order();
    $response = [];

    try {
        switch ($action) {
            case 'getOrdersByCustomerId':
                if (!isset($postData['customer_id'])) {
                    http_response_code(400);
                    $response = ["success" => false, "message" => "Missing required parameter: customer_id"];
                    break;
                }
                $result = $order->getOrdersByCustomerId($postData['customer_id']);
                $response = ["success" => true, "data" => $result];
                break;

            case 'getOrdersByChefId':
                if (!isset($postData['chef_id'])) {
                    http_response_code(400);
                    $response = ["success" => false, "message" => "Missing required parameter: chef_id"];
                    break;
                }
                $result = $order->getOrdersByChefId($postData['chef_id']);
                $response = ["success" => true, "data" => $result];
                break;

            case 'createOrder':
                $requiredFields = ['customer_id', 'cook_id', 'subtotal', 'total_amount'];
                $missingFields = [];
                
                foreach ($requiredFields as $field) {
                    if (!isset($postData[$field])) {
                        $missingFields[] = $field;
                    }
                }
                
                if (!empty($missingFields)) {
                    http_response_code(400);
                    $response = [
                        "success" => false, 
                        "message" => "Missing required parameters: " . implode(", ", $missingFields)
                    ];
                    break;
                }
                
                $orderData = [
                    'customer_id' => $postData['customer_id'],
                    'cook_id' => $postData['cook_id'],
                    'subtotal' => $postData['subtotal'],
                    'total_amount' => $postData['total_amount'],
                    'special_instructions' => $postData['special_instructions'] ?? null
                ];
                
                $result = $order->createOrder($orderData);
                $response = $result ?? ["success" => true, "message" => "Order created successfully"];
                break;

            case 'updateOrderStatus':
                if (!isset($postData['order_id']) || !isset($postData['status'])) {
                    http_response_code(400);
                    $response = ["success" => false, "message" => "Missing required parameters: order_id and/or status"];
                    break;
                }
                $result = $order->updateOrderStatus($postData['order_id'], $postData['status']);
                $response = $result ?? ["success" => true, "message" => "Order status updated successfully"];
                break;

            case 'getOrderById':
                if (!isset($postData['order_id'])) {
                    http_response_code(400);
                    $response = ["success" => false, "message" => "Missing required parameter: order_id"];
                    break;
                }
                $result = $order->getOrderById($postData['order_id']);
                $response = ["success" => true, "data" => $result];
                break;

            case 'deleteOrder':
                if (!isset($postData['order_id'])) {
                    http_response_code(400);
                    $response = ["success" => false, "message" => "Missing required parameter: order_id"];
                    break;
                }
                $result = $order->deleteOrder($postData['order_id']);
                $response = $result ?? ["success" => true, "message" => "Order deleted successfully"];
                break;

            default:
                http_response_code(400);
                $response = ["success" => false, "message" => "Invalid action: " . $action];
                break;
        }
    } catch (Exception $e) {
        http_response_code(500);
        $response = ["success" => false, "message" => "Server error: " . $e->getMessage()];
    }

    echo json_encode($response);
    exit;
?>