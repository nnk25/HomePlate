<?php
session_start();
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Meal.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn('admin')) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'errors' => ['Unauthorized']]);
  exit;
}

$errors = [];

// Handle GET request for fetching meal data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $action = $_GET['action'] ?? null;
  $id = $_GET['id'] ?? null;
  
  if ($action === 'get' && $id) {
    try {
      $meal = new Meal();
      $result = $meal->getMealById($id);
      
      if ($result && !empty($result['data'])) {
        echo json_encode(['ok' => true, 'data' => $result['data'][0]]);
      } else {
        http_response_code(404);
        echo json_encode(['ok' => false, 'errors' => ['Meal not found']]);
      }
    } catch (Exception $e) {
      http_response_code(500);
      echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
    }
  } else if ($action === 'get-form-data') {
      try {
          // Manually require Chef since Meal is already required
          require_once __DIR__ . '/../../includes/Users/Chef.php';
          $mealObj = new Meal();
          $chefObj = new Chef();

          $categories = $mealObj->getMealCategories();
          $cooksResp = $chefObj->getAllChefsFiltered([], 1000, 0);

          echo json_encode([
              'ok' => true,
              'categories' => $categories['data'] ?? [],
              'cooks' => $cooksResp['data'] ?? []
          ]);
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
      $name = trim($_POST['name'] ?? '');
      $description = trim($_POST['description'] ?? '');
      $cookId = $_POST['cook_id'] ?? null;
      $categoryId = $_POST['category_id'] ?? null;
      $price = $_POST['price'] ?? 0;
      $prepTimeMinutes = (int)($_POST['prep_time'] ?? 0);
      $dailyLimit = $_POST['daily_limit'] ?? null;
      
      if (empty($name)) {
        $errors[] = 'Meal name is required.';
      }
      if (!$cookId) {
        $errors[] = 'Cook is required.';
      }
      if (!$categoryId) {
        $errors[] = 'Category is required.';
      }
      if ($price <= 0) {
        $errors[] = 'Price must be greater than 0.';
      }
      if ($prepTimeMinutes <= 0) {
        $errors[] = 'Prep time must be greater than 0.';
      }
      
      if ($errors) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => $errors]);
        exit;
      }

      // Convert minutes to HH:MM:SS for MySQL TIME column
      $prepTime = sprintf('%02d:%02d:00', floor($prepTimeMinutes / 60), $prepTimeMinutes % 60);

      try {
        $meal = new Meal();
        $meal->createMeal([
          'name' => $name,
          'description' => $description,
          'cook_id' => $cookId,
          'category_id' => $categoryId,
          'price' => $price,
          'prep_time' => $prepTime,
          'daily_limit' => $dailyLimit
        ]);

        http_response_code(201);
        echo json_encode(['ok' => true, 'message' => 'Meal created successfully']);
        exit;
        
      } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        exit;
      }
      
    case 'edit':
      $id = $_POST['id'] ?? null;
      
      if (!$id) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Meal ID is required']]);
        exit;
      }

      try {
        $meal = new Meal();

        // Convert minutes to HH:MM:SS for MySQL TIME column
        $editPrepMinutes = (int)($_POST['prep_time'] ?? 0);
        $editPrepTime = sprintf('%02d:%02d:00', floor($editPrepMinutes / 60), $editPrepMinutes % 60);
        
        $meal->updateMeal($id, [
          'name' => trim($_POST['name'] ?? ''),
          'description' => trim($_POST['description'] ?? ''),
          'cook_id' => $_POST['cook_id'] ?? null,
          'category_id' => $_POST['category_id'] ?? null,
          'price' => $_POST['price'] ?? 0,
          'prep_time' => $editPrepTime,
          'daily_limit' => $_POST['daily_limit'] ?? null
        ]);

        http_response_code(200);
        echo json_encode(['ok' => true, 'message' => 'Meal updated successfully']);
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
        echo json_encode(['ok' => false, 'errors' => ['Meal ID is required']]);
        exit;
      }

      try {
        $meal = new Meal();
        $meal->deleteMeal($id);

        http_response_code(200);
        echo json_encode(['ok' => true, 'message' => 'Meal deleted successfully']);
        exit;
        
      } catch (Exception $e) {
        // Return the specific error message (e.g., "Cannot delete meal with order history")
        http_response_code(400); 
        echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        exit;
      }
      
    case 'toggle_active':
      $id = $_POST['id'] ?? null;
      
      // Explicitly enforce string checks to prevent silent type coercions mapping 0 to 1
      $isActive = 1;
      if (isset($_POST['is_active']) && (string)$_POST['is_active'] === '0') {
          $isActive = 0;
      }
      
      if (!$id) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Meal ID is required']]);
        exit;
      }

      try {
        $meal = new Meal();
        $meal->setActiveStatus($id, $isActive);

        http_response_code(200);
        echo json_encode(['ok' => true, 'message' => 'Meal status updated successfully']);
        exit;
        
      } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
        exit;
      }
      
    case 'set_featured':
      $id = $_POST['id'] ?? null;
      $isFeatured = isset($_POST['is_featured']) ? (int)$_POST['is_featured'] : 1;
      $featuredUntil = !empty($_POST['featured_until']) ? $_POST['featured_until'] : null;
      
      if (!$id) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'errors' => ['Meal ID is required']]);
        exit;
      }

      try {
        $meal = new Meal();
        $meal->setFeaturedStatus($id, $isFeatured, $featuredUntil);

        $message = $isFeatured ? 'Meal set as featured successfully' : 'Meal removed from featured successfully';
        http_response_code(200);
        echo json_encode(['ok' => true, 'message' => $message]);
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
