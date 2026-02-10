
<?php
session_start();
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . ' /../../config.php';
require_once __DIR__ . '/../../includes/Users/Admin.php';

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

// 1) Action-first routing for admin operations
$action = $_POST['action'] ?? null;

if ($action) {
  try {
    $admin = new Admin();
    switch ($action) {
      case 'create_admin':{
          $email = trim($_POST['email'] ?? '');
          $phone = trim($_POST['phone'] ?? '');
          $password = trim($_POST['password'] ?? '');
          $confirm = trim($_POST['confirm'] ?? '');

          if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
          }
          if ($password === '' || strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
          }
          if ($password !== $confirm) {
            $errors[] = 'Password confirmation does not match.';
          }

          if ($errors) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'errors' => $errors]);
            exit;
          }

          try {
            $admin = new Admin();
            $admin->createAdminProfile($email, $password, $phone);
            echo json_encode(['ok' => true]);
          } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
          }
          break;
        }
      case 'edit_admin': {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        if ($id <= 0) { $errors[] = 'Invalid user id.'; }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $errors[] = 'Please enter a valid email address.';
        }
        if ($errors) {
          http_response_code(400);
          echo json_encode(['ok' => false, 'errors' => $errors]);
          exit;
        }
        $update = [];
        if ($email !== '') $update['email'] = $email;
        if ($phone !== '') $update['phone'] = $phone;
        if (!$update) { echo json_encode(['ok' => true]); exit; }
        $admin->editAdminProfile($id, $update);
        echo json_encode(['ok' => true]);
        break;
      }
      case 'delete_admin': {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id <= 0) { 
          http_response_code(400);
          echo json_encode(['ok' => false, 'errors' => ['Invalid user id.']]);
          exit;
        }
        $admin->deleteAdminProfile($id);
        echo json_encode(['ok' => true]);
        break;
      }
      case 'change_password': {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $new = trim($_POST['newpassword'] ?? '');
        $confirm = trim($_POST['confirmpassword'] ?? '');
        if ($id <= 0) { $errors[] = 'Invalid user id.'; }
        if ($new === '' || strlen($new) < 6) { $errors[] = 'Password must be at least 6 characters.'; }
        if ($new !== $confirm) { $errors[] = 'Password confirmation does not match.'; }
        if ($errors) {
          http_response_code(400);
          echo json_encode(['ok' => false, 'errors' => $errors]);
          exit;
        }
        $admin->changeAdminPassword($id, $new);
        echo json_encode(['ok' => true]);
        break;
      }
      default:
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Unknown action']]);
    }
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}



?>
