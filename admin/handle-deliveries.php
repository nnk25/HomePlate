
<?php
session_start();
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/Users/Admin.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn('admin')) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'errors' => ['Unauthorized']]);
  exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'errors' => ['Method Not Allowed']]);
  exit;
}

$action = $_POST['action'] ?? null;

switch ($action) {
    case 'create'
    default:
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Invalid action']]);
        exit;
}

?>