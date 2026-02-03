<?php
    session_start();
    require_once '../includes/Auth.php';
    require_once '../includes/Meal.php';
    require_once '../includes/Database.php';

    $db = new Database();
    $mealObj = new Meal($db);
    $cook_id = $_SESSION['user_id'];
    $searchQuery = isset($_GET['query']) ? trim($_GET['query']) : '';

    if (empty($searchQuery)) {
        echo json_encode(['data' => []]);
        exit;
    }

    // Assuming getMealsByFilter supports search parameter
    $meals = $mealObj->getMealsByFilter([
        'cook_id' => $cook_id,
        'search' => $searchQuery
    ]);

    echo json_encode($meals);
?>