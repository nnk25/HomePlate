<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Users/Chef.php';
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

// Create chef
if ($action === 'create_chef') {
  $firstName = trim($_POST['first_name'] ?? '');
  $lastName = trim($_POST['last_name'] ?? '');
  $businessName = trim($_POST['business_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $confirm = trim($_POST['confirm'] ?? '');
  
  if ($firstName === '') $errors[] = 'First name is required.';
  if ($lastName === '') $errors[] = 'Last name is required.';
  if ($businessName === '') $errors[] = 'Business name is required.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
  if ($password === '' || strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
  if ($password !== $confirm) $errors[] = 'password conformation invali';
  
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
      'role' => 'cook'
    ]);
    
    // Retrieve the newly created user's ID by email
    $dbTmp = new Database();
    $lookup = $dbTmp->runQuery("SELECT id FROM users WHERE email = ? ORDER BY id DESC LIMIT 1", [$email]);
    if (!$lookup || empty($lookup['data'])) { 
      throw new Exception('Failed to retrieve new user id'); 
    }
    $userId = (int)$lookup['data'][0]['id'];
    $user->setPassword($userId, $password);
    
    // Create chef profile
    $chef = new Chef();
    $chef->createProfile(
      $userId,
      $businessName,
      $firstName,
      $lastName,
      'default-chef.png', // default image
      '', // bio
      '', // specialties
      0, // experience_years
      '' // kitchen_address
    );
    
    echo json_encode(['ok' => true, 'message' => 'Chef created successfully', 'user_id' => $userId]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

// Edit chef
if ($action === 'edit_chef') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  
  // Resolve to users.id if a cook_profiles.id was provided
  if ($id > 0) {
    try {
      $dbTmp = new Database();
      $lk = $dbTmp->runQuery("SELECT user_id FROM cook_profiles WHERE id = ? LIMIT 1", [$id]);
      if ($lk && !empty($lk['data'])) { $id = (int)$lk['data'][0]['user_id']; }
    } catch (Throwable $_) { /* ignore resolution errors */ }
  }
  
  $firstName = trim($_POST['first_name'] ?? '');
  $lastName = trim($_POST['last_name'] ?? '');
  $businessName = trim($_POST['business_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $bio = trim($_POST['bio'] ?? '');
  $specialties = trim($_POST['specialties'] ?? '');
  $experienceYears = trim($_POST['experience_years'] ?? null);
  $kitchenAddress = trim($_POST['kitchen_address'] ?? '');

  if ($id <= 0) $errors[] = 'Invalid user id.';
  if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';

  if ($errors) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
  }

  try {
    $user = new User();
    // Update user email/phone
    $currentUser = $user->getById($id);
    $curEmail = null; $curPhone = null;
    if ($currentUser && isset($currentUser['data']) && !empty($currentUser['data'])) {
      $curEmail = $currentUser['data'][0]['email'] ?? null;
      $curPhone = $currentUser['data'][0]['phone'] ?? null;
    }
    $newEmail = ($email !== '') ? $email : ($curEmail ?? '');
    $newPhone = ($phone !== '') ? $phone : ($curPhone ?? '');
    $user->updateUser($id, ['email' => $newEmail, 'phone' => $newPhone]);
    
    // Update chef profile
    $chef = new Chef();
    $chef->updateChef($id, [
      'first_name' => $firstName,
      'last_name' => $lastName,
      'business_name' => $businessName,
      'bio' => $bio,
      'specialties' => $specialties,
      'experience_years' => $experienceYears,
      'kitchen_address' => $kitchenAddress
    ]);
    
    echo json_encode(['ok' => true]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

// Delete chef
if ($action === 'delete_chef') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Invalid user id.']]);
    exit;
  }
  try {
    $db = new Database();
    // Resolve to users.id if a cook_profiles.id was provided
    $userId = $id;
    $lookup = $db->runQuery("SELECT user_id FROM cook_profiles WHERE id = ? LIMIT 1", [$id]);
    if ($lookup && isset($lookup['data']) && !empty($lookup['data'])) {
      $userId = (int)$lookup['data'][0]['user_id'];
    }
    
    // Check for any orders to prevent foreign key constraint violations
    $orderCheck = $db->runQuery("SELECT 
        COALESCE(SUM(CASE WHEN order_status NOT IN ('delivered', 'cancelled') THEN 1 ELSE 0 END), 0) as pending_count,
        COUNT(*) as total_count
        FROM orders WHERE cook_id = ?", [$userId]);
        
    if ($orderCheck && isset($orderCheck['data'][0])) {
        $pending = (int)$orderCheck['data'][0]['pending_count'];
        $total = (int)$orderCheck['data'][0]['total_count'];
        
        if ($pending > 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'errors' => ['Cannot delete chef with pending orders. Please complete or cancel their orders first.']]);
            exit;
        } elseif ($total > 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'errors' => ['Cannot delete chef with order history to preserve financial records. Please use the ban feature instead.']]);
            exit;
        }
    }
    
    // Delete chef
    $chef = new Chef();
    $chef->deleteChef($userId);
    echo json_encode(['ok' => true]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

// Ban/Unban chef
if ($action === 'ban_chef') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  $banStatus = isset($_POST['ban_status']) ? (bool)$_POST['ban_status'] : true;
  
  // Resolve to users.id if a cook_profiles.id was provided
  if ($id > 0) {
    try {
      $dbTmp = new Database();
      $lk = $dbTmp->runQuery("SELECT user_id FROM cook_profiles WHERE id = ? LIMIT 1", [$id]);
      if ($lk && !empty($lk['data'])) { $id = (int)$lk['data'][0]['user_id']; }
    } catch (Throwable $_) { /* ignore resolution errors */ }
  }
  
  if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Invalid user id.']]);
    exit;
  }
  
  try {
    $chef = new Chef();
    $result = $chef->banChef($id, $banStatus);
    echo json_encode(['ok' => true, 'message' => $result['message']]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

// Change password
if ($action === 'change_password') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  
  // Resolve to users.id if a cook_profiles.id was provided
  if ($id > 0) {
    try {
      $dbTmp = new Database();
      $lk = $dbTmp->runQuery("SELECT user_id FROM cook_profiles WHERE id = ? LIMIT 1", [$id]);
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

// Approve Hygiene
if ($action === 'approve_hygiene') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  
  if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Invalid user id.']]);
    exit;
  }
  
  // Resolve to users.id if a cook_profiles.id was provided (Consistent with other actions)
  if ($id > 0) {
    try {
      $dbTmp = new Database();
      $lk = $dbTmp->runQuery("SELECT user_id FROM cook_profiles WHERE id = ? LIMIT 1", [$id]);
      if ($lk && !empty($lk['data'])) { $id = (int)$lk['data'][0]['user_id']; }
    } catch (Throwable $_) { /* ignore resolution errors */ }
  }

  try {
    $chef = new Chef();
    $chef->approveHygiene($id);
    echo json_encode(['ok' => true, 'message' => 'Hygiene status approved']);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'errors' => ['Unknown action' . ($action ? (': '.$action) : '')]]);
