<?php
    require_once __DIR__.'/../Database.php';

class Driver {
    private $conn;

    public function __construct() {
        $this->conn = new Database();
    }

    public function createDriver($userId, $userData = []) {
        $sql = "INSERT INTO delivery_profiles (user_id, phone) VALUES (:user_id, :phone)";
        return $this->conn->runQuery($sql, [
            'user_id' => $userId,
            'phone' => $userData['phone']
        ]);
    }

    public function creatVehicle($driverId, $vehicleData = []) {
        $sql = "INSERT INTO delivery_vehicles (delivery_agent_id, vehicle_type, license_plate) VALUES (:delivery_agent_id, :vehicle_type, :license_plate)";
        return $this->conn->runQuery($sql, [
            'delivery_agent_id' => $driverId,
            'vehicle_type' => $vehicleData['vehicle_type'],
            'license_plate' => $vehicleData['license_plate']
        ]);
    }

    public function getAllDrivers() {
       
        $result = $this->conn->runQuery( "SELECT delivery_profiles.*, users.email, users.phone AS user_phone, users.is_banned, delivery_vehicles.vehicle_type, delivery_vehicles.license_plate 
                                           FROM delivery_profiles 
                                           INNER JOIN users ON delivery_profiles.user_id = users.id 
                                           LEFT JOIN delivery_vehicles ON delivery_profiles.id = delivery_vehicles.delivery_agent_id", []);
        return $result;
    }

    public function getDriverById($driverId) {
        $sql = "SELECT delivery_profiles.*, users.email, users.username, users.is_banned
                FROM delivery_profiles 
                INNER JOIN users ON delivery_profiles.user_id = users.id 
                WHERE delivery_profiles.id = :id LIMIT 1";
        return $this->conn->runQuery($sql, ['id' => $driverId]);
    }

    public function updateDriver($driverId, $driverData = []) {
        $sql = "UPDATE delivery_profiles 
                SET first_name = :first_name, 
                    last_name = :last_name, 
                    phone = :phone, 
                    total_deliveries = :total_deliveries, 
                    rating_average = :rating_average, 
                    account_balance = :account_balance 
                WHERE id = :id";
        
        return $this->conn->runQuery($sql, [
            'id' => $driverId,
            'first_name' => $driverData['first_name'],
            'last_name' => $driverData['last_name'],
            'phone' => $driverData['phone'],
            'total_deliveries' => $driverData['total_deliveries'] ?? 0,
            'rating_average' => $driverData['rating_average'] ?? 0.00,
            'account_balance' => $driverData['account_balance'] ?? 0.00
        ]);
    }

    public function deleteDriver($driverId) {
        $sql = "DELETE FROM delivery_profiles WHERE id = :id";
        return $this->conn->runQuery($sql, ['id' => $driverId]);
    }
}