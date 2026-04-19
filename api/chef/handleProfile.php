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
        $cook_id = (int) ($_SESSION['user_id'] ?? 0);
        if ($cook_id <= 0) {
            throw new Exception('Invalid user session');
        }

        $action = trim((string) ($_POST['action'] ?? 'upload_profile_image'));
        if ($action === 'remove_profile_image') {
            $chef->removeProfileImage($cook_id);
            echo json_encode(['status' => 'success', 'message' => 'Profile image removed successfully']);
            exit();
        }

        if (!isset($_FILES['profile_image'])) {
            throw new Exception('No image file found');
        }

        $image = $_FILES['profile_image'];

        error_log('Cook id: ' . $cook_id);
        error_log('Image info: ' . print_r($image, true));

        // Validate image
        if($image['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Image upload error');
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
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