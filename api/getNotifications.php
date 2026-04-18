<?php
    if(!isset($_SESSION)) { session_start(); }
    require_once __DIR__ . '/../includes/Auth.php';
    require_once __DIR__ . '/../includes/Notification.php';

    header('Content-Type: application/json');

    try {
        $session = Auth::isLoggedIn();
        if (!$session) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Login required']);
            exit;
        }

        $userId = (int) $session['user_id'];
        $notif = new Notification();
        $recent = $notif->getRecentForUser($userId, 50);
        $unseen = $notif->getUnseenCountForUser($userId);

        echo json_encode([
            'success' => true,
            'data' => $recent['success'] ? $recent['data'] : [],
            'unseen_count' => $unseen
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

?>
