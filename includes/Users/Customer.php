<?php
require_once __DIR__.'/../../config.php';

class Customer {
    private $conn;
    public function __construct($dbConnection = null) {
        $this->conn = $dbConnection ?: new Database();
    }

    public function getAll() {
        try {
            $result = $this->conn->runQuery("SELECT users.*,customer_profiles.* FROM users INNER JOIN customer_profiles ON users.id = customer_profiles.user_id", []);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching all customers: " . $e->getMessage());
        }
    }


    public function getById($id) {
        try {
            $result = $this->conn->runQuery("SELECT * FROM customer_profiles WHERE user_id = ?", [$id]);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching customer by ID: " . $e->getMessage());
        }
    }

    public function createCustomer($customerData) {
        try {
            $this->conn->runQuery(
                "INSERT INTO customer_profiles (user_id, first_name, last_name, profile_image) VALUES (?, ?, ?, ?)",
                [$customerData['user_id'], $customerData['first_name'], $customerData['last_name'], $customerData['profile_image']]
            );
        } catch (Exception $e) {
            throw new Exception("Error creating customer: " . $e->getMessage());
        }
    }

    public function updateCustomer($id, $customerData) {
        try {
            $this->conn->runQuery(
                "UPDATE customer_profiles SET first_name = ?, last_name = ?, profile_image = ? WHERE user_id = ?",
                [$customerData['first_name'], $customerData['last_name'], $customerData['profile_image'], $id]
            );
        } catch (Exception $e) {
            throw new Exception("Error updating customer: " . $e->getMessage());
        }
    }

    public function deleteCustomer($id) {
        try {
            $this->conn->runQuery("DELETE FROM customer_profiles WHERE user_id = ?", [$id]);
            include_once __DIR__ . '/User.php';
            $user = new User($this->conn);
            $user->deleteUser($id);
        } catch (Exception $e) {
            throw new Exception("Error deleting customer: " . $e->getMessage());
        }
    }
}

class CustomerAddress {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function getAddresses($id) {
        try {
            return $this->conn->runQuery("SELECT * FROM customer_addresses WHERE customer_id = ?", [$id]);
        } catch (Exception $e) {
            throw new Exception("Error fetching addresses: " . $e->getMessage());
        }
    }

    public function addAddress($customerId, $addressData) {
        try {
            $this->conn->runQuery(
                "INSERT INTO customer_addresses (customer_id, address_line1, address_line2, city, state, postal_code, country, is_default)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [$customerId, $addressData['address_line1'], $addressData['address_line2'], $addressData['city'],
                 $addressData['state'], $addressData['postal_code'], $addressData['country'], $addressData['is_default']]
            );
        } catch (Exception $e) {
            throw new Exception("Error adding address: " . $e->getMessage());
        }
    }

    public function updateAddress($addressId, $addressData) {
        try {
            $this->conn->beginTransaction();
            if($addressData['is_default']) {
                $this->conn->runQuery(
                    "UPDATE customer_addresses SET is_default = 0 WHERE customer_id = (SELECT customer_id FROM customer_addresses WHERE id = ?)",
                    [$addressId]
                );
            }
            $this->conn->runQuery(
                "UPDATE customer_addresses 
                 SET address_line1 = ?, address_line2 = ?, city = ?, state = ?, postal_code = ?, country = ?, is_default = ?
                 WHERE id = ?",
                [$addressData['address_line1'], $addressData['address_line2'], $addressData['city'], $addressData['state'],
                 $addressData['postal_code'], $addressData['country'], $addressData['is_default'], $addressId]
            );
            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            throw new Exception("Error updating address: " . $e->getMessage());
        }
    }

    public function deleteAddress($addressId) {
        try {
            $this->conn->runQuery("DELETE FROM customer_addresses WHERE id = ?", [$addressId]);
        } catch (Exception $e) {
            throw new Exception("Error deleting address: " . $e->getMessage());
        }
    }
}

class CustomerFavorites {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function getFavorites($customerId) {
        try {
            return $this->conn->runQuery("SELECT * FROM customer_favorites WHERE customer_id = ?", [$customerId]);
        } catch (Exception $e) {
            throw new Exception("Error fetching favorites: " . $e->getMessage());
        }
    }

    public function addFavorite($customerId, $mealId) {
        try {
            $this->conn->runQuery(
                "INSERT INTO customer_favorites (customer_id, meal_id) VALUES (?, ?)",
                [$customerId, $mealId]
            );
        } catch (Exception $e) {
            throw new Exception("Error adding favorite: " . $e->getMessage());
        }
    }

    public function removeFavorite($customerId, $mealId) {
        try {
            $this->conn->runQuery(
                "DELETE FROM customer_favorites WHERE customer_id = ? AND meal_id = ?",
                [$customerId, $mealId]
            );
        } catch (Exception $e) {
            throw new Exception("Error removing favorite: " . $e->getMessage());
        }
    }
}
