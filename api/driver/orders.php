<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Order.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$agentId = (int) $session['user_id'];
$order = new Order();

try {
    $result = $order->getDriverDashboardOrders($agentId);
    if (!$result['success']) {
        throw new Exception($result['message'] ?? 'Unable to fetch orders');
    }
    $payload = $result['data'];

    echo json_encode([
        'success' => true,
        'active' => $payload['active'] ?? [],
        'completed' => $payload['completed'] ?? [],
        'meta' => ['is_online' => !empty($payload['is_online'])],
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
