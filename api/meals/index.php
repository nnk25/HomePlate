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
        $query = "SELECT m.*, c.name as category_name, cp.business_name as cook_name,
                         mi.image_url as primary_image,
                         AVG(r.rating) as avg_rating,
                         COUNT(r.id) as rating_count
                  FROM meals m
                  LEFT JOIN categories c ON m.category_id = c.id
                  LEFT JOIN cook_profiles cp ON m.cook_id = cp.id
                  LEFT JOIN meal_images mi ON m.id = mi.meal_id AND mi.is_primary = 1
                  LEFT JOIN ratings r ON r.reviewee_type = 'meal' AND r.reviewee_id = m.id
                  WHERE m.is_active = 1";
        
        $params = [];
        

        if (isset($filters['category_id']) && !empty($filters['category_id'])) {
            $query .= " AND m.category_id = :category_id";
            $params[':category_id'] = $filters['category_id'];
        }
        
        if (isset($filters['search']) && !empty($filters['search'])) {
            $query .= " AND (m.name LIKE :search OR m.description LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        if (isset($filters['is_vegetarian']) && $filters['is_vegetarian'] == '1') {
            $query .= " AND m.is_vegetarian = 1";
        }
        
        if (isset($filters['is_featured']) && $filters['is_featured'] == '1') {
            $query .= " AND m.is_featured = 1";
        }
        
        if (isset($filters['max_price']) && !empty($filters['max_price'])) {
            $query .= " AND m.price <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }
        
        $query .= " GROUP BY m.id";
        

        $sortBy = isset($filters['sort_by']) ? $filters['sort_by'] : 'created_at';
        $sortOrder = isset($filters['sort_order']) ? $filters['sort_order'] : 'DESC';
        
        switch($sortBy) {
            case 'price':
                $query .= " ORDER BY m.price $sortOrder";
                break;
            case 'rating':
                $query .= " ORDER BY avg_rating $sortOrder";
                break;
            case 'popularity':
                $query .= " ORDER BY m.total_orders $sortOrder";
                break;
            default:
                $query .= " ORDER BY m.created_at $sortOrder";
        }
        

        $page = isset($filters['page']) ? (int)$filters['page'] : 1;
        $limit = isset($filters['limit']) ? (int)$filters['limit'] : 20;
        $offset = ($page - 1) * $limit;
        
        $query .= " LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindParam($key, $value);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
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

            $imageQuery = "SELECT image_url, is_primary FROM meal_images WHERE meal_id = :meal_id";
            $imageStmt = $this->conn->prepare($imageQuery);
            $imageStmt->bindParam(':meal_id', $id);
            $imageStmt->execute();
            $meal['images'] = $imageStmt->fetchAll(PDO::FETCH_ASSOC);
            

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