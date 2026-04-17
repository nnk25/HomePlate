<?php
require_once __DIR__.'/../Database.php';

class Customer {
    private $conn;
    public function __construct($dbConnection = null) {
        $this->conn = $dbConnection ?: new Database();
    }

    /**
     * Admin list of customers with optional search + pagination.
     *
     * Supported filters: q
     */
    public function getAll(array $filters = [], int $limit = 0, int $offset = 0) {
        try {
            $sql = "SELECT users.*, customer_profiles.*
                FROM users
                INNER JOIN customer_profiles ON users.id = customer_profiles.user_id
                WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (
                    users.email LIKE ?
                    OR users.username LIKE ?
                    OR users.phone LIKE ?
                    OR customer_profiles.first_name LIKE ?
                    OR customer_profiles.last_name LIKE ?
                )";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $sql .= " ORDER BY users.id DESC";

            $limit = (int) $limit;
            $offset = (int) $offset;
            if ($limit > 0) {
                $sql .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
            }

            return $this->conn->runQuery($sql, $params);
        } catch (Exception $e) {
            throw new Exception("Error fetching all customers: " . $e->getMessage());
        }
    }

    public function countAll(array $filters = []): int {
        $sql = "SELECT COUNT(*) AS c
            FROM users
            INNER JOIN customer_profiles ON users.id = customer_profiles.user_id
            WHERE 1=1";
        $params = [];

        $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
        if ($q !== '') {
            $sql .= " AND (
                users.email LIKE ?
                OR users.username LIKE ?
                OR users.phone LIKE ?
                OR customer_profiles.first_name LIKE ?
                OR customer_profiles.last_name LIKE ?
            )";
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $r = $this->conn->runQuery($sql, $params);
        if (!($r['success'] ?? false) || empty($r['data'])) {
            return 0;
        }
        return (int) ($r['data'][0]['c'] ?? 0);
    }

    public function getByCustomerId($id) {
        try {
            $result = $this->conn->runQuery("SELECT * FROM customer_profiles WHERE id = ?" , [$id]);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching customer by customer_id: " . $e->getMessage());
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

    public function banCustomer($id, $banStatus = true) {
        try {
            // Update the is_banned field in users table
            $this->conn->runQuery(
                "UPDATE users SET is_banned = ? WHERE id = ?",
                [$banStatus ? 1 : 0, $id]
            );
            return ['success' => true, 'message' => $banStatus ? 'Customer banned successfully' : 'Customer unbanned successfully'];
        } catch (Exception $e) {
            throw new Exception("Error banning/unbanning customer: " . $e->getMessage());
        }
    }
}

class CustomerAddress {
    private $conn;

    public function __construct() {
        $this->conn = new Database();
    }

    public function getAddresses($id) {
        try {
            return $this->conn->runQuery("SELECT * FROM customer_addresses WHERE customer_id = ?", [$id]);
        } catch (Exception $e) {
            throw new Exception("Error fetching addresses: " . $e->getMessage());
        }
    }

    public function getLastId() {
        try {
            $result = $this->conn->lastInsertId();
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching last address ID: " . $e->getMessage());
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
            return $this->conn->lastInsertId();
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


class CustomerCart {
    private $conn;
    public function __construct() {
        $this->conn = new Database();
    }

    public function getCart($customerId) {
        try {
            return $this->conn->runQuery("SELECT * FROM customer_cart WHERE customer_id = ?", [$customerId]);
        } catch (Exception $e) {
            throw new Exception("Error fetching favorites: " . $e->getMessage());
        }
    }

    public function addToCart($customerId, $mealId, $count=1, $deliverDate = null, $deliverTime = null) {
        try {
            $this->conn->runQuery(
                "INSERT INTO customer_cart (customer_id, meal_id, count, deliver_date, deliver_time) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE count = count + ?, deliver_date = VALUES(deliver_date), deliver_time = VALUES(deliver_time)",
                [$customerId, $mealId, $count, $deliverDate, $deliverTime, $count]
            );
        } catch (Exception $e) {
            throw new Exception("Error adding favorite: " . $e->getMessage());
        }
    }

    public function removeFromCart($customerId, $mealId) {
        try {
            echo "Removing meal ID: $mealId for customer ID: $customerId\n";
            $this->conn->runQuery(
                "DELETE FROM customer_cart WHERE customer_id = ? AND meal_id = ?",
                [$customerId, $mealId]
            );
        } catch (Exception $e) {
            throw new Exception("Error removing favorite: " . $e->getMessage());
        }
    }

    public function clearCart($customerId) {
        try {
            $this->conn->runQuery("DELETE FROM customer_cart WHERE customer_id=?", [$customerId]);
        } catch(Exception $e) {
            throw new Exception("Error deleting from cart". $e->getMessage());
        }
    }
}
