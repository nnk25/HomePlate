<?php
    session_start();
    header('Content-Type: application/json');

    require_once '../../includes/Database.php';
    require_once '../../includes/Users/Chef.php';
    require_once '../../includes/Auth.php';
    
    // Check if user is logged in
    $user = Auth::isLoggedIn('chef');
    if(!$user){
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit();
    }

    $db = new Database();
    $chef = new Chef($db);

    try {
        $image = $_FILES['profile_image'];
        $cook_id = $_POST['cook_id']; 

        error_log('Cook id: ' . $cook_id);
        error_log('Image info: ' . print_r($image, true));

        // Validate image
        if($image['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Image upload error');
        }

        $allowedTypes = ['image/jpeg', 'image/png'];
        if(!in_array($image['type'], $allowedTypes)) {
            throw new Exception('Invalid image type');
        }

        $chef->addProfileImage($cook_id, $image);
        error_log('Profile image uploaded successfully for cook id: ' . $cook_id);
        echo json_encode(['status' => 'success', 'message' => 'Profile image uploaded successfully']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }


    
    
?>