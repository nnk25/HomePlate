<?php
    session_start();
    header('Content-Type: application/json');

    require_once '../../includes/Database.php';
    require_once '../../includes/Users/Chef.php';
    require_once '../../includes/Meal.php';
    require_once '../../includes/Auth.php';
    
    // Check if user is logged in
    $user = Auth::isLoggedIn('chef');
    if(!$user){
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }

    try {
        $cook_id = $_SESSION['user_id'];
        $isOnline = $_POST['is_online'] === 'true' ? 1 : 0;

        $db = new Database();
        $chef = new Chef($db);
        $chef->setOnlineStatus($cook_id, $isOnline);

        if ($isOnline === 0) {
            $mealObj = new Meal();
            $mealObj->setAllMealsInactiveForCook($cook_id);
        }

        echo json_encode(['status' => 'success', 'message' => 'Online status updated']);
    } catch (Exception $e) {
        error_log('Online status error: ' . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
?>