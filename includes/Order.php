<?php
    require_once 'Database.php';
    class Order {
        private $conn;

        public function __construct() {
            $conn = new Database();
        } 

        public function getOrdersByCustomerId($customerId) {
            try {
                $conn->runQuery("SELECT * FROM orders WHERE customer_id = :customer_id", ['customer_id' => $customerId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error fetching orders: " . $e->getMessage()];
            }
        }

        public function getOrdersByChefId($chefId) {
            try {
                $conn->runQuery("SELECT * FROM orders WHERE cook_id = :chef_id", ['chef_id' => $chefId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error fetching orders: " . $e->getMessage()];
            }
        }

        public function createOrder($orderData) {
            try {
                $conn->runQuery("INSERT INTO orders (customer_id, cook_id, subtotal, total_amount, special_instructions) VALUES (:customer_id, :cook_id,:subtotal, :total_amount, :special_instructions)", $orderData);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error creating order: " . $e->getMessage()];
            }
        }

        public function updateOrderStatus($orderId, $status) {
            try {
                $conn->runQuery("UPDATE orders SET status = :status WHERE id = :order_id", ['status' => $status, 'order_id' => $orderId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error updating order status: " . $e->getMessage()];
            }
        }

        public function getOrderById($orderId) {
            try {
                $conn->runQuery("SELECT * FROM orders WHERE id = :order_id", ['order_id' => $orderId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error fetching order: " . $e->getMessage()];
            }
        }

        public function deleteOrder($orderId) {
            try {
                $conn->runQuery("DELETE FROM orders WHERE id = :order_id", ['order_id' => $orderId]);
            } catch(Exception $e) {
                return ["success" => false, "message" => "Error deleting order: " . $e->getMessage()];
            }
        }
    }