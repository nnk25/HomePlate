<?php
require_once __DIR__.'/../Database.php';

class Vehicle {
    private $conn;

    public function __construct() {
        $this->conn = new Database();
    }

    /**
     * Get all vehicles for a delivery agent
     */
    public function getVehiclesByAgentId($agentId) {
        try {
            $result = $this->conn->runQuery(
                "SELECT * FROM delivery_vehicles WHERE delivery_agent_id = ?",
                [$agentId]
            );
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching vehicles: " . $e->getMessage());
        }
    }

    /**
     * Get a single vehicle by ID
     */
    public function getVehicleById($id) {
        try {
            $result = $this->conn->runQuery(
                "SELECT * FROM delivery_vehicles WHERE id = ?",
                [$id]
            );
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching vehicle by ID: " . $e->getMessage());
        }
    }

    /**
     * Add a new vehicle
     */
    public function addVehicle($vehicleData) {
        try {
            $this->conn->runQuery(
                "INSERT INTO delivery_vehicles 
                 (delivery_agent_id, vehicle_type, vehicle_make, vehicle_model, 
                  license_plate, insurance_number, insurance_expiry) 
                 VALUES (?, ?, ?, ?, ?, ?, ?)",
                [
                    $vehicleData['delivery_agent_id'],
                    $vehicleData['vehicle_type'],
                    $vehicleData['vehicle_make'],
                    $vehicleData['vehicle_model'] ?? '',
                    $vehicleData['license_plate'],
                    $vehicleData['insurance_number'],
                    $vehicleData['insurance_expiry']
                ]
            );
            return $this->conn->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error adding vehicle: " . $e->getMessage());
        }
    }

    /**
     * Update a vehicle
     */
    public function updateVehicle($id, $vehicleData) {
        try {
            $this->conn->runQuery(
                "UPDATE delivery_vehicles 
                 SET vehicle_type = ?, vehicle_make = ?, vehicle_model = ?, 
                     license_plate = ?, insurance_number = ?, insurance_expiry = ? 
                 WHERE id = ?",
                [
                    $vehicleData['vehicle_type'],
                    $vehicleData['vehicle_make'],
                    $vehicleData['vehicle_model'] ?? '',
                    $vehicleData['license_plate'],
                    $vehicleData['insurance_number'],
                    $vehicleData['insurance_expiry'],
                    $id
                ]
            );
        } catch (Exception $e) {
            throw new Exception("Error updating vehicle: " . $e->getMessage());
        }
    }

    /**
     * Delete a vehicle
     */
    public function deleteVehicle($id) {
        try {
            $this->conn->runQuery(
                "DELETE FROM delivery_vehicles WHERE id = ?",
                [$id]
            );
        } catch (Exception $e) {
            throw new Exception("Error deleting vehicle: " . $e->getMessage());
        }
    }

    /**
     * Ensures at most one vehicle row per agent (delivery_agent_id = users.id).
     * @param string|null $vehiclePhotoRelative path under web root e.g. uploads/drivers/xyz.jpg
     */
    public function replaceVehicleForAgent(int $agentUserId, array $vehicleData, ?string $vehiclePhotoRelative = null) {
        try {
            $this->conn->runQuery(
                "DELETE FROM delivery_vehicles WHERE delivery_agent_id = ?",
                [$agentUserId]
            );
            if ($vehiclePhotoRelative !== null && $vehiclePhotoRelative !== '') {
                $this->conn->runQuery(
                    "INSERT INTO delivery_vehicles 
                     (delivery_agent_id, vehicle_type, vehicle_make, vehicle_model, license_plate, insurance_number, insurance_expiry, vehicle_photo) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                    [
                        $agentUserId,
                        $vehicleData['vehicle_type'],
                        $vehicleData['vehicle_make'],
                        $vehicleData['vehicle_model'] ?? '',
                        $vehicleData['license_plate'],
                        $vehicleData['insurance_number'],
                        $vehicleData['insurance_expiry'],
                        $vehiclePhotoRelative,
                    ]
                );
            } else {
                $this->conn->runQuery(
                    "INSERT INTO delivery_vehicles 
                     (delivery_agent_id, vehicle_type, vehicle_make, vehicle_model, license_plate, insurance_number, insurance_expiry) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)",
                    [
                        $agentUserId,
                        $vehicleData['vehicle_type'],
                        $vehicleData['vehicle_make'],
                        $vehicleData['vehicle_model'] ?? '',
                        $vehicleData['license_plate'],
                        $vehicleData['insurance_number'],
                        $vehicleData['insurance_expiry'],
                    ]
                );
            }
            return $this->conn->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error saving vehicle: " . $e->getMessage());
        }
    }
}
