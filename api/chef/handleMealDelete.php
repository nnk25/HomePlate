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

    // Get JSON data from request
    $data = json_decode(file_get_contents('php://input'), true);
    // Validate required fields 
    if (!isset($data['meal_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit();
    }

    $meal_id = intval($data['meal_id']);
    
    //Validate value is not empty
    if(empty($meal_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid meal ID']);
        exit();
    }

    try {
        $db = new Database();
        $mealObj = new Meal($db);
        $cookObj = new Chef($db);
        $cook_user_id = $_SESSION['user_id'];
        $cook = $cookObj->getChefById($cook_user_id);
        $cook_id = $cook['data'][0]['id'];

        // Verify the meal belongs to the current cook
        $meal = $mealObj->getMealById($meal_id);
        if ($meal['data'][0]['cook_id'] != $cook_user_id) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
            exit();
        }

        // Proceed to delete the meal
        $mealObj->deleteMeal($meal_id);
        echo json_encode(['status' => 'success', 'message' => 'Meal deleted successfully']);


    }catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        exit();
    }
?>