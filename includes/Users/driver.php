<?php
    require_once '../includes/Database.php'; // Include your DB connection

    class Driver {
        private $conn;

        public function __construct() {
            global $db;
            $this->conn = $db;
        }
        public function getDrivers() {
            $result = $this->conn->runQuery("SELECT * FROM drivers", []);
            return $result;
        }

        public deleteDriver($driverId) {
            $result = $this->conn->runQuery("DELETE FROM drivers WHERE id = :id", ['id' => $driverId]);
            return $result;
        }
        public function createProfile($userId, $firstName, $lastName, $phone, $profileImagePath = null) {
            $sql = "INSERT INTO delivery_profiles (user_id, first_name, last_name, profile_image, phone)
                    VALUES (:userId, :firstName, :lastName, :profileImage, :phone)";

            $params = [
                'userId' => $userId,
                'firstName' => $firstName,
                'lastName' => $lastName,
                'profileImage' => $profileImagePath,
                'phone' => $phone
            ];

            $result = $this->conn->runQuery($sql, $params);
            return $result;
        }
        public function getDriverProfile($userId) {
            $result = $this->conn->runQuery("SELECT * FROM delivery_profiles WHERE user_id = :userId", ['userId' => $userId]);
            return $result;
        }
        public function getDriverByfilter($filters) {
            $query = "SELECT * FROM drivers WHERE 1=1";
            $params = [];

            if (isset($filters['is_active'])) {
                $query .= " AND is_active = ?";
                $params[] = $filters['is_active'];
            }
            if (isset($filters['vehicle_type'])) {
                $query .= " AND vehicle_type = ?";
                $params[] = $filters['vehicle_type'];
            }

            $result = $this->conn->runQuery($query, $params);
            return $result;
        }
        public function 
    }


?>
