<?php
require_once '../includes/Database.php'; // Include your DB connection

class vehicle {
    private $conn;

    public function __construct() {
        global $db;
        $this->conn = $db;
    }

    public function getAllVehicles() {
        try {
            $result = $this->conn->runQuery("SELECT * FROM vehicles", []);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching all vehicles: " . $e->getMessage());
        }
    }

    public function getVehicleById($id) {
        try {
            $result = $this->conn->runQuery("SELECT * FROM vehicles WHERE id = ?", [$id]);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching vehicle by ID: " . $e->getMessage());
        }
    }
    public function addVehicle($vehicleData) {
        try {
            $this->conn->runQuery(
                "INSERT INTO delivery_vehicles (delivery_agent_id, vehicle_type, vehicle_make, vehicle_model, license_plate, insurance_number, insurance_expiry) VALUES (?, ?, ?, ?, ?, ?, ?)",
                [$vehicleData['delivery_agent_id'], $vehicleData['vehicle_type'], $vehicleData['vehicle_make'], $vehicleData['vehicle_model'], $vehicleData['license_plate'], $vehicleData['insurance_number'], $vehicleData['insurance_expiry']]
            );
        } catch (Exception $e) {
            throw new Exception("Error adding vehicle: " . $e->getMessage());
        }
    }
    public function updateVehicle($id, $vehicleData) {
        try {
            $this->conn->runQuery(
                "UPDATE vehicles SET vehicle_type = ?, vehicle_make = ?, vehicle_model = ?, license_plate = ?, insurance_number = ?, insurance_expiry = ? WHERE id = ?",
                [$vehicleData['vehicle_type'], $vehicleData['vehicle_make'], $vehicleData['vehicle_model'], $vehicleData['license_plate'], $vehicleData['insurance_number'], $vehicleData['insurance_expiry'], $id]
            );
        } catch (Exception $e) {
            throw new Exception("Error updating vehicle: " . $e->getMessage());
        }
    }
    public function deleteVehicle($id) {
        try {
            $this->conn->runQuery("DELETE FROM vehicles WHERE id = ?", [$id]);
        } catch (Exception $e) {
            throw new Exception("Error deleting vehicle: " . $e->getMessage());
        }
    }
}
?>