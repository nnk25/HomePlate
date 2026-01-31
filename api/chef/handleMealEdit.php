<?php

header('Content-Type: application/json');
session_start();


require_once '../../includes/Database.php';
require_once '../../includes/Meal.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// Get JSON data from request
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($data['meal_id']) || !isset($data['field']) || !isset($data['value'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

$meal_id = intval($data['meal_id']);
$field = sanitizeField($data['field']);
$value = trim($data['value']);
$cook_id = $_SESSION['user_id'];

// Validate value is not empty
if (empty($value)) {
    echo json_encode(['status' => 'error', 'message' => 'Value cannot be empty']);
    exit;
}

try {
    $db = new Database();
    $mealObj = new Meal($db);
    
    // Verify the meal belongs to the current cook
    $meal = $mealObj->getMealById($meal_id);
    
    if (!$meal || $meal['data'][0]['cook_id'] != $cook_id) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
        exit;
    }
    
    // Update based on field type
    switch($field) {
        case 'name':
            $mealObj->updateMealName($meal_id, $value);
            break;
            
        case 'description':
            $mealObj->updateMealDescription($meal_id, $value);
            break;
            
        // case 'price':
        //     // Validate price is a number
        //     if (!is_numeric($value) || $value <= 0) {
        //         echo json_encode(['status' => 'error', 'message' => 'Price must be a positive number']);
        //         exit;
        //     }
        //     $mealObj->updateMealPrice($meal_id, floatval($value));
        //     break;
            
        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid field']);
            exit;
    }
    
    echo json_encode(['status' => 'success', 'message' => 'Meal updated successfully']);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

// Helper function to sanitize field names
function sanitizeField($field) {
    $allowed_fields = ['name', 'description', 'price'];
    return in_array($field, $allowed_fields) ? $field : '';
}
?>