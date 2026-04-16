<?php

header('Content-Type: application/json');
require_once '../../includes/Auth.php';
session_start();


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
    exit;
}

$cook_id = $_SESSION['user_id'];

// Handle image upload separately
if (!empty($_FILES['image'])) {
    handleImageUpload();
    exit();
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
$value = $data['value'];

// Validate value is not empty
if ($field !== 'is_active' && empty($value)) {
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

        case 'is_active':
            $isActive = (intval($value) === 1 && $chef_online_status) ? true : false;
            $mealObj->setMealActive($meal_id, $isActive);
            break;

        case 'price':
            // Validate price is a number
            if (!is_numeric($value) || $value <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'Price must be a positive number']);
                exit();
            }
            $mealObj->updateMealPrice($meal_id, floatval($value));
            break;

        case 'available_days':
            // decode json array
            $daysArray = json_decode($value, true);
            if (!is_array($daysArray)) {
                echo json_encode(['status' => 'error', 'message' => 'Invalid format for available days']);
                exit();
            }
            $mealObj->setMealAvailabilityDays($meal_id, $daysArray);
            break;

        case 'daily-limit':
            if(!is_numeric($value) || $value <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'Daily limit must be a positive number']);
                exit();
            }
            $mealObj->updateMealDailyLimit($meal_id, intval($value));
            break;

        case 'prepare_start_time':
            $timeStr = is_string($value) ? trim($value) : '';
            $dt = DateTime::createFromFormat('H:i:s', $timeStr);
            if (!$dt) {
                $dt = DateTime::createFromFormat('H:i', $timeStr);
            }
            if (!$dt) {
                echo json_encode(['status' => 'error', 'message' => 'Invalid prepare start time']);
                exit();
            }
            $mealObj->updateMealPrepareStartTime($meal_id, $dt->format('H:i:s'));
            break;
            
        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid field']);
            exit;
    }
    
    echo json_encode(['status' => 'success', 'message' => 'Meal updated successfully']);
    exit();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit();
}

// Helper function to sanitize field names
function sanitizeField($field) {
    $allowed_fields = ['name', 'description', 'price', 'is_active', 'available_days', 'daily-limit', 'prepare_start_time'];
    return in_array($field, $allowed_fields) ? $field : '';
}

function handleImageUpload() {
    global $cook_id;
    
    if (!isset($_POST['meal_id']) || !isset($_FILES['image'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        return;
    }
    
    $meal_id = intval($_POST['meal_id']);
    
    try {
        $db = new Database();
        $mealObj = new Meal($db);

        // Verify ownership
        $meal = $mealObj->getMealById($meal_id);
        if (!$meal || $meal['data'][0]['cook_id'] != $cook_id) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
            return;
        }

        $image = $_FILES['image'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        
        if (!in_array($image['type'], $allowed_types)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid image type']);
            return;
        }

        $mealObj->updateMealImage($meal_id, $image);
        echo json_encode(['status' => 'success', 'message' => 'Meal image updated successfully', 'newImageUrl' => $mealObj->getMealImageByMealId($meal_id)]);
        return;

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        return;
    }

}


?>