<?php
session_start();
require_once '../../includes/Auth.php';
require_once '../../includes/Users/Driver.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$is_online = isset($data['is_online']) ? (int)$data['is_online'] : 0;

$user_id = (int) $session['user_id'];

try {
    $driver = new Driver();
    $result = $driver->setOnlineStatus($user_id, $is_online);
    echo json_encode($result);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
