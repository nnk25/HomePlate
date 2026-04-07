<?php
require_once __DIR__.'/../Database.php';

class Driver {
    private $conn;

    public function __construct() {
        $this->conn = new Database();
    }

    /**
     * Get all delivery agents with their user data
     */
    public function getAllDrivers() {
        try {
            $result = $this->conn->runQuery(
                "SELECT users.*, delivery_profiles.* 
                 FROM delivery_profiles 
                 INNER JOIN users ON delivery_profiles.user_id = users.id",
                []
            );
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching all drivers: " . $e->getMessage());
        }
    }

    /**
     * Get a single delivery agent by user_id
     */
    public function getDriverById($id) {
        try {
            $result = $this->conn->runQuery(
                "SELECT users.*, delivery_profiles.* 
                 FROM delivery_profiles 
                 INNER JOIN users ON delivery_profiles.user_id = users.id 
                 WHERE delivery_profiles.user_id = ?",
                [$id]
            );
            return ['success' => true, 'data' => $result];
        } catch (Exception $e) {
            throw new Exception("Error fetching driver by ID: " . $e->getMessage());
        }
    }

    /**
     * Create a new delivery agent profile
     */
    public function createDriver($userId, $driverData = []) {
        try {
            $sql = "INSERT INTO delivery_profiles 
                    (user_id, first_name, last_name, phone) 
                    VALUES (:user_id, :first_name, :last_name, :phone)";
            
            $this->conn->runQuery($sql, [
                'user_id' => $userId,
                'first_name' => $driverData['first_name'] ?? '',
                'last_name' => $driverData['last_name'] ?? '',
                'phone' => $driverData['phone'] ?? ''
            ]);
            
            return $this->conn->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error creating driver: " . $e->getMessage());
        }
    }

    /**
     * Update delivery agent profile
     */
    public function updateDriver($id, $driverData) {
        try {
            $this->conn->runQuery(
                "UPDATE delivery_profiles 
                 SET first_name = ?, last_name = ?, phone = ?, 
                     total_deliveries = ?, rating_average = ?, account_balance = ? 
                 WHERE user_id = ?",
                [
                    $driverData['first_name'] ?? '',
                    $driverData['last_name'] ?? '',
                    $driverData['phone'] ?? '',
                    $driverData['total_deliveries'] ?? 0,
                    $driverData['rating_average'] ?? 0.00,
                    $driverData['account_balance'] ?? 0.00,
                    $id
                ]
            );
            
            return ['success' => true];
        } catch (Exception $e) {
            throw new Exception("Error updating driver: " . $e->getMessage());
        }
    }

    /**
     * Delete delivery agent profile
     */
    public function deleteDriver($id) {
        try {
            $this->conn->runQuery(
                "DELETE FROM delivery_profiles WHERE user_id = ?",
                [$id]
            );
            
            return ['success' => true];
        } catch (Exception $e) {
            throw new Exception("Error deleting driver: " . $e->getMessage());
        }
    }

    /**
     * Ban or unban a delivery agent
     */
    public function banDriver($id, $banStatus = true) {
        try {
            $this->conn->runQuery(
                "UPDATE users SET is_banned = ? WHERE id = ?",
                [$banStatus ? 1 : 0, $id]
            );
            
            return [
                'success' => true, 
                'message' => $banStatus ? 'Driver banned successfully' : 'Driver unbanned successfully'
            ];
        } catch (Exception $e) {
            throw new Exception("Error banning/unbanning driver: " . $e->getMessage());
        }
    }

    public function getDriverById($driverId) {
        $sql = "SELECT * FROM delivery_profiles INNER JOIN users ON delivery_profiles.user_id = users.id WHERE delivery_profiles.user_id = :driver_id";
        return $this->conn->runQuery($sql, ['driver_id' => $driverId]);
    }
} 