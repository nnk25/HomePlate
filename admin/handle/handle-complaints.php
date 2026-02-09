<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/complaints.php';

$auth = new Auth();
if (!$auth->isLoggedIn('admin')) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'errors' => ['Unauthorized']]);
  exit;
}

$errors = [];

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? null;
    $id = $_GET['id'] ?? null;
    
    if ($action === 'get' && $id) {
        try {
            $complaint = new Complaint();
            $result = $complaint->getById($id);
            if ($result && !empty($result['data'])) {
                echo json_encode(['ok' => true, 'data' => $result['data'][0]]);
            } else {
                http_response_code(404);
                echo json_encode(['ok' => false, 'errors' => ['Complaint not found']]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        }
        exit;
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;

    if ($action === 'resolve') {
        $id = $_POST['id'] ?? null;
        $notes = trim($_POST['notes'] ?? '');
        $adminId = $_SESSION['user_id'] ?? 0;

        if (!$id) $errors[] = 'Complaint ID is required';
        if (!$notes) $errors[] = 'Resolution notes are required';
        
        if ($errors) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'errors' => $errors]);
            exit;
        }

        try {
            $complaint = new Complaint();
            $complaint->resolve($id, $notes, $adminId);
            echo json_encode(['ok' => true, 'message' => 'Complaint resolved successfully']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        }
        exit;
    }

    if ($action === 'delete') {
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'errors' => ['Complaint ID is required']]);
            exit;
        }

        try {
            $complaint = new Complaint();
            $complaint->delete($id);
            echo json_encode(['ok' => true, 'message' => 'Complaint deleted successfully']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        }
        exit;
    }
}

http_response_code(400);
echo json_encode(['ok' => false, 'errors' => ['Invalid action']]);
