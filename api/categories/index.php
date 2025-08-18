<?php
require_once '../../config/database.php';
require_once '../../includes/Response.php';

class CategoriesAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAllCategories() {
        $query = "SELECT c.*, COUNT(m.id) as meal_count
                  FROM categories c
                  LEFT JOIN meals m ON c.id = m.category_id AND m.is_active = 1
                  WHERE c.is_active = 1
                  GROUP BY c.id
                  ORDER BY c.name ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$categoriesAPI = new CategoriesAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $categories = $categoriesAPI->getAllCategories();
        Response::success($categories);
        break;
        
    default:
        Response::methodNotAllowed();
}
?>
