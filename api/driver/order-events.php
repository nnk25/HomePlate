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
$since = $_GET['since'] ?? '';
$order = new Order();

if ($since === '') {
    $eventResult = $order->getDriverOrderEvents($agentId, '');
    $data = $eventResult['data'] ?? [];
    echo json_encode(['success' => true, 'max_updated_at' => $data['max_updated_at'] ?? null, 'changes' => []]);
    exit;
}

try {
    $eventResult = $order->getDriverOrderEvents($agentId, $since);
    $data = $eventResult['data'] ?? [];
    echo json_encode([
        'success' => true,
        'changes' => $data['changes'] ?? [],
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
