<?php
    require_once '../includes/Database.php'; // Include your DB connection

    class Driver {
        private $conn;

        public function __construct() {
            global $db;
            $this->conn = $db;
        }

        public function getAllDrivers() {
            try {
                $result = $this->conn->runQuery("SELECT users.*, delivery_profiles.* FROM users INNER JOIN delivery_profiles ON users.id = delivery_profiles.user_id", []);
                return $result;
            } catch (Exception $e) {
                throw new Exception("Error fetching all drivers: " . $e->getMessage());
            }
        }
        public function getDriverById($id) {
            try {
                $result = $this->conn->runQuery("SELECT * FROM delivery_profiles WHERE user_id = ?", [$id]);
                return $result;
            } catch (Exception $e) {
                throw new Exception("Error fetching driver by ID: " . $e->getMessage());
            }
        }
        public function createDriver($driverData) {
            try {
                $this->conn->runQuery(
                    "INSERT INTO drivers (user_id, first_name, last_name, profile_image) VALUES (?, ?, ?, ?)",
                    [$driverData['user_id'], $driverData['first_name'], $driverData['last_name'], $driverData['profile_image']]
                );
            } catch (Exception $e) {
                throw new Exception("Error creating driver: " . $e->getMessage());
            }
        }
        public function updateDriver($id, $driverData) {
            try {
                $this->conn->runQuery(
                    "UPDATE drivers SET first_name = ?, last_name = ?, profile_image = ? WHERE user_id = ?",
                    [$driverData['first_name'], $driverData['last_name'], $driverData['profile_image'], $id]
                );
            } catch (Exception $e) {
                throw new Exception("Error updating driver: " . $e->getMessage());
            }
        }

        public function deleteDriverById($id) {
            try {
                $this->conn->runQuery("DELETE FROM drivers WHERE user_id = ?", [$id]);
                include_once 'User.php';
                $user = new User($this->conn);
                $user->deleteUser($id);
            } catch (Exception $e) {
                throw new Exception("Error deleting driver: " . $e->getMessage());
            }
        }
    }
        

?>
