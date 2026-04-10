<?php
    session_start();
    header('Content-Type: application/json');

    require_once '../../includes/Auth.php';
    require_once '../../includes/Database.php';
    require_once '../../includes/Users/Chef.php';

    $user = Auth::isLoggedIn('chef');
    if(!$user){
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }

    $data = json_decode(file_get_contents('php://input'), true);

    //validate required fields
    if (!isset($data['cook_id']) || !isset($data['field']) || !isset($data['value'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit();
    }

    $cook_id = intval($data['cook_id']);
    $field = sanitizeField($data['field']);
    $value = $data['value'];

    //Validate value is not empty
    if(empty($value)) {
        echo json_encode(['success' => false, 'message' => 'Value cannot be empty']);
        exit();
    }

    try {
        $db = new Database();
        $chefObj = new Chef($db);

        //Verify the chef is updating their own profile
        if($cook_id !== intval($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
            exit();
        }

        switch($field) {
            case 'first_name':
                $chefObj->updateChefFirstName($cook_id, $value);
                break;
            case 'last_name':
                $chefObj->updateChefLastName($cook_id, $value);
                break;
            case 'kitchen_name':
                $chefObj->updateChefKitchenName($cook_id, $value);
                break;
            case 'address':
                $chefObj->updateChefAddress($cook_id, $value);
                break;
            case 'bio':
                $chefObj->updateChefBio($cook_id, $value);
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid field']);
                exit();
        }

        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
        exit();
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error updating profile: ' . $e->getMessage()]);
    }

    function sanitizeField($field) {
        $allowedFields = ['first_name', 'last_name', 'kitchen_name', 'address', 'bio'];
        if (in_array($field, $allowedFields)) {
            return $field;
        }
        return null;
    }


?>