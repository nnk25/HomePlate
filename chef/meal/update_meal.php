<?php
    // session_start();
    // require_once '../includes/Meal.php';
    // require_once '../includes/Database.php';

    // $cook_id = $_SESSION['user_id'];
    // $db = new Database();
    // $mealObj = new Meal($db);
    

    
    // if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    //     echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    //     exit();
    // }else {
    //     header('Content-Type: application/json');

    //     $meal_id = $_POST['meal_id'] ?? null;
    //     $field   = $_POST['field'] ?? null;
    //     $value   = $_POST['value'] ?? null;
    
    //     if (!$meal_id || !$field) {
    //         echo json_encode(['status' => 'error', 'message' => 'Missing data']);
    //         exit();
    //     }
    
    //     $allowed_fields = ['name', 'description', 'price'];
    
    //     if (!in_array($field, $allowed_fields)) {
    //         echo json_encode(['status' => 'error', 'message' => 'Invalid field']);
    //         exit();
    //     }
    
    //     try {
    //         if($field === 'name') {
    //             $mealObj->updateMealName($meal_id, $value);
    //         }
    
    //         echo json_encode(['status' => 'success']);
    
    //     } catch (Exception $e) {
    //         echo json_encode([
    //             'status' => 'error',
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    
    //     exit();
    // }


?>