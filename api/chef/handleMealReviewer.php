<?php
header('Content-Type: application/json');
require_once '../../includes/Auth.php';
session_start();

require_once '../../includes/Database.php';
require_once '../../includes/Users/User.php';

if (!isset($_GET['reviewer_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing reviewer_id']);
    exit;
}

try {
    $db = new Database();
    $userObj = new User($db);
    $reviewer_id = intval($_GET['reviewer_id']);
    
    $user = $userObj->getById($reviewer_id);
    
    if ($user) {
        echo json_encode([
            'status' => 'success',
            'reviewer_name' => $user['data'][0]['username']
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Reviewer not found']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>