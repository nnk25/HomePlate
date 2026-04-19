<?php
    session_start();
    header('Content-Type: application/json');
    require_once '../../includes/Auth.php';

    require_once '../../includes/Database.php';
    require_once '../../includes/Meal.php';
    require_once '../../includes/Users/Chef.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        exit();
    }

    $user = Auth::isLoggedIn('chef');
    if (!$user || empty($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }

    $maxImageSize = 2 * 1024 * 1024;
    $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($contentLength > 0 && $contentLength > ($maxImageSize + 250000)) {
        http_response_code(413);
        echo json_encode(['status' => 'error', 'message' => 'Meal image must be 2 MB or smaller']);
        exit();
    }

    $db = new Database();
    $chefObf = new Chef($db);
    $chefData = $chefObf->getChefById($_SESSION['user_id']);
    $chef_online_status = $chefData['data'][0]['is_online'] ?? false;

    $meal_is_active = $chef_online_status ? 1 : 0;

    $mealData = [
        'cook_id' => $_SESSION['user_id'],
        'name' => $_POST['meal-name'] ?? '',
        'description' => $_POST['meal-description'] ?? '',
        'price' => $_POST['meal-price'] ?? '',
        'image' => $_FILES['image'] ?? null,
        'daily_limit' => $_POST['meal-daily-limit'] ?? null,
        'prep_time' => null,
        'category_id' => $_POST['meal-category'] ?? '',
        'available_days' => $_POST['available_days'] ?? [],
        'is_active' => $meal_is_active
    ];

    // Validate required fields
    if (empty($mealData['name']) || empty($mealData['description']) || empty($mealData['price']) || empty($mealData['category_id']) || empty($mealData['available_days'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit();
    }

    $priceValue = (float) $mealData['price'];
    if (!is_numeric($mealData['price']) || $priceValue <= 0) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Price must be greater than 0']);
        exit();
    }

    $dailyLimitValue = (int) $mealData['daily_limit'];
    if (!is_numeric($mealData['daily_limit']) || $dailyLimitValue <= 0) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Daily limit must be greater than 0']);
        exit();
    }

    $mealData['price'] = $priceValue;
    $mealData['daily_limit'] = $dailyLimitValue;

    if (empty($mealData['image']) || !isset($mealData['image']['error'])) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Meal image is required']);
        exit();
    }

    if ($mealData['image']['error'] !== UPLOAD_ERR_OK) {
        $uploadError = (int) $mealData['image']['error'];
        if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
            http_response_code(413);
            echo json_encode(['status' => 'error', 'message' => 'Meal image must be 2 MB or smaller']);
            exit();
        }

        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Meal image upload failed']);
        exit();
    }

    if ((int) ($mealData['image']['size'] ?? 0) > $maxImageSize) {
        http_response_code(413);
        echo json_encode(['status' => 'error', 'message' => 'Meal image must be 2 MB or smaller']);
        exit();
    }

    try {
        $mealObj = new Meal($db);
        $db->beginTransaction();

        $mealObj->createMeal($mealData);
        $meal_id = $db->lastInsertId();
        $mealObj->addMealImage($meal_id, $mealData['image']);
        $mealObj->setMealAvailabilityDays($meal_id, $mealData['available_days']);
        $db->commit();
        echo json_encode(['status' => 'success', 'message' => 'Meal created successfully']);
    } catch (Throwable $e) {
        if ($db->conn && $db->conn->inTransaction()) {
            $db->rollBack();
        }
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        exit();
    }

?>