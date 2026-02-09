<?php
session_start();
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/Meal.php';
require_once __DIR__ . '/../../includes/Users/Chef.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn('admin')) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'errors' => ['Unauthorized']]);
  exit;
}

try {
    $meal = new Meal();
    $chef = new Chef();
    
    // Get categories
    $categoriesResult = $meal->getMealCategories();
    $categories = [];
    if ($categoriesResult && !empty($categoriesResult['data'])) {
        $categories = $categoriesResult['data'];
    }
    
    // Get cooks
    $cooksResult = $chef->getAllChefs();
    $cooks = [];
    if ($cooksResult && !empty($cooksResult['data'])) {
        $cooks = $cooksResult['data'];
    }
    
    echo json_encode([
        'ok' => true,
        'categories' => $categories,
        'cooks' => $cooks
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => [$e->getMessage()]]);
}
?>
