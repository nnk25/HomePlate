<?php
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../Auth.php';
include_once __DIR__ . '/User.php';

class Admin {
    private $conn;
    public function __construct() {
        $this->conn = new Database();
    }

    public function createAdminProfile($email, $password, $phone){ 
        $user = new User($this->conn);
        $auth = new Auth();

        try {
            // Extract username from email (part before @)
            $username = strstr($email, '@', true);

            $user->createUser([
                "email" => $email,
                "username" => $username,
                "phone" => $phone,
                "role" => "admin"
            ]);

            $userId = $this->conn->lastInsertId();
            $user->setPassword($userId, $password);
            return true;
        } catch(Exception $e) {
            throw new Error("Error creating account: " . $e->getMessage());
        }
    }
    
    public function deleteAdminProfile($id){ 

        $user = new User($this->conn);
        try {
            $user->deleteUser($id);
            return true;
        } catch(Exception $e) {
            throw new Error("Error deleting account: " . $e->getMessage());
        }
    }

    public function editAdminProfile($id,$userData){

        $user = new User($this->conn);
        try{
            $user->updateUser($id,$userData);
            return true;
        }catch(Exception $e) {
                throw new Error("Error updating account: " . $e->getMessage());
            }
    }

    public function changeAdminPassword($id, $newPassword) {
        $user = new User($this->conn);
        try {
            $user->setPassword($id, $newPassword);
            return true;
        } catch (Exception $e) {
            throw new Error("Error changing password: " . $e->getMessage());
        }
    }

    public function getAdminProfileBYId($id){
        $user = new User($this->conn);
        try{
            $result = $user->getById($id);
            return $result;
        }catch(Exception $e) {
                throw new Error("Error fetching account: " . $e->getMessage());
            }
        }


    /**
     * Admin list of admins with optional search + pagination.
     *
     * Supported filters: q
     */
    public function getAllAdminProfiles(array $filters = [], int $limit = 0, int $offset = 0) {
        try {
            $sql = "SELECT users.* FROM users WHERE users.user_role = 'admin'";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (users.email LIKE ? OR users.username LIKE ? OR users.phone LIKE ?)";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $sql .= " ORDER BY users.id DESC";

            $limit = (int) $limit;
            $offset = (int) $offset;
            if ($limit > 0) {
                $sql .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
            }

            return $this->conn->runQuery($sql, $params);
        } catch (Exception $e) {
            throw new Exception("Error fetching all admin profiles: " . $e->getMessage());
        }
    }

    public function countAllAdminProfiles(array $filters = []): int {
        $sql = "SELECT COUNT(*) AS c FROM users WHERE users.user_role = 'admin'";
        $params = [];

        $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
        if ($q !== '') {
            $sql .= " AND (users.email LIKE ? OR users.username LIKE ? OR users.phone LIKE ?)";
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $r = $this->conn->runQuery($sql, $params);
        if (!($r['success'] ?? false) || empty($r['data'])) {
            return 0;
        }
        return (int) ($r['data'][0]['c'] ?? 0);
    }

    public function ordersToday(){
        try {
            $result = $this->conn->runQuery("SELECT COUNT(*) AS orders_today FROM orders WHERE DATE(created_at) = CURDATE();", []);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching orders per day: " . $e->getMessage());
        }
    }

    public function ordersPerDay(){
        try {
            $result = $this->conn->runQuery("SELECT COUNT(*) AS orders_today FROM orders ", []);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching orders per day: " . $e->getMessage());
        }
    }
    public function totalRevenue(){
        try {
            $result = $this->conn->runQuery("SELECT SUM(total_amount) AS total_revenue FROM orders WHERE order_status = 'delivered'", []);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching total revenue: " . $e->getMessage());
        }
    }

    public function hotMeal(){
        try {
            $result = $this->conn->runquery("SELECT meal_id, COUNT(*) AS repeat_count
                                             FROM order_items
                                             GROUP BY meal_id
                                             ORDER BY repeat_count DESC
                                             LIMIT 1;", []);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching hot meal: " . $e->getMessage());
        }
    }

    public function reapetCustomers(){
        try {
            $result = $this->conn->runquery("SELECT COUNT(*) AS repeat_customers 
                                             FROM (
                                                 SELECT customer_id, COUNT(*) AS order_count 
                                                 FROM orders 
                                                 WHERE order_status IN ('confirmed', 'preparing', 'ready', 'picked_up', 'delivered')
                                                 GROUP BY customer_id 
                                                 HAVING COUNT(*) > 3
                                             ) AS repeat_customer_list;", []);
            return $result;
        }catch (Exception $e) {
            throw new Exception("Error fetching repeat customers: " . $e->getMessage());
        }
    }

    public function activeDeliveries(){
        try {
            $result = $this->conn->runQuery("SELECT COUNT(*) AS active_deliveries FROM orders WHERE order_status IN ('confirmed', 'preparing', 'ready', 'picked_up','pending')", []);
            return $result; 
        } catch (Exception $e) {
            throw new Exception("Error fetching active deliveries: " . $e->getMessage());
        }
    }

    public function getRevenueStats() {
        try {
            $today = $this->conn->runQuery("SELECT SUM(total_amount) as total FROM orders WHERE DATE(created_at) = CURDATE() AND order_status = 'delivered'", []);
            $weekly = $this->conn->runQuery("SELECT SUM(total_amount) as total FROM orders WHERE YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1) AND order_status = 'delivered'", []);
            $monthly = $this->conn->runQuery("SELECT SUM(total_amount) as total FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND order_status = 'delivered'", []);
            
            return [
                'success' => true,
                'data' => [
                    'today' => $today['data'][0]['total'] ?? 0,
                    'weekly' => $weekly['data'][0]['total'] ?? 0,
                    'monthly' => $monthly['data'][0]['total'] ?? 0
                ]
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getOrderStats() {
        try {
            $today = $this->conn->runQuery("SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = CURDATE()", []);
            $completed = $this->conn->runQuery("SELECT COUNT(*) as count FROM orders WHERE order_status = 'delivered'", []);
            $pending = $this->conn->runQuery("SELECT COUNT(*) as count FROM orders WHERE order_status NOT IN ('delivered', 'cancelled')", []);
            $avg = $this->conn->runQuery("SELECT AVG(total_amount) as average FROM orders WHERE order_status != 'cancelled'", []);
            
            return [
                'success' => true,
                'data' => [
                    'today' => $today['data'][0]['count'] ?? 0,
                    'completed' => $completed['data'][0]['count'] ?? 0,
                    'pending' => $pending['data'][0]['count'] ?? 0,
                    'avg_value' => $avg['data'][0]['average'] ?? 0
                ]
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getCustomerStats() {
        try {
            $newCustomers = $this->conn->runQuery("SELECT COUNT(*) as count FROM users WHERE user_role = 'customer' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())", []);
            $rating = $this->conn->runQuery("SELECT AVG(rating_value) as average FROM ratings", []);
            
            // Reusing logic for repeat customers partially if needed, or stick to existing reapetCustomers method
            // But here returning composite
            return [
                'success' => true,
                'data' => [
                    'new_month' => $newCustomers['data'][0]['count'] ?? 0,
                    'satisfaction' => $rating['data'][0]['average'] ?? 0
                ]
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

}
?>
