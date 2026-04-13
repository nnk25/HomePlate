<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Users/Driver.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$is_online = isset($data['is_online']) ? (int) (bool) $data['is_online'] : 0;
$user_id = (int) $session['user_id'];

try {
    $driver = new Driver();
    $result = $driver->setOnlineStatus($user_id, $is_online);
    if (!$result['success']) {
        throw new Exception($result['message'] ?? 'Failed to update status');
    }
    echo json_encode(['success' => true, 'is_online' => $is_online]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
