<?php
require_once __DIR__.'/../Database.php'; // Include your DBconnection
require_once __DIR__.'/../Error.php';

class DeliveryProfile {
    private $conn;

    public function __construct() {
        global $db;
        $this->conn = new Database();
    }

    public function getAllProfile() {
        try {
            $result = $this->conn->runQuery("SELECT * FROM delivery_profiles inner join users where users.id = delivery_profiles.user_id", []);
            return $result;
        } catch (Exception $e) {
            AppError::log($e->getMessage());
            throw new Exception("Error fetching all vehicles: " . $e->getMessage());
        }
    }

    public function getProfileById($id) {
        try {
            $result = $this->conn->runQuery("SELECT * FROM delivery_profiles inner join users where users.id = delivery_profiles.user_id AND delivery_profiles.id = ?", [$id]);
            return $result;
        } catch (Exception $e) {
            AppError::log($e->getMessage());
            throw new Exception("Error fetching vehicle by ID: " . $e->getMessage());
        }
    }
   public function addProfile($profileData) {
    try {
        $first_name = explode(" ", $profileData['full_Name'])[0];
        $last_name = join(" ", array_slice(explode(" ", $profileData['full_Name']), 1));

        $addressParts = explode(",", $profileData['address']);
        $address_no = $addressParts[0] ?? '';
        $street = $addressParts[1] ?? '';
        $town = $addressParts[2] ?? '';

        echo $first_name;
        echo $last_name;
        echo $address_no;
        echo $street;
        echo $town;    
        echo $profileData['email'];
        echo $profileData['phone'];
        echo $profileData['Date_of_Birth'];  

        $this->conn->beginTransaction();
        
        $this->conn->runQuery(
            "INSERT INTO users (email, phone) VALUES (?, ?)",
            [$profileData['email'], $profileData['phone']]
        );

        $userId = $this->conn->lastInsertId();

        $this->conn->runQuery(
            "INSERT INTO delivery_profiles (user_id, first_name, last_name, Date_of_Birth, address_no, street, town) 
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$userId, $first_name, $last_name, $profileData['Date_of_Birth'], $address_no, $street, $town]
        );

        $this->conn->commit();
        return ["success" => true, "user_id" => $userId];

    } catch (Exception $e) {
        AppError::log($e->getMessage());
        $this->conn->rollBack();
        throw new Exception("Error adding profile: " . $e->getMessage());
    }
}

    
public function updateProfile($id, $profileData) {
        try {
            // Parse full name into first and last name
            $first_name = explode(" ", $profileData['full_Name'])[0];
            $last_name = join(" ", array_slice(explode(" ", $profileData['full_Name']), 1));

            echo $first_name;
            echo $last_name;
            // Parse address into components
            $addressParts = explode(",", $profileData['address']);
            $address_no = trim($addressParts[0] ?? '');
            $street = trim($addressParts[1] ?? '');
            $town = trim($addressParts[2] ?? '');

            // Start transaction to ensure both updates succeed or fail together
            $this->conn->beginTransaction();
            
            // Update users table
            $this->conn->runQuery(
                "UPDATE users SET email = ?, phone = ? WHERE id = ?",
                [$profileData['email'], $profileData['phone'], $id]
            );

            // Update delivery_profiles table
            $this->conn->runQuery(
                "UPDATE delivery_profiles 
                 SET first_name = ?, last_name = ?, Date_of_Birth = ?, address_no = ?, street = ?, town = ? 
                 WHERE user_id = ?",
                [$first_name, $last_name, $profileData['Date_of_Birth'], $address_no, $street, $town, $id]
            );

            // Commit transaction
            $this->conn->commit();
            
            return ["success" => true, "user_id" => $id];

        } catch (Exception $e) {
            AppError::log($e->getMessage());
            $this->conn->rollBack();
            throw new Exception("Error updating profile: " . $e->getMessage());
        }
    }

    public function deleteProfile($id) {
        try {
            $this->conn->runQuery("DELETE FROM vehicles WHERE id = ?", [$id]);
        } catch (Exception $e) {
            AppError::log($e->getMessage());
            throw new Exception("Error deleting vehicle: " . $e->getMessage());
        }
    }
}
?>
