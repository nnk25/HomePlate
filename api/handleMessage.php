<?php
    require_once '../includes/Message.php';
    require_once '../includes/Auth.php';
    $messageObj = new Message();
    $auth = new Auth();

    $userData = $auth->isLoggedIn();
    if(empty($userData)) {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if(!isset($data['action'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Action not specified']);
            exit;
        }
        switch($data['action']) {
            case 'sendMessage':
                if(isset($userData["user_id"], $data['receiverId'], $data['orderId'], $data['content'])) {
                    $result = $messageObj->sendMessage($userData['user_id'], $data['receiverId'], $data['orderId'], $data['content']);
                    echo json_encode($result);
                } else {
                    http_response_code(400);
                    echo json_encode(['error' => 'Missing parameters for sendMessage']);
                }
                break;

            case 'getAllMessages':
                if(isset($userData["user_id"]) && isset($data['orderNumber']) && isset($data['userId'])) {
                    $result = $messageObj->getAllMessageByUser($userData['user_id'], $data['userId'], $data['orderNumber']);
                    echo json_encode($result);
                } else {
                    http_response_code(400);
                    echo json_encode(['error' => 'Missing parameters for getAllMessages']);
                }
                break;

            case 'getOrderRoles':
                if(isset($data['orderNumber'])) {
                    require_once '../includes/Order.php';
                    $orderObj = new Order();
                    echo json_encode($orderObj->getOrderByOrderId($data['orderNumber']));
                } else {
                    http_response_code(400);
                    echo json_encode(['error' => 'Missing parameters for getOrderRoles']);
                }
                break;
                

            case 'markAsRead':
                if(isset($data['messageId'])) {
                    $result = $messageObj->markMessagesAsRead($data['messageId']);
                    echo json_encode($result);
                } else {
                    http_response_code(400);
                    echo json_encode(['error' => 'Missing parameters for markAsRead']);
                }
                break;

            default:
                http_response_code(400);
                echo json_encode(['error' => 'Invalid action']);
        }
    }