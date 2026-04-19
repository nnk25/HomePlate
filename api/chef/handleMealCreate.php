<?php
    header('Content-Type: application/json');
    require_once '../../includes/Auth.php';

    require_once '../../includes/Database.php';
    require_once '../../includes/Meal.php';
    require_once '../../includes/Users/Chef.php';

    $db = new Database();
    $chefObf = new Chef($db);
    $chefData = $chefObf->getChefById($_SESSION['user_id']);
    $chef_online_status = $chefData['data'][0]['is_online'] ?? false;

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }

    $meal_is_active = $chef_online_status ? 1 : 0;

    $mealData = [
        'cook_id' => $_SESSION['user_id'],
        'name' => $_POST['meal-name'] ?? '',
        'description' => $_POST['meal-description'] ?? '',
        'price' => $_POST['meal-price'] ?? '',
        'image' => $_FILES['image'] ?? null,
        'daily_limit' => $_POST['meal-daily-limit'] ?? null,
        // 'prepare_start_time' => $_POST['meal-prepare-start-time'] ?? null,
        'category_id' => $_POST['meal-category'] ?? '',
        'available_days' => $_POST['available_days'] ?? [],
        'is_active' => $meal_is_active
    ];

    // Validate required fields
    if (empty($mealData['name']) || empty($mealData['description']) || empty($mealData['price']) || empty($mealData['category_id']) || empty($mealData['available_days'])) {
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