    <?php

    require_once __DIR__ . '/../Database.php';
    class Chef {
        private $conn;
        
        public function __construct() {
            $this->conn = new Database();
        }

        public function getChefs() {
            $result = $this->conn->runQuery("SELECT * FROM cook_profiles", []);
            return $result;
        }

        

        public function getChefById($id) {
            $result = $this->conn->runQuery("SELECT * FROM cook_profiles WHERE user_id = ?", [$id]);
            return $result;
        }

        public function createChef($userId, $kitchenName) {
            $result = $this->conn->runQuery("INSERT INTO cook_profiles (user_id, business_name) VALUES (?, ?)", [$userId, $kitchenName]);
            return $result;
        }

        public function createProfile($userId, $kitchenName, $firstName, $lastName, $profileImage_path, $bio, $specialties, $experience_years, $kitchen_address){
            $result = $this->conn->runQuery("INSERT INTO cook_profiles (user_id, business_name, first_name, last_name, profile_image, bio, specialties, experience_years, kitchen_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", 
            [$userId, $kitchenName, $firstName, $lastName, $profileImage_path, $bio, $specialties, $experience_years, $kitchen_address]);
        }

        public function getChefNetEarnings($cook_id, $fromDate, $toDate){
            $result = $this->conn->runQuery("SELECT SUM(net_earnings) as total_earnings FROM cook_earnings WHERE cook_id = ? AND created_at BETWEEN ? AND ?", [$cook_id, $fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            return $result;
        }

        public function getSoldOrdersCount($cook_id, $fromDate, $toDate) {
            $result = $this->conn->runQuery("SELECT COUNT(*) as sold_orders FROM cook_earnings WHERE cook_id = ? AND created_at BETWEEN ? AND ?", [$cook_id, $fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            return $result;
        }

        public function getCancelledOrdersCount($cook_id, $fromDate, $toDate) {
            $result = $this->conn->runQuery("SELECT COUNT(*) as cancelled_orders FROM orders WHERE cook_id = ? AND order_status = 'cancelled' AND created_at BETWEEN ? AND ?", [$cook_id, $fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            return $result;
        }

        public function getCancelledOrdersLostEarnings($cook_id, $fromDate, $toDate) {
            $result = $this->conn->runQuery("SELECT SUM(subtotal) as lost_earnings FROM orders WHERE cook_id = ? AND order_status = 'cancelled' AND created_at BETWEEN ? AND ?", [$cook_id, $fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            return $result;
        }

        
    }