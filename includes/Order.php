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
                INNER JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id 
                INNER JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id 
                LEFT JOIN delivery_profiles ON orders.delivery_agent_id = delivery_profiles.user_id
                WHERE 1=1", []);
            } catch(Exception $e) {
                throw new Exception("Error fetching orders: " . $e->getMessage());
            }
        }

        public function getOrdersRevenueByChefId($chefId, $startDate = null , $endDate = null){
            try {
                $query = "SELECT SUM(subtotal) AS total_earnings FROM orders WHERE cook_id = :chef_id AND order_status IN ('delivered') AND created_at >= :start_date AND created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)";
                $params = ['chef_id' => $chefId, 'start_date' => $startDate, 'end_date' => $endDate];
                return $this->conn->runQuery($query, $params);
            } catch(Exception $e) {
                throw new Exception("Error fetching orders revenue: " . $e->getMessage());
            }
        }

        public function getOrdersCountByChefId($chefId, $startDate = null, $endDate = null) {
            try {
                $query = "SELECT COUNT(*) AS total_orders FROM orders WHERE cook_id = :chef_id AND order_status IN ('delivered') AND created_at >= :start_date AND created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)";
                $params = ['chef_id' => $chefId, 'start_date' => $startDate, 'end_date' => $endDate];
                return $this->conn->runQuery($query, $params);
            } catch(Exception $e) {
                throw new Exception("Error fetching orders count: " . $e->getMessage());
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
                $this->conn->runQuery("INSERT INTO orders (customer_id, cook_id, order_number, subtotal, delivery_fee, total_amount, delivery_instructions, delivery_address_id, order_type, delivery_method, payment_method) VALUES (:customer_id, :cook_id, :order_number, :subtotal, :delivery_fee, :total_amount, :delivery_instructions, :delivery_address_id, :order_type, :delivery_method, :payment_method)", $orderData);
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
                $this->conn->runQuery("INSERT INTO order_items (order_id, meal_id, quantity, unit_price, subtotal, customization_requests, deliver_date, deliver_time) VALUES (:order_id, :meal_id, :quantity, :unit_price, :subtotal, :customization_requests, :deliver_date, :deliver_time)", $orderItemData);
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

        public function getScheduledOrderItemsByOrderId($orderId , $todayDate, $currentTime) {
            try {
                return $this->conn->runQuery("SELECT order_items.*, meals.name AS meal_name, meals.price AS meal_price FROM order_items INNER JOIN meals ON meals.id=order_items.meal_id WHERE order_id=? AND deliver_date = ? AND deliver_time > ?", [$orderId, $todayDate, $currentTime]);
            } catch(Exception $e) {
                throw new Exception("Error selecting scheduled order items: ". $e->getMessage());

            }
        }

        public function getScheduledOrderItemsByOrderIdAndStatus($orderId, $todayDate, $currentTime, $status) {
            try {
                return $this->conn->runQuery(
                    "SELECT order_items.*, meals.name AS meal_name, meals.price AS meal_price
                     FROM order_items
                     INNER JOIN meals ON meals.id = order_items.meal_id
                     WHERE order_id = ?
                       AND deliver_date = ?
                       AND deliver_time > ?
                       AND COALESCE(order_item_status, 'pending') = ?",
                    [$orderId, $todayDate, $currentTime, $status]
                );
            } catch(Exception $e) {
                throw new Exception("Error selecting scheduled order items by status: " . $e->getMessage());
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
                return $this->conn->runQuery("UPDATE orders SET order_status = :order_status WHERE id = :order_id", ['order_status' => $status, 'order_id' => $orderId]);
            } catch(Exception $e) {
                throw new Exception("Error updating order status: " . $e->getMessage());
            }
        }

        public function updateOrderItemsStatusByOrderId($orderId, $status) {
            try {
                return $this->conn->runQuery(
                    "UPDATE order_items SET order_item_status = :order_item_status WHERE order_id = :order_id",
                    ['order_item_status' => $status, 'order_id' => $orderId]
                );
            } catch(Exception $e) {
                throw new Exception("Error updating order item statuses by order: " . $e->getMessage());
            }
        }

        public function updateScheduledOrderItemsStatusBySlot($orderId, $deliverDate, $deliverTime, $fromStatus, $toStatus) {
            try {
                return $this->conn->runQuery(
                    "UPDATE order_items
                     SET order_item_status = :to_status
                     WHERE order_id = :order_id
                       AND deliver_date = :deliver_date
                       AND deliver_time = :deliver_time
                       AND COALESCE(order_item_status, 'pending') = :from_status",
                    [
                        'to_status' => $toStatus,
                        'order_id' => $orderId,
                        'deliver_date' => $deliverDate,
                        'deliver_time' => $deliverTime,
                        'from_status' => $fromStatus
                    ]
                );
            } catch(Exception $e) {
                throw new Exception("Error updating scheduled order item statuses: " . $e->getMessage());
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

        public function getOrderDetailsById($orderId) {
            try {
                // Get main order details with joined user data
                $orderQuery = "SELECT 
                    o.*,
                    cp.first_name AS customer_first_name,
                    cp.last_name AS customer_last_name,
                    cu.email AS customer_email,
                    cu.phone AS customer_phone,
                    ca.address_line1,
                    ca.address_line2,
                    ca.city,
                    ca.state,
                    ca.postal_code,
                    ckp.business_name AS cook_business_name,
                    ckp.first_name AS cook_first_name,
                    ckp.last_name AS cook_last_name,
                    ck.email AS cook_email,
                    ck.phone AS cook_phone,
                    dp.first_name AS delivery_first_name,
                    dp.last_name AS delivery_last_name,
                    du.phone AS delivery_phone
                FROM orders o
                INNER JOIN customer_profiles cp ON o.customer_id = cp.user_id
                INNER JOIN users cu ON cp.user_id = cu.id
                INNER JOIN customer_addresses ca ON o.delivery_address_id = ca.id
                INNER JOIN cook_profiles ckp ON o.cook_id = ckp.user_id
                INNER JOIN users ck ON ckp.user_id = ck.id
                LEFT JOIN delivery_profiles dp ON o.delivery_agent_id = dp.user_id
                LEFT JOIN users du ON dp.user_id = du.id
                WHERE o.id = :order_id";
                
                $orderResult = $this->conn->runQuery($orderQuery, ['order_id' => $orderId]);
                
                if (!$orderResult['success'] || empty($orderResult['data'])) {
                    return ['success' => false, 'message' => 'Order not found'];
                }
                
                $order = $orderResult['data'][0];
                
                // Get order items
                $itemsResult = $this->getOrderItemsByOrderId($orderId);
                $order['items'] = $itemsResult['success'] ? $itemsResult['data'] : [];
                
                // Get order status history
                $historyQuery = "SELECT status, notes, created_at 
                                FROM order_status_history 
                                WHERE order_id = :order_id 
                                ORDER BY created_at ASC";
                $historyResult = $this->conn->runQuery($historyQuery, ['order_id' => $orderId]);
                $order['status_history'] = $historyResult['success'] ? $historyResult['data'] : [];
                
                return ['success' => true, 'data' => $order];
                
            } catch(Exception $e) {
                return ['success' => false, 'message' => 'Error fetching order details: ' . $e->getMessage()];
            }
        }

        public function cancelOrder($orderId) {

            try {
                $this->conn->runQuery("UPDATE orders SET order_status = 'cancelled' WHERE id = :order_id", ['order_id' => $orderId]);
            } catch(Exception $e) {
                throw new Exception("Error cancelling order: " . $e->getMessage());
            }
        }

        public function countActiveDeliveriesForAgent(int $agentUserId): int {
            $r = $this->conn->runQuery(
                "SELECT COUNT(*) AS c FROM orders WHERE delivery_agent_id = ? AND order_status IN ('ready','picked_up')",
                [$agentUserId]
            );
            if (!$r['success'] || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
        }

        /**
         * Delivery agent actions: accept, pickup, complete, cancel.
         * Uses order_number as public identifier (matches existing driver UI).
         */
        public function performDeliveryAgentAction(int $agentUserId, string $orderNumber, string $action): array {
            $action = strtolower(trim($action));
            $allowed = ['accept', 'pickup', 'complete', 'cancel'];
            if (!in_array($action, $allowed, true)) {
                return ['success' => false, 'message' => 'Invalid action'];
            }

            $orderRes = $this->conn->runQuery(
                "SELECT id, order_number, order_status, delivery_fee, delivery_agent_id FROM orders WHERE order_number = ? LIMIT 1",
                [$orderNumber]
            );
            if (!$orderRes['success'] || empty($orderRes['data'])) {
                return ['success' => false, 'message' => 'Order not found'];
            }
            $order = $orderRes['data'][0];
            $orderPk = (int) $order['id'];
            $status = $order['order_status'];
            $rawAgent = $order['delivery_agent_id'] ?? null;
            $assigned = ($rawAgent !== null && $rawAgent !== '') ? (int) $rawAgent : null;

            $this->conn->beginTransaction();
            try {
                if ($action === 'accept') {
                    if ($this->countActiveDeliveriesForAgent($agentUserId) > 0) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'You already have an active delivery. Complete it before accepting another.'];
                    }
                    if ($assigned !== null) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Order is already assigned to another driver'];
                    }
                    $poolStatuses = ['pending', 'confirmed', 'preparing', 'ready'];
                    if (!in_array($status, $poolStatuses, true)) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Order is not available to accept'];
                    }
                    $upd = $this->conn->runQuery(
                        "UPDATE orders SET order_status = 'ready', delivery_agent_id = ?, updated_at = NOW()
                         WHERE order_number = ? AND delivery_agent_id IS NULL",
                        [$agentUserId, $orderNumber]
                    );
                    if (($upd['rowCount'] ?? 0) < 1) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Order not found or already assigned'];
                    }
                    $newStatus = 'ready';
                    $notes = 'Driver accepted the delivery';
                } elseif ($action === 'pickup') {
                    if ($assigned !== $agentUserId) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'This order is not assigned to you'];
                    }
                    if ($status !== 'ready') {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Order must be ready before pickup'];
                    }
                    $upd = $this->conn->runQuery(
                        "UPDATE orders SET order_status = 'picked_up', updated_at = NOW()
                         WHERE order_number = ? AND delivery_agent_id = ? AND order_status = 'ready'",
                        [$orderNumber, $agentUserId]
                    );
                    if (($upd['rowCount'] ?? 0) < 1) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Could not update order status'];
                    }
                    $newStatus = 'picked_up';
                    $notes = 'Order picked up from restaurant';
                } elseif ($action === 'complete') {
                    if ($assigned !== $agentUserId) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'This order is not assigned to you'];
                    }
                    if ($status !== 'picked_up') {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Order must be picked up before completion'];
                    }
                    $upd = $this->conn->runQuery(
                        "UPDATE orders SET order_status = 'delivered', actual_delivery_time = NOW(), updated_at = NOW()
                         WHERE order_number = ? AND delivery_agent_id = ? AND order_status = 'picked_up'",
                        [$orderNumber, $agentUserId]
                    );
                    if (($upd['rowCount'] ?? 0) < 1) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Could not complete delivery'];
                    }
                    $deliveryFee = $order['delivery_fee'] ?? 0;
                    $this->conn->runQuery(
                        "UPDATE delivery_profiles SET total_deliveries = total_deliveries + 1,
                            account_balance = account_balance + ? WHERE user_id = ?",
                        [$deliveryFee, $agentUserId]
                    );
                    $newStatus = 'delivered';
                    $notes = 'Delivery completed by driver';
                } else { // cancel
                    if ($assigned !== $agentUserId) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'This order is not assigned to you'];
                    }
                    $upd = $this->conn->runQuery(
                        "UPDATE orders SET order_status = 'pending', delivery_agent_id = NULL, updated_at = NOW()
                         WHERE order_number = ? AND delivery_agent_id = ?",
                        [$orderNumber, $agentUserId]
                    );
                    if (($upd['rowCount'] ?? 0) < 1) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Could not cancel assignment'];
                    }
                    $newStatus = 'pending';
                    $notes = 'Driver released the order';
                }

                $this->conn->runQuery(
                    "INSERT INTO order_status_history (order_id, status, notes, created_at) VALUES (?, ?, ?, NOW())",
                    [$orderPk, $newStatus, $notes]
                );

                $this->conn->commit();
                return ['success' => true, 'message' => 'OK', 'new_status' => $newStatus];
            } catch (Exception $e) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }
        
    }