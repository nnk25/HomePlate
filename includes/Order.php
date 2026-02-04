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
                throw new Exception("Error fetching orders: " . $e->getMessage());
            }
        }

        public function getAllOrderDetailsByCustomerId($customerId, $status = null) {
            try {
                    return $this->conn->runQuery("SELECT orders.*, 
                    customer_profiles.user_id AS customer_id,
                    customer_profiles.first_name AS customer_name, 
                    cook_profiles.user_id AS cook_id,
                    cook_profiles.first_name AS cook_name,
                    delivery_profiles.user_id AS delivery_agent_id,
                    delivery_profiles.first_name AS delivery_agent_name
                    FROM orders
                    INNER JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id 
                    INNER JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id 
                    LEFT JOIN delivery_profiles ON orders.delivery_agent_id = delivery_profiles.user_id
                    WHERE customer_id = :customer_id AND (:status IS NULL OR orders.order_status = :status)
                    ORDER BY orders.created_at DESC",
                ['customer_id' => $customerId, 'status' => $status]);
            } catch(Exception $e) {
                throw new Exception("Error fetching orders: " . $e->getMessage());
            }
        }

        public function getAllOrders() {
            try {
                return $this->conn->runQuery("SELECT orders.*, 
                customer_profiles.first_name AS customer_name, 
                cook_profiles.first_name AS cook_name, 
                delivery_profiles.first_name AS delivery_agent_name FROM orders
                WHERE 1=1 AND (:status IS NULL OR orders.order_status = :status)
                INNER JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id 
                INNER JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id 
                INNER JOIN delivery_profiles ON orders.delivery_agent_id = delivery_profiles.user_id", []);
            } catch(Exception $e) {
                throw new Exception("Error fetching orders: " . $e->getMessage());
            }
        }
        

        public function getOrdersByChefId($chefId) {
            try {
                return $this->conn->runQuery("SELECT * FROM orders WHERE cook_id = :chef_id", ['chef_id' => $chefId]);
            } catch(Exception $e) {
                throw new Exception("Error fetching orders: " . $e->getMessage());
            }
        }

        public function getOrderByOrderId($orderId) {
            try {
                return $this->conn->runQuery("SELECT * FROM orders WHERE order_number = :order_id", ['order_id' => $orderId]);
            } catch(Exception $e) {
                throw new Exception("Error fetching order: " . $e->getMessage());
            }
        }

        public function getOrdersByFilter($filters) {
            $query = "SELECT * FROM orders WHERE 1=1";
            $params = [];

            if (isset($filters['delivery_agent_id'])) {
                $query .= " AND delivery_agent_id = ?";
                $params[] = $filters['delivery_agent_id'];
            }

            if (isset($filters['cook_id'])) {
                $query .= " AND cook_id = ?";
                $params[] = $filters['cook_id'];
            }

            if (isset($filters['customer_id'])) {
                $query .= " AND customer_id = ?";
                $params[] = $filters['customer_id'];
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
            try {
                return $this->conn->runQuery($query, $params);
            } catch(Exception $e) {
                throw new Exception("Error fetching orders by filter: " . $e->getMessage());
            }
        }

        public function createOrder($orderData) {
            try {
                $this->conn->runQuery("INSERT INTO orders (customer_id, cook_id, order_number, subtotal, delivery_fee, total_amount, delivery_instructions, delivery_address_id, order_type, delivery_method, payment_method) VALUES (:customer_id, :cook_id, :order_number, :subtotal, :delivery_fee ,:total_amount, :delivery_instructions, :delivery_address_id, :order_type, :delivery_method, :payment_method)", $orderData);
                return $this->conn->lastInsertId();
            } catch(Exception $e) {
                throw new Exception("Error creating order: " . $e->getMessage());
            }
        }

        public function getLastId() {
            try {
                return $this->conn->lastInsertId();
            } catch(Exception $e) {
                throw new Exception("Error getting last insert ID: " . $e->getMessage());
            }
        }

        public function createOrderItem($orderItemData) {
            try {
                $this->conn->runQuery("INSERT INTO order_items (order_id, meal_id, quantity, unit_price, subtotal, customization_requests) VALUES (:order_id, :meal_id, :quantity, :unit_price, :subtotal, :customization_requests)", $orderItemData);
            } catch(Exception $e) {
                throw new Exception("Error creating order item: " . $e->getMessage());
            }
        }

        public function getOrderItemsByOrderId($orderId) {
            try {
                return $this->conn->runQuery("SELECT order_items.*, meals.name AS meal_name, meals.price AS meal_price FROM order_items INNER JOIN meals ON meals.id=order_items.meal_id WHERE order_id=?", [$orderId]);
            } catch(Exception $e) {
                throw new Exception("Error selecting order items: ". $e->getMessage());
            }
        }

        public function getOrderItemsByOrderNumber($orderNumber) {
            try {
                return $this->conn->runQuery("SELECT order_items.*, meals.name AS name, meals.price AS price FROM order_items INNER JOIN meals ON meals.id=order_items.meal_id INNER JOIN orders ON orders.id=order_items.order_id WHERE orders.order_number=?", [$orderNumber]);
            } catch(Exception $e) {
                throw new Exception("Error selecting order items: ". $e->getMessage());
            }
        }

        public function getOrderIdByOrderNumber($orderNumber) {
            try {
                return $this->conn->runQuery("SELECT id FROM orders WHERE order_number=?", [$orderNumber]);
            } catch(Exception $e) {
                throw new Exception("Error selecting order ID: ". $e->getMessage());
            }
        }

        public function getOrderItemsByCustomerId(int $customerId) {
            try {
                return $this->conn->runQuery("SELECT * FROM order_items WHERE order_id=?", [$customerId]);
            } catch(Exception $e) {
                throw new Exception("Error selecting order items: ". $e->getMessage());
            }
        }

        public function logOrderStatus($orderId, $status) {
            try {
                $this->conn->runQuery("INSERT INTO order_status_history (order_id, status) VALUES (:order_id, :status)", ['order_id' => $orderId, 'status' => $status]);
            } catch(Exception $e) {
                throw new Exception("Error logging order status: " . $e->getMessage());
            }
        }

        public function updateOrderStatus($orderId, $status) {
            try {
                return $this->conn->runQuery("UPDATE orders SET order_status = :order_status WHERE order_number = :order_id", ['order_status' => $status, 'order_id' => $orderId]);
            } catch(Exception $e) {
                throw new Exception("Error updating order status: " . $e->getMessage());
            }
        }

        public function getOrderById($orderId) {
            try {
                return $this->conn->runQuery("SELECT * FROM orders WHERE id = :order_id", ['order_id' => $orderId]);
            } catch(Exception $e) {
                throw new Exception("Error fetching order: " . $e->getMessage());
            }
        }

        public function deleteOrder($orderId) {
            try {
                $this->conn->runQuery("DELETE FROM orders WHERE id = :order_id", ['order_id' => $orderId]);
            } catch(Exception $e) {
                throw new Exception("Error deleting order: " . $e->getMessage());
            }
        }

        public function fileComplaint($orderNumber, $complaineeId, $complaintAgainst,$complaintAgainstId, $complaintText) {
            try {
                $this->conn->runQuery("INSERT INTO complaints (complainant_id, complaint_against_type, complaint_against_id,order_id,description) VALUES (:complainant_id, :complaint_against_type, :complaint_against_id, :order_id, :description)", [
                    'complainant_id' => $complaineeId,
                    'complaint_against_type' => $complaintAgainst,
                    'complaint_against_id' => $complaintAgainstId,
                    'order_id' => $orderNumber,
                    'description' => $complaintText
                ]);
            } catch(Exception $e) {
                throw new Exception("Error filing complaint: " . $e->getMessage());
            }
        }   
    }