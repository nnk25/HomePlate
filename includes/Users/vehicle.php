<?php
require_once '../includes/Database.php'; // Include your DB connection

class vehicle {
    private $conn;

    public function __construct() {
        global $db;
        $this->conn = $db;
    }

    public function getVehicles() {
        $result = $this->conn->runQuery("SELECT * FROM vehicles", []);
        return $result;
    }

    public function deleteVehicle($vehicleId) {
        $result = $this->conn->runQuery("DELETE FROM vehicles WHERE id = :id", ['id' => $vehicleId]);
        return $result;
    }

    public function addVehicle($userId, $make, $model, $year, $licensePlate, $color) {
        $sql = "INSERT INTO vehicles (user_id, make, model, year, license_plate, color)
                VALUES (:userId, :make, :model, :year, :licensePlate, :color)";

        $params = [
            'userId' => $userId,
            'make' => $make,
            'model' => $model,
            'year' => $year,
            'licensePlate' => $licensePlate,
            'color' => $color
        ];

        $result = $this->conn->runQuery($sql, $params);
        return $result;
    }
}
?>