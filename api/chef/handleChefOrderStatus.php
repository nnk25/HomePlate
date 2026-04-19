<?php

header('Content-Type: application/json');

require_once '../../includes/Auth.php';
require_once '../../includes/Database.php';
require_once '../../includes/Order.php';

if (!Auth::isLoggedIn('chef')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$cookId = (int) $_SESSION['user_id'];
$orderId = $_POST['orderId'] ?? null;
$action = $_POST['action'] ?? null;
$orderType = $_POST['orderType'] ?? null;
$deliverDate = $_POST['deliverDate'] ?? null;
$deliverTime = $_POST['deliverTime'] ?? null;

if (!$orderId || !$action) {
    echo json_encode(['success' => false, 'message' => 'Missing order or action']);
    exit;
}

$transitions = [
    'prepare' => ['from' => ['pending'], 'to' => 'preparing'],
    'finish'  => ['from' => ['preparing'], 'to' => 'ready'],
];

if (!isset($transitions[$action])) {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

try {
    $orders = new Order();
    $order = $orders->getOrderById($orderId);

    if (empty($order['data'][0])) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }

    $row = $order['data'][0];

    if ((int) ($row['cook_id'] ?? 0) !== $cookId) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $rule = $transitions[$action];
    $resolvedOrderType = $orderType ?: ($row['order_type'] ?? 'one_time');

    if ($resolvedOrderType === 'scheduled' && !empty($deliverDate) && !empty($deliverTime)) {
        $current = $row['order_status'] ?? '';

        if (!in_array($current, $rule['from'], true)) {
            echo json_encode(['success' => false, 'message' => 'This order cannot be updated from its current status']);
            exit;
        }

        $fromStatus = $rule['from'][0];
        $newStatus = $rule['to'];

        $orderResult = $orders->updateOrderStatus($orderId, $newStatus);
        $itemResult = $orders->updateScheduledOrderItemsStatusBySlot($orderId, $deliverDate, $deliverTime, $fromStatus, $newStatus);
        $updatedRows = (int) ($itemResult['rowCount'] ?? 0);

        if (is_array($orderResult) && !empty($orderResult['success']) && !empty($itemResult['success']) && $updatedRows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Scheduled order updated successfully',
                'status' => $newStatus
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update scheduled order status']);
        }
        exit;
    }

    $current = $row['order_status'] ?? '';

    if (!in_array($current, $rule['from'], true)) {
        echo json_encode(['success' => false, 'message' => 'This order cannot be updated from its current status']);
        exit;
    }

    $newStatus = $rule['to'];
    $result = $orders->updateOrderStatus($orderId, $newStatus);
    $itemSyncResult = $orders->updateOrderItemsStatusByOrderId($orderId, $newStatus);

    if (is_array($result) && !empty($result['success']) && is_array($itemSyncResult) && !empty($itemSyncResult['success'])) {
        echo json_encode(['success' => true, 'message' => 'Order updated successfully', 'status' => $newStatus]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update order status']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
