<?php
    if(!isset($_SESSION)) { session_start(); }
    require_once __DIR__ . '/../includes/Auth.php';
    require_once __DIR__ . '/../includes/Database.php';

    header('Content-Type: application/json');

    try {
        $session = Auth::isLoggedIn();
        if (!$session) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Login required']);
            exit;
        }

        $userId = (int) $session['user_id'];
        $db = new Database();
        $r = $db->runQuery("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0", [$userId]);

        echo json_encode(['success' => true, 'result' => $r]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

?>
