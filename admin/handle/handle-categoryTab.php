<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Category.php';
require_once __DIR__ . '/../../includes/Database.php';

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

if ($action === 'create_category') {
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  if ($name === '') $errors[] = 'Category name is required';
  if ($description === '') $errors[] = 'Description is required';
  if ($errors) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
  }
  try {
    $category = new Category();
    $category->createCategory([ 'name' => $name, 'description' => $description ]);

    // Retrieve id of the newly created category (by name, last inserted)
    $db = new Database();
    $row = $db->runQuery('SELECT id FROM categories WHERE name = ? ORDER BY id DESC LIMIT 1', [$name]);
    if (!$row || empty($row['data'])) {
      echo json_encode(['ok' => true]);
      exit;
    }
    $catId = (int)$row['data'][0]['id'];

    // If image provided, pass tmp file path to setCategoryImage
    if (isset($_FILES['image']) && isset($_FILES['image']['tmp_name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
      $tmpPath = $_FILES['image']['tmp_name'];
      $category->setCategoryImage($catId, $tmpPath);
    }

    echo json_encode(['ok' => true, 'id' => $catId]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

if ($action === 'edit_category') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  
  error_log("Edit category - ID: $id, Name: $name, Desc: $description");
  
  if ($id <= 0) $errors[] = 'Invalid category id';
  if ($name === '') $errors[] = 'Category name is required';
  if ($description === '') $errors[] = 'Description is required';
  if ($errors) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
  }
  try {
    $category = new Category();
    
    // Update category - this MUST execute
    $category->updateCategory($id, ['name' => $name, 'description' => $description]);
    error_log("updateCategory executed for ID: $id");
    
    // Handle optional image
    if (isset($_FILES['image']) && isset($_FILES['image']['tmp_name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
      error_log("Image uploaded, calling setCategoryImage");
      $category->setCategoryImage($id, $_FILES['image']['tmp_name']);
    }
    
    // Verify the update
    $db = new Database();
    $result = $db->runQuery("SELECT * FROM categories WHERE id = ?", [$id]);
    $updatedRow = ($result && isset($result['data']) && !empty($result['data'])) ? $result['data'][0] : null;
    
    error_log("After update - Name from DB: " . ($updatedRow ? $updatedRow['name'] : 'NULL'));
    
    echo json_encode(['ok' => true, 'category' => $updatedRow]);
  } catch (Throwable $e) {
    error_log("Edit category error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

if ($action === 'delete_category') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Invalid category id']]);
    exit;
  }
  try {
    $category = new Category();
    $category->deleteCategory($id);
    echo json_encode(['ok' => true]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

if ($action === 'toggle_active') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  $isActive = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;
  if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['Invalid category id']]);
    exit;
  }
  try {
    $category = new Category();
    $category->setActiveStatus($id, $isActive);
    echo json_encode(['ok' => true]);
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
  }
  exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'errors' => ['Unknown action']]);
