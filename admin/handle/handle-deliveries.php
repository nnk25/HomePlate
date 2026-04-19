
<?php
session_start();
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Users/User.php';
require_once __DIR__ . '/../../includes/Users/Driver.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn('admin')) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'errors' => ['Unauthorized']]);
  exit;
}

$errors = [];

// Handle GET request for fetching driver data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $action = $_GET['action'] ?? null;
  $id = $_GET['id'] ?? null;
  
  if ($action === 'get' && $id) {
    try {
      $driver = new Driver();
      $result = $driver->getDriverById($id);
      
      if ($result['success'] && !empty($result['data'])) {
        echo json_encode(['ok' => true, 'data' => $result['data'][0]]);
      } else {
        http_response_code(404);
        echo json_encode(['ok' => false, 'errors' => ['Delivery agent not found']]);
      }
    } catch (Exception $e) {
      http_response_code(500);
      echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
    }
  } else {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Invalid request']]);
  }
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'errors' => ['Method Not Allowed']]);
  exit;
}

$action = $_POST['action'] ?? null;

switch ($action) {
    case 'create':
      $password = $_POST['password'] ?? '';
      $confirm = $_POST['Confirm_password'] ?? '';
      
      if ($password !== $confirm) {
        $errors[] = 'Password confirmation does not match.';
      }
      
      if (empty($password)) {
        $errors[] = 'Password is required.';
      }
      
      if ($errors) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => $errors]);
        exit;
      }

      try {
        $db = new Database();
        $user = new User();
        
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name']  ?? '');

        $user->createUser([
          'username' => $firstName . ' ' . $lastName,
          'email'    => $_POST['email'] ?? '',
          'phone'    => $_POST['phone'] ?? '',
          'role'     => 'driver'
        ]);

        $user_id = $db->lastInsertId();
        $user->setPassword($user_id, $password);
        
        $driver = new Driver();
        $driver->createDriver($user_id, [
          'first_name' => $firstName,
          'last_name'  => $lastName,
          'phone'      => $_POST['phone'] ?? ''
        ]);

        http_response_code(201);
        echo json_encode(['ok' => true, 'message' => 'Delivery agent created successfully']);
        exit;
        
      } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        exit;
      }
      
    case 'edit':
      $id = $_POST['id'] ?? null;
      $email = trim($_POST['email'] ?? '');
      
      if (!$id) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Delivery agent ID is required']]);
        exit;
      }

      if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Please enter a valid email address.']]);
        exit;
      }

      try {
        $user = new User();
        // Update user email
        $currentUser = $user->getById($id);
        $curEmail = null;
        if ($currentUser && isset($currentUser['data']) && !empty($currentUser['data'])) {
          $curEmail = $currentUser['data'][0]['email'] ?? null;
        }
        // Update email only if actually provided, fallback to current or empty string
        $newEmail = ($email !== '') ? $email : ($curEmail ?? '');
        $user->updateUser($id, ['email' => $newEmail]);

        $driver = new Driver();
        
        $driver->updateDriver($id, [
          'first_name' => $_POST['first_name'] ?? '',
          'last_name' => $_POST['last_name'] ?? '',
          'phone' => $_POST['phone'] ?? '',
          'total_deliveries' => $_POST['total_deliveries'] ?? 0,
          'rating_average' => $_POST['rating'] ?? 0.00,
          'account_balance' => $_POST['balance'] ?? 0.00
        ]);

        http_response_code(200);
        echo json_encode(['ok' => true, 'message' => 'Delivery agent updated successfully']);
        exit;
        
      } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        exit;
      }

    case 'delete':
      $id = $_POST['id'] ?? null;
      
      if (!$id) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Delivery agent ID is required']]);
        exit;
      }

      try {
        $driver = new Driver();
        
        // Get driver info to find user_id
        $driverInfo = $driver->getDriverById($id);
        
        if (!$driverInfo['success'] || empty($driverInfo['data'])) {
          http_response_code(404);
          echo json_encode(['ok' => false, 'errors' => ['Delivery agent not found']]);
          exit;
        }
        
        $userId = $driverInfo['data'][0]['user_id'];

        // Check for any orders to prevent foreign key constraint violations
        $db = new Database();
        $orderCheck = $db->runQuery("SELECT 
            COALESCE(SUM(CASE WHEN order_status NOT IN ('delivered', 'cancelled') THEN 1 ELSE 0 END), 0) as pending_count,
            COUNT(*) as total_count
            FROM orders WHERE delivery_agent_id = ?", [$userId]);
            
        if ($orderCheck && isset($orderCheck['data'][0])) {
            $pending = (int)$orderCheck['data'][0]['pending_count'];
            $total = (int)$orderCheck['data'][0]['total_count'];
            
            if ($pending > 0) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'errors' => ['Cannot delete delivery agent with pending orders. Please complete or cancel their orders first.']]);
                exit;
            } elseif ($total > 0) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'errors' => ['Cannot delete delivery agent with order history to preserve financial records. Please use the ban feature instead.']]);
                exit;
            }
        }
        
        // Delete user (CASCADE will delete delivery_profile)
        $user = new User();
        $user->deleteUser($userId);

        http_response_code(200);
        echo json_encode(['ok' => true, 'message' => 'Delivery agent deleted successfully']);
        exit;
        
      } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        exit;
      }
      
    case 'ban_delivery':
      $id = $_POST['id'] ?? null;
      $banStatus = isset($_POST['ban_status']) ? (bool)$_POST['ban_status'] : true;
      
      if (!$id) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Delivery agent ID is required']]);
        exit;
      }

      try {
        $driver = new Driver();
        
        // Get driver info to find user_id
        $driverInfo = $driver->getDriverById($id);
        
        if (!$driverInfo['success'] || empty($driverInfo['data'])) {
          http_response_code(404);
          echo json_encode(['ok' => false, 'errors' => ['Delivery agent not found']]);
          exit;
        }
        
        $userId = $driverInfo['data'][0]['user_id'];
        
        // Ban/unban user
        $db = new Database();
        $db->runQuery(
          "UPDATE users SET is_banned = ? WHERE id = ?",
          [$banStatus ? 1 : 0, $userId]
        );

        http_response_code(200);
        echo json_encode(['ok' => true, 'message' => $banStatus ? 'Delivery agent banned successfully' : 'Delivery agent unbanned successfully']);
        exit;
        
      } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        exit;
      }
      
    case 'change_password':
      $id = $_POST['id'] ?? null;
      $newPassword = $_POST['newpassword'] ?? '';
      $confirmPassword = $_POST['confirmpassword'] ?? '';
      
      if (!$id) {
        $errors[] = 'Delivery agent ID is required.';
      }
      if ($newPassword === '' || strlen($newPassword) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
      }
      if ($newPassword !== $confirmPassword) {
        $errors[] = 'Password confirmation does not match.';
      }
      
      if ($errors) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => $errors]);
        exit;
      }

      try {
        $driver = new Driver();
        
        // Get driver info to find user_id
        $driverInfo = $driver->getDriverById($id);
        
        if (!$driverInfo['success'] || empty($driverInfo['data'])) {
          http_response_code(404);
          echo json_encode(['ok' => false, 'errors' => ['Delivery agent not found']]);
          exit;
        }
        
        $userId = $driverInfo['data'][0]['user_id'];
        
        // Change password
        $user = new User();
        $user->setPassword($userId, $newPassword);

        http_response_code(200);
        echo json_encode(['ok' => true, 'message' => 'Password changed successfully']);
        exit;
        
      } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        exit;
      }
      
    default:
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Invalid action']]);
        exit;
}

?>