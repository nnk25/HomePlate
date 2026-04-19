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

        $input = null;
        $raw = file_get_contents('php://input');
        if ($raw) $input = json_decode($raw, true);
        $id = $input['id'] ?? $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Missing id']);
            exit;
        }

        $notif = new Notification();
        $r = $notif->markAsRead((int)$id);

        echo json_encode(['success' => true, 'result' => $r]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

?>
