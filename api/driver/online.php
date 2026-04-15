<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Database.php';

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
    $database = new Database();
    $conn = $database->getConnection();
    $sql = "UPDATE delivery_profiles SET is_online = :is_online WHERE user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':is_online', $is_online, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    echo json_encode(['success' => true, 'is_online' => $is_online]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
