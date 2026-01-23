<?php
    require_once 'Database.php';
    class Order {
        private $conn;

        public function __construct() {
            $this->conn = new Database();
        } 

        public function getOrdersByCustomerId($customerId) {
            try {
                return $this->conn->runQuery("SELECT * FROM orders WHERE customer_id = :customer_id", ['customer_id' => $customerId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error fetching orders: " . $e->getMessage()];
            }
        }


        public function getAllOrders() {
            try {
                return $this->conn->runQuery("SELECT orders.*, 
                customer_profiles.first_name AS customer_name, 
                cook_profiles.first_name AS cook_name, 
                delivery_profiles.first_name AS delivery_agent_name FROM orders 
                INNER JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id 
                INNER JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id 
                INNER JOIN delivery_profiles ON orders.delivery_agent_id = delivery_profiles.user_id", []);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error fetching orders: " . $e->getMessage()];
            }
        }

        public function getOrdersByChefId($chefId) {
            try {
                return $this->conn->runQuery("SELECT * FROM orders WHERE cook_id = :chef_id", ['chef_id' => $chefId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error fetching orders: " . $e->getMessage()];
            }
        }

        public function getOrdersByFilter($filters) {
            $query = "SELECT * FROM orders WHERE 1=1";
            $params = [];

            if (isset($filters['delivery_agent_id'])) {
                $query .= " AND delivery_agent_id = ?";
                $params[] = $filters['delivery_agent_id'];
            }
            if (isset($filters['delivery_address_id'])) {
                $query .= " AND delivery_address_id <= ?";
                $params[] = $filters['delivery_address_id'];
            }
            if (isset($filters['order_status'])) {
                $query .= " AND order_status = ?";
                $params[] = $filters['order_status'];
            }

            if (isset($filters['is_paid'])) {
                $query .= " AND is_paid = ?";
                $params[] = $filters['is_paid'];
            }

            if (isset($filters['order_number'])) {
                $query .= " AND order_number=?";
                $params[] = $filters["order_number"];
            }

            if (isset($filters['sortBy'])) {
                if ($filters['sortBy'] == 'price_asc') {
                    $query .= " ORDER BY price ASC";
                } elseif ($filters['sortBy'] == 'price_desc') {
                    $query .= " ORDER BY price DESC";
                } elseif ($filters['sortBy'] == 'popularity') {
                    $query .= " ORDER BY total_orders DESC";
                } elseif($filters['sortBy'] == 'newest') {
                    $query .= " ORDER BY created_at DESC";
                }
            }

            if(isset($filters["limit"])) {
                $query .= " LIMIT ".$filters["limit"];
            }
            $result = $this->conn->runQuery($query, $params);
            return $result;
        }

        public function createOrder($orderData) {
            try {
                $this->conn->runQuery("INSERT INTO orders (customer_id, cook_id, order_number, subtotal, total_amount, special_instructions, delivery_address_id, order_type, delivery_method, payment_method) VALUES (:customer_id, :cook_id, :order_number, :subtotal, :total_amount, :special_instructions, :delivery_address_id, :order_type, :delivery_method, :payment_method)", $orderData);
                return $this->conn->lastInsertId();
            } catch(Exception $e) {
                throw new Exception("Error creating order: " . $e->getMessage());
            }
        }

        public function getLastId() {
            try {
                $this->conn->lastInsertId();
            } catch(Exception $e) {
                throw new Exception("Error getting last insert ID: " . $e->getMessage());
            }
        }

        public function createOrderItem($orderItemData) {
            try {
                $this->conn->runQuery("INSERT INTO order_items (order_id, meal_id, quantity, unit_price, subtotal) VALUES (:order_id, :meal_id, :quantity, :unit_price, :subtotal)", $orderItemData);
            } catch(Exception $e) {
                throw new Exception("Error creating order item: " . $e->getMessage());
            }
        }

        public function getOrderItemsByOrderId(int $orderId) {
            try {
                return $this->conn->runQuery("SELECT * FROM order_items WHERE order_id=?", [$orderId]);
            } catch(Exception $e) {
                throw new Exception("Error selecting order items: ". $e->getMessage());
            }
        }

        public function getOrderItemsByCustomerId(int $customerId) {
            try {
                return $this->conn->runQuery("SELECT * FROM order_items WHERE order_id=?", [$customerId]);
            } catch(Exception $e) {
                throw new Exception("Error selecting order items: ". $e->getMessage());
            }
        }

        public function updateOrderStatus($orderId, $status) {
            try {
                return $this->conn->runQuery("UPDATE orders SET order_status = :order_status WHERE id = :order_id", ['order_status' => $status, 'order_id' => $orderId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error updating order status: " . $e->getMessage()];
            }
        }

        public function getOrderById($orderId) {
            try {
                return $this->conn->runQuery("SELECT * FROM orders WHERE id = :order_id", ['order_id' => $orderId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error fetching order: " . $e->getMessage()];
            }
        }

        public function deleteOrder($orderId) {
            try {
                $this->conn->runQuery("DELETE FROM orders WHERE id = :order_id", ['order_id' => $orderId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error deleting order: " . $e->getMessage()];
            }
        }
    }