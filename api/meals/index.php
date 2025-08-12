<?php
require_once '../../config/database.php';
require_once '../../includes/Auth.php';
require_once '../../includes/Response.php';

class MealsAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAllMeals($filters = []) {
        // $query = "SELECT m.*, c.name as category_name, cp.business_name as cook_name,
        //                  mi.image_url as primary_image,
        //                  AVG(r.rating) as avg_rating,
        //                  COUNT(r.id) as rating_count
        //           FROM meals m
        //           LEFT JOIN categories c ON m.category_id = c.id
        //           LEFT JOIN cook_profiles cp ON m.cook_id = cp.id
        //           LEFT JOIN meal_images mi ON m.id = mi.meal_id AND mi.is_primary = 1
        //           LEFT JOIN ratings r ON r.reviewee_type = 'meal' AND r.reviewee_id = m.id
        //           WHERE m.is_active = 1";
        $query = "SELECT * FROM meals";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getMealById($id) {
        $query = "SELECT m.*, c.name as category_name, cp.business_name as cook_name,
                         cp.id as cook_profile_id,
                         AVG(r.rating) as avg_rating,
                         COUNT(r.id) as rating_count
                  FROM meals m
                  LEFT JOIN categories c ON m.category_id = c.id
                  LEFT JOIN cook_profiles cp ON m.cook_id = cp.id
                  LEFT JOIN ratings r ON r.reviewee_type = 'meal' AND r.reviewee_id = m.id
                  WHERE m.id = :id AND m.is_active = 1
                  GROUP BY m.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $meal = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($meal) {
            // Get meal images
            $imageQuery = "SELECT image_url, is_primary FROM meal_images WHERE meal_id = :meal_id";
            $imageStmt = $this->conn->prepare($imageQuery);
            $imageStmt->bindParam(':meal_id', $id);
            $imageStmt->execute();
            $meal['images'] = $imageStmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get recent reviews
            $reviewQuery = "SELECT r.rating, r.review_text, r.created_at,
                                  CASE 
                                    WHEN r.reviewer_type = 'customer' THEN cp.first_name
                                  END as reviewer_name
                           FROM ratings r
                           LEFT JOIN customer_profiles cp ON r.reviewer_type = 'customer' AND r.reviewer_id = cp.id
                           WHERE r.reviewee_type = 'meal' AND r.reviewee_id = :meal_id
                           ORDER BY r.created_at DESC LIMIT 10";
            $reviewStmt = $this->conn->prepare($reviewQuery);
            $reviewStmt->bindParam(':meal_id', $id);
            $reviewStmt->execute();
            $meal['reviews'] = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $meal;
    }
    
    public function createMeal($data, $cookId) {
        $query = "INSERT INTO meals (cook_id, category_id, name, description, price, prep_time, 
                                   serves, is_vegetarian, is_vegan, is_gluten_free, allergens, 
                                   calories, daily_limit) 
                  VALUES (:cook_id, :category_id, :name, :description, :price, :prep_time,
                          :serves, :is_vegetarian, :is_vegan, :is_gluten_free, :allergens,
                          :calories, :daily_limit)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cook_id', $cookId);
        $stmt->bindParam(':category_id', $data->category_id);
        $stmt->bindParam(':name', $data->name);
        $stmt->bindParam(':description', $data->description);
        $stmt->bindParam(':price', $data->price);
        $stmt->bindParam(':prep_time', $data->prep_time);
        $stmt->bindParam(':serves', $data->serves ?? 1);
        $stmt->bindParam(':is_vegetarian', $data->is_vegetarian ?? 0);
        $stmt->bindParam(':is_vegan', $data->is_vegan ?? 0);
        $stmt->bindParam(':is_gluten_free', $data->is_gluten_free ?? 0);
        $stmt->bindParam(':allergens', $data->allergens ?? '');
        $stmt->bindParam(':calories', $data->calories ?? null);
        $stmt->bindParam(':daily_limit', $data->daily_limit ?? null);
        
        return $stmt->execute() ? $this->conn->lastInsertId() : false;
    }
}

$auth = new Auth();
$user = $auth->authenticate();

$mealsAPI = new MealsAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if (isset($_GET['id'])) {
            $meal = $mealsAPI->getMealById($_GET['id']);
            if ($meal) {
                Response::success($meal);
            } else {
                Response::notFound('Meal not found');
            }
        } else {
            $filters = $_GET;
            $meals = $mealsAPI->getAllMeals($filters);
            Response::success($meals);
        }
        break;
        
    case 'POST':
        if (!$user) {
            Response::unauthorized();
        }
        
        if (!in_array('cook', $user['roles'])) {
            Response::error('Only cooks can create meals', 403);
        }
        
        $data = json_decode(file_get_contents("php://input"));
        
        if (!isset($data->name) || !isset($data->price) || !isset($data->category_id)) {
            Response::error('Name, price, and category are required');
        }
        
        // Get cook profile ID
        $cookQuery = "SELECT id FROM cook_profiles WHERE user_id = :user_id";
        $database = new Database();
        $conn = $database->getConnection();
        $cookStmt = $conn->prepare($cookQuery);
        $cookStmt->bindParam(':user_id', $user['user_id']);
        $cookStmt->execute();
        $cookProfile = $cookStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$cookProfile) {
            Response::error('Cook profile not found', 404);
        }
        
        $mealId = $mealsAPI->createMeal($data, $cookProfile['id']);
        
        if ($mealId) {
            Response::success(['meal_id' => $mealId], 'Meal created successfully');
        } else {
            Response::error('Failed to create meal', 500);
        }
        break;
        
    default:
        Response::methodNotAllowed();
}
?>