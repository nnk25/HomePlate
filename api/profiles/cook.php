<?php
require_once '../../config/database.php';
require_once '../../includes/Auth.php';
require_once '../../includes/Response.php';

class CustomerProfileAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getProfile($userId) {
        $query = "SELECT cp.*, u.email, u.phone
                  FROM customer_profiles cp
                  LEFT JOIN users u ON cp.user_id = u.id
                  WHERE cp.user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($profile) {

            $addressQuery = "SELECT * FROM customer_addresses WHERE customer_id = :customer_id ORDER BY is_default DESC";
            $addressStmt = $this->conn->prepare($addressQuery);
            $addressStmt->bindParam(':customer_id', $profile['id']);
            $addressStmt->execute();
            $profile['addresses'] = $addressStmt->fetchAll(PDO::FETCH_ASSOC);
            

            $paymentQuery = "SELECT id, payment_type, card_last_four, card_brand, cardholder_name, 
                                    is_default FROM customer_payment_methods WHERE customer_id = :customer_id";
            $paymentStmt = $this->conn->prepare($paymentQuery);
            $paymentStmt->bindParam(':customer_id', $profile['id']);
            $paymentStmt->execute();
            $profile['payment_methods'] = $paymentStmt->fetchAll(PDO::FETCH_ASSOC);
            

            $favQuery = "SELECT cf.*, m.name as meal_name, m.price, cp.business_name as cook_name
                        FROM customer_favorites cf
                        LEFT JOIN meals m ON cf.meal_id = m.id
                        LEFT JOIN cook_profiles cp ON m.cook_id = cp.id
                        WHERE cf.customer_id = :customer_id";
            $favStmt = $this->conn->prepare($favQuery);
            $favStmt->bindParam(':customer_id', $profile['id']);
            $favStmt->execute();
            $profile['favorites'] = $favStmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $profile;
    }
    
    public function createOrUpdateProfile($userId, $data) {

        $checkQuery = "SELECT id FROM customer_profiles WHERE user_id = :user_id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':user_id', $userId);
        $checkStmt->execute();
        $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existing) {

            $query = "UPDATE customer_profiles SET 
                             first_name = :first_name,
                             last_name = :last_name,
                             profile_image = :profile_image,
                             date_of_birth = :date_of_birth,
                             updated_at = CURRENT_TIMESTAMP
                      WHERE user_id = :user_id";
        } else {

            $query = "INSERT INTO customer_profiles (user_id, first_name, last_name, 
                                                   profile_image, date_of_birth)
                      VALUES (:user_id, :first_name, :last_name, :profile_image, :date_of_birth)";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':first_name', $data->first_name);
        $stmt->bindParam(':last_name', $data->last_name);
        $stmt->bindParam(':profile_image', $data->profile_image ?? null);
        $stmt->bindParam(':date_of_birth', $data->date_of_birth ?? null);
        
        return $stmt->execute();
    }
    
    public function addAddress($customerId, $data) {

        if ($data->is_default) {
            $unsetQuery = "UPDATE customer_addresses SET is_default = 0 WHERE customer_id = :customer_id";
            $unsetStmt = $this->conn->prepare($unsetQuery);
            $unsetStmt->bindParam(':customer_id', $customerId);
            $unsetStmt->execute();
        }
        
        $query = "INSERT INTO customer_addresses (customer_id, address_line1, address_line2, 
                                                city, state, postal_code, country, latitude, 
                                                longitude, is_default)
                  VALUES (:customer_id, :address_line1, :address_line2, :city, :state, 
                          :postal_code, :country, :latitude, :longitude, :is_default)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customerId);
        $stmt->bindParam(':address_line1', $data->address_line1);
        $stmt->bindParam(':address_line2', $data->address_line2 ?? '');
        $stmt->bindParam(':city', $data->city);
        $stmt->bindParam(':state', $data->state);
        $stmt->bindParam(':postal_code', $data->postal_code);
        $stmt->bindParam(':country', $data->country);
        $stmt->bindParam(':latitude', $data->latitude ?? null);
        $stmt->bindParam(':longitude', $data->longitude ?? null);
        $stmt->bindParam(':is_default', $data->is_default ?? 0);
        
        return $stmt->execute() ? $this->conn->lastInsertId() : false;
    }
    
    public function addToFavorites($customerId, $mealId) {
        $query = "INSERT IGNORE INTO customer_favorites (customer_id, meal_id) VALUES (:customer_id, :meal_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customerId);
        $stmt->bindParam(':meal_id', $mealId);
        return $stmt->execute();
    }
    
    public function removeFromFavorites($customerId, $mealId) {
        $query = "DELETE FROM customer_favorites WHERE customer_id = :customer_id AND meal_id = :meal_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customerId);
        $stmt->bindParam(':meal_id', $mealId);
        return $stmt->execute();
    }
}

$auth = new Auth();
$user = $auth->authenticate();

if (!$user) {
    Response::unauthorized();
}

if (!in_array('customer', $user['roles'])) {
    Response::error('Customer access required', 403);
}

$customerAPI = new CustomerProfileAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $profile = $customerAPI->getProfile($user['user_id']);
        if ($profile) {
            Response::success($profile);
        } else {
            Response::notFound('Customer profile not found');
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'add_address':
                    if (!isset($data->address_line1) || !isset($data->city)) {
                        Response::error('Address line 1 and city are required');
                    }
                    

                    $customerQuery = "SELECT id FROM customer_profiles WHERE user_id = :user_id";
                    $database = new Database();
                    $conn = $database->getConnection();
                    $customerStmt = $conn->prepare($customerQuery);
                    $customerStmt->bindParam(':user_id', $user['user_id']);
                    $customerStmt->execute();
                    $customerProfile = $customerStmt->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$customerProfile) {
                        Response::error('Customer profile not found', 404);
                    }
                    
                    $addressId = $customerAPI->addAddress($customerProfile['id'], $data);
                    if ($addressId) {
                        Response::success(['address_id' => $addressId], 'Address added successfully');
                    } else {
                        Response::error('Failed to add address', 500);
                    }
                    break;
                    
                case 'add_favorite':
                    if (!isset($data->meal_id)) {
                        Response::error('Meal ID is required');
                    }
                    

                    $customerQuery = "SELECT id FROM customer_profiles WHERE user_id = :user_id";
                    $database = new Database();
                    $conn = $database->getConnection();
                    $customerStmt = $conn->prepare($customerQuery);
                    $customerStmt->bindParam(':user_id', $user['user_id']);
                    $customerStmt->execute();
                    $customerProfile = $customerStmt->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$customerProfile) {
                        Response::error('Customer profile not found', 404);
                    }
                    
                    $success = $customerAPI->addToFavorites($customerProfile['id'], $data->meal_id);
                    if ($success) {
                        Response::success(null, 'Added to favorites');
                    } else {
                        Response::error('Failed to add to favorites', 500);
                    }
                    break;
                    
                default:
                    Response::error('Invalid action');
            }
        } else {

            if (!isset($data->first_name) || !isset($data->last_name)) {
                Response::error('First name and last name are required');
            }
            
            $success = $customerAPI->createOrUpdateProfile($user['user_id'], $data);
            if ($success) {
                Response::success(null, 'Profile updated successfully');
            } else {
                Response::error('Failed to update profile', 500);
            }
        }
        break;
        
    case 'DELETE':
        if (isset($_GET['action']) && $_GET['action'] === 'remove_favorite' && isset($_GET['meal_id'])) {

            $customerQuery = "SELECT id FROM customer_profiles WHERE user_id = :user_id";
            $database = new Database();
            $conn = $database->getConnection();
            $customerStmt = $conn->prepare($customerQuery);
            $customerStmt->bindParam(':user_id', $user['user_id']);
            $customerStmt->execute();
            $customerProfile = $customerStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$customerProfile) {
                Response::error('Customer profile not found', 404);
            }
            
            $success = $customerAPI->removeFromFavorites($customerProfile['id'], $_GET['meal_id']);
            if ($success) {
                Response::success(null, 'Removed from favorites');
            } else {
                Response::error('Failed to remove from favorites', 500);
            }
        } else {
            Response::error('Invalid delete request');
        }
        break;
        
    default:
        Response::methodNotAllowed();
}
?>
