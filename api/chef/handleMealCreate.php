<?php
    header('Content-Type: application/json');
    require_once '../../includes/Auth.php';
    session_start();

    require_once '../../includes/Database.php';
    require_once '../../includes/Meal.php';
    require_once '../../includes/Users/Chef.php';

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }

    $mealData = [
        'cook_id' => $_SESSION['user_id'],
        'name' => $_POST['meal-name'] ?? '',
        'description' => $_POST['meal-description'] ?? '',
        'price' => $_POST['meal-price'] ?? '',
        'image' => $_FILES['image'] ?? null,
        'daily_limit' => $_POST['meal-daily-limit'] ?? null,
        'prepare_start_time' => $_POST['meal-prepare-start-time'] ?? null,
        'category_id' => $_POST['meal-category'] ?? '',
        'available_days' => $_POST['available_days'] ?? []
    ];

    // Validate required fields
    if (empty($mealData['name']) || empty($mealData['description']) || empty($mealData['price']) || empty($mealData['category_id']) || empty($mealData['available_days']) || empty($mealData['prepare_start_time']) ) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit();
    }

    try {
        $db = new Database();
        $mealObj = new Meal($db);
        $cook_id = $_SESSION['user_id'];

        $mealObj->createMeal($mealData);
        $meal_id = $db->lastInsertId();
        $mealObj->addMealImage($meal_id, $mealData['image']);
        $mealObj->setMealAvailabilityDays($meal_id, $mealData['available_days']);
        echo json_encode(['status' => 'success', 'message' => 'Meal created successfully']);
    }catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        exit();
    }

?>