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
       
        $result = $this->conn->runQuery( "SELECT * FROM delivery_profiles INNER JOIN users ON delivery_profiles.user_id = users.id", []);
        return $result;
    }

    public function getDriverById($driverId) {
        $sql = "SELECT * FROM delivery_profiles INNER JOIN users ON delivery_profiles.user_id = users.id WHERE delivery_profiles.user_id = :driver_id";
        return $this->conn->runQuery($sql, ['driver_id' => $driverId]);
    }
}