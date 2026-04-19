<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Users/Customer.php';
require_once __DIR__ . '/../../includes/Users/User.php';

$auth = new Auth();
if (!$auth->isLoggedIn('admin')) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'errors' => ['Unauthorized']]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'errors' => ['Method Not Allowed']]);
  exit;
}

$action = $_POST['action'] ?? null;
$errors = [];

if ($action === 'create_customer') {
  // Create a new user, then create a customer profile referencing that user
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $confirm = trim($_POST['confirm'] ?? '');
  $first = trim($_POST['first_name'] ?? '');
  $last = trim($_POST['last_name'] ?? '');
  $img = trim($_POST['profile_image'] ?? '');

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
  if ($password === '' || strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
  if ($password !== $confirm) $errors[] = 'Password confirmation does not match.';
  if ($first === '') $errors[] = 'First name is required.';
  if ($last === '') $errors[] = 'Last name is required.';

  if ($errors) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
  }

  try {
    $user = new User();
    $user->createUser([
      'email' => $email,
      'username' => explode('@', $email)[0],
      'phone' => $phone ?: null,
      'role' => 'customer'
    ]);
    // Retrieve the newly created user's ID by email
    $dbTmp = new Database();
    $lookup = $dbTmp->runQuery("SELECT id FROM users WHERE email = ? ORDER BY id DESC LIMIT 1", [$email]);
    if (!$lookup || empty($lookup['data'])) { throw new Exception('Failed to retrieve new user id'); }
    $userId = (int)$lookup['data'][0]['id'];
    $user->setPassword($userId, $password);

    $customer = new Customer();
    $customer->createCustomer([
      'user_id' => $userId,
      'first_name' => $first,
      'last_name' => $last,
      'profile_image' => $img ?: null,
    ]);
    // If this was submitted via form, redirect back to customers tab
    if (!empty($_POST['_redirect'])) {
      http_response_code(303);
      header('Location: ' . $_POST['_redirect']);
      exit;
    }
    echo json_encode(['ok' => true, 'user_id' => $userId]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

// Delete customer (top-level)
if ($action === 'delete_customer') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Invalid user id.']]);
    exit;
  }
  try {
    $db = new Database();
    // Determine if the incoming id is a customer_profiles.id or users.id
    $userId = $id;
    $lookup = $db->runQuery("SELECT user_id FROM customer_profiles WHERE id = ? LIMIT 1", [$id]);
    if ($lookup && isset($lookup['data']) && !empty($lookup['data'])) {
      $userId = (int)$lookup['data'][0]['user_id'];
    }
    
    // Check for any orders to prevent foreign key constraint violations
    $orderCheck = $db->runQuery("SELECT 
        COALESCE(SUM(CASE WHEN order_status NOT IN ('delivered', 'cancelled') THEN 1 ELSE 0 END), 0) as pending_count,
        COUNT(*) as total_count
        FROM orders WHERE customer_id = ?", [$userId]);
        
    if ($orderCheck && isset($orderCheck['data'][0])) {
        $pending = (int)$orderCheck['data'][0]['pending_count'];
        $total = (int)$orderCheck['data'][0]['total_count'];
        
        if ($pending > 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'errors' => ['Cannot delete customer with pending orders. Please complete or cancel their orders first.']]);
            exit;
        } elseif ($total > 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'errors' => ['Cannot delete customer with order history to preserve financial records. Please use the ban feature instead.']]);
            exit;
        }
    }
    
    // Remove profile first, then remove the user
    $db->runQuery("DELETE FROM customer_profiles WHERE user_id = ?", [$userId]);
    $user = new User();
    $user->deleteUser($userId);
    echo json_encode(['ok' => true]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

// Ban/Unban customer
if ($action === 'ban_customer') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  $banStatus = isset($_POST['ban_status']) ? (bool)$_POST['ban_status'] : true;
  
  // Resolve to users.id if a customer_profiles.id was provided
  if ($id > 0) {
    try {
      $dbTmp = new Database();
      $lk = $dbTmp->runQuery("SELECT user_id FROM customer_profiles WHERE id = ? LIMIT 1", [$id]);
      if ($lk && !empty($lk['data'])) { $id = (int)$lk['data'][0]['user_id']; }
    } catch (Throwable $_) { /* ignore resolution errors */ }
  }
  
  if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Invalid user id.']]);
    exit;
  }
  
  try {
    $customer = new Customer();
    $result = $customer->banCustomer($id, $banStatus);
    echo json_encode(['ok' => true, 'message' => $result['message']]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

// Change password (top-level)
if ($action === 'change_password') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  // Resolve to users.id if a customer_profiles.id was provided
  if ($id > 0) {
    try {
      $dbTmp = new Database();
      $lk = $dbTmp->runQuery("SELECT user_id FROM customer_profiles WHERE id = ? LIMIT 1", [$id]);
      if ($lk && !empty($lk['data'])) { $id = (int)$lk['data'][0]['user_id']; }
    } catch (Throwable $_) { /* ignore resolution errors */ }
  }
  $new = trim($_POST['newpassword'] ?? '');
  $confirm = trim($_POST['confirmpassword'] ?? '');
  if ($id <= 0) $errors[] = 'Invalid user id.';
  if ($new === '' || strlen($new) < 6) $errors[] = 'Password must be at least 6 characters.';
  if ($new !== $confirm) $errors[] = 'Password confirmation does not match.';
  if ($errors) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
  }
  try {
    $user = new User();
    $user->setPassword($id, $new);
    echo json_encode(['ok' => true]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

if ($action === 'edit_customer') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0; // could be user_id or customer_profiles.id
  // Resolve to users.id if a customer_profiles.id was provided
  if ($id > 0) {
    try {
      $dbTmp = new Database();
      $lk = $dbTmp->runQuery("SELECT user_id FROM customer_profiles WHERE id = ? LIMIT 1", [$id]);
      if ($lk && !empty($lk['data'])) { $id = (int)$lk['data'][0]['user_id']; }
    } catch (Throwable $_) { /* ignore resolution errors */ }
  }
  $first = trim($_POST['first_name'] ?? '');
  $last = trim($_POST['last_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');

  if ($id <= 0) $errors[] = 'Invalid user id.';
  if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';

  if ($errors) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
  }

  try {
    $user = new User();
    // Fetch current user to fill missing fields so updateUser always has both email and phone
    $currentUser = $user->getById($id);
    $curEmail = null; $curPhone = null;
    if ($currentUser && isset($currentUser['data']) && !empty($currentUser['data'])) {
      $curEmail = $currentUser['data'][0]['email'] ?? null;
      $curPhone = $currentUser['data'][0]['phone'] ?? null;
    }
    $newEmail = ($email !== '') ? $email : ($curEmail ?? '');
    $newPhone = ($phone !== '') ? $phone : ($curPhone ?? '');
    $user->updateUser($id, ['email' => $newEmail, 'phone' => $newPhone]);
    $customer = new Customer();
    $existingImg = null;
    $cur = $customer->getById($id);
    if ($cur && isset($cur['success']) && $cur['success'] && !empty($cur['data'])) {
      $row = $cur['data'][0];
      if ($first === '') $first = $row['first_name'];
      if ($last === '') $last = $row['last_name'];
      $existingImg = $row['profile_image'];
    }

    $customer->updateCustomer($id, [
      'first_name' => $first,
      'last_name' => $last,
      'profile_image' => $existingImg,
    ]);
    echo json_encode(['ok' => true]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}
http_response_code(400);
echo json_encode(['ok' => false, 'errors' => ['Unknown action' . ($action ? (': '.$action) : '')]]);
