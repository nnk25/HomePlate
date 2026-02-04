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


    public function getAllAdminProfiles() {
        try {
            $result = $this->conn->runQuery("SELECT users.* FROM users WHERE users.user_role = 'admin'", []);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching all admin profiles: " . $e->getMessage());
        }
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
            $result = $this->conn->runQuery("SELECT SUM(total_amount) AS total_revenue FROM orders ", []);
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

}
?>
