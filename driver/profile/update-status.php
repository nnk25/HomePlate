<?php
session_start();
require_once '../../includes/Auth.php';
require_once '../../includes/Database.php';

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
    $database = new Database();
    $conn = $database->getConnection();

    // Update is_online status: 1 = online, 0 = offline
    $sql = "UPDATE delivery_profiles SET is_online = :is_online WHERE user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':is_online', $is_online, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'is_online' => $is_online]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
