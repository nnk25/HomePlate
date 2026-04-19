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

        /**
         * Admin orders list with optional filters and pagination.
         *
         * Supported filters: q, order_status, is_paid, from, to
         */
        public function getAllOrders(array $filters = [], int $limit = 0, int $offset = 0) {
            try {
                $sql = "SELECT orders.*,
                    customer_profiles.first_name AS customer_name,
                    cook_profiles.first_name AS cook_name,
                    delivery_profiles.first_name AS delivery_agent_name
                FROM orders
                INNER JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
                INNER JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id
                LEFT JOIN delivery_profiles ON orders.delivery_agent_id = delivery_profiles.user_id
                WHERE 1=1";
                $params = [];

                $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
                if ($q !== '') {
                    $sql .= " AND (
                        orders.order_number LIKE ?
                        OR customer_profiles.first_name LIKE ?
                        OR customer_profiles.last_name LIKE ?
                        OR cook_profiles.first_name LIKE ?
                        OR cook_profiles.last_name LIKE ?
                    )";
                    $like = '%' . $q . '%';
                    $params[] = $like;
                    $params[] = $like;
                    $params[] = $like;
                    $params[] = $like;
                    $params[] = $like;
                }

                $status = isset($filters['order_status']) ? trim((string) $filters['order_status']) : '';
                if ($status !== '') {
                    $sql .= " AND orders.order_status = ?";
                    $params[] = $status;
                }

                if (isset($filters['is_paid']) && ($filters['is_paid'] === '0' || $filters['is_paid'] === '1' || is_numeric($filters['is_paid']))) {
                    $sql .= " AND orders.is_paid = ?";
                    $params[] = (int) $filters['is_paid'];
                }

                $from = isset($filters['from']) ? trim((string) $filters['from']) : '';
                if ($from !== '') {
                    $sql .= " AND DATE(orders.created_at) >= ?";
                    $params[] = $from;
                }
                $to = isset($filters['to']) ? trim((string) $filters['to']) : '';
                if ($to !== '') {
                    $sql .= " AND DATE(orders.created_at) <= ?";
                    $params[] = $to;
                }

                $sql .= " ORDER BY orders.created_at DESC";

                $limit = (int) $limit;
                $offset = (int) $offset;
                if ($limit > 0) {
                    $sql .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
                }

                return $this->conn->runQuery($sql, $params);
            } catch(Exception $e) {
                throw new Exception("Error fetching orders: " . $e->getMessage());
            }
        }

        public function countAllOrders(array $filters = []): int {
            $sql = "SELECT COUNT(*) AS c
                FROM orders
                INNER JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
                INNER JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id
                LEFT JOIN delivery_profiles ON orders.delivery_agent_id = delivery_profiles.user_id
                WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (
                    orders.order_number LIKE ?
                    OR customer_profiles.first_name LIKE ?
                    OR customer_profiles.last_name LIKE ?
                    OR cook_profiles.first_name LIKE ?
                    OR cook_profiles.last_name LIKE ?
                )";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $status = isset($filters['order_status']) ? trim((string) $filters['order_status']) : '';
            if ($status !== '') {
                $sql .= " AND orders.order_status = ?";
                $params[] = $status;
            }

            if (isset($filters['is_paid']) && ($filters['is_paid'] === '0' || $filters['is_paid'] === '1' || is_numeric($filters['is_paid']))) {
                $sql .= " AND orders.is_paid = ?";
                $params[] = (int) $filters['is_paid'];
            }

            $from = isset($filters['from']) ? trim((string) $filters['from']) : '';
            if ($from !== '') {
                $sql .= " AND DATE(orders.created_at) >= ?";
                $params[] = $from;
            }
            $to = isset($filters['to']) ? trim((string) $filters['to']) : '';
            if ($to !== '') {
                $sql .= " AND DATE(orders.created_at) <= ?";
                $params[] = $to;
            }

            $r = $this->conn->runQuery($sql, $params);
            if (!($r['success'] ?? false) || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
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
                $isPaid = isset($orderData['payment_method']) && $orderData['payment_method'] === 'card' ? 1 : 0;
                $result = $this->conn->runQuery("INSERT INTO orders (customer_id, cook_id, order_number, subtotal, delivery_fee, total_amount, delivery_instructions, delivery_address_id, deliver_date, deliver_time, order_type, delivery_method, payment_method, is_paid) VALUES (:customer_id, :cook_id, :order_number, :subtotal, :delivery_fee, :total_amount, :delivery_instructions, :delivery_address_id, :deliver_date, :deliver_time, :order_type, :delivery_method, :payment_method, :is_paid)", array_merge($orderData, ['is_paid' => $isPaid]));
                $this->conn->runQuery("UPDATE cook_profiles SET total_orders = total_orders + 1 WHERE user_id = :cook_id", ['cook_id' => $orderData['cook_id']]);
                //send notif to chef
                    require_once __DIR__ . '/Notification.php';
                    $notif = new Notification($this->conn);
                    $title = "New Order Received: {$orderData['order_number']}";
                    $message = "You have received a new order with order number {$orderData['order_number']}. Please check your dashboard for details.";
                    $notif->create((int)$orderData['cook_id'], 'chef', $title, $message, null);
                return $result['lastInsertId'];
            } catch(Exception $e) {
                throw new Exception("Error creating order: " . $e->getMessage());
            }
        }

        public function updateOrder($orderId, $orderData) {
            try {
                $setClause = [];
                $params = ['order_id' => $orderId];
                foreach ($orderData as $key => $value) {
                    $setClause[] = "$key = :$key";
                    $params[$key] = $value;
                }
                $setClauseStr = implode(", ", $setClause);
                return $this->conn->runQuery("UPDATE orders SET $setClauseStr WHERE id = :order_id", $params);
            } catch(Exception $e) {
                throw new Exception("Error updating order: " . $e->getMessage());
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

        public function getDeliveredOrderResultsByCookId($cook_id){
            try{
                return $this->conn->runQuery("SELECT order_number, customer_id, delivery_agent_id FROM orders WHERE cook_id = ? AND order_status = 'delivered' ORDER BY id DESC", [$cook_id]);
            } catch(Exception $e) {
                throw new Exception("Error fetching delivered orders: " . $e->getMessage());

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
                return $this->conn->runQuery(
                    "SELECT order_items.*, meals.name AS meal_name, meals.price AS meal_price,
                            orders.deliver_date AS order_deliver_date,
                            orders.deliver_time AS order_deliver_time
                     FROM order_items
                     INNER JOIN meals ON meals.id = order_items.meal_id
                     INNER JOIN orders ON orders.id = order_items.order_id
                     WHERE order_items.order_id = ?
                       AND orders.deliver_date = ?
                       AND orders.deliver_time > ?
                       AND orders.order_type = 'scheduled'",
                    [$orderId, $todayDate, $currentTime]
                );
            } catch(Exception $e) {
                throw new Exception("Error selecting scheduled order items: ". $e->getMessage());

            }
        }

        public function getScheduledOrderItemsByOrderIdAndStatus($orderId, $todayDate, $currentTime, $status) {
            try {
                return $this->conn->runQuery(
                    "SELECT order_items.*, meals.name AS meal_name, meals.price AS meal_price,
                            orders.deliver_date AS order_deliver_date,
                            orders.deliver_time AS order_deliver_time
                     FROM order_items
                     INNER JOIN meals ON meals.id = order_items.meal_id
                     INNER JOIN orders ON orders.id = order_items.order_id
                     WHERE order_items.order_id = ?
                       AND orders.deliver_date = ?
                       AND orders.deliver_time > ?
                       AND orders.order_type = 'scheduled'
                       AND COALESCE(order_items.order_item_status, orders.order_status, 'pending') = ?",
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
                $res = $this->conn->runQuery("UPDATE orders SET order_status = :order_status WHERE id = :order_id", ['order_status' => $status, 'order_id' => $orderId]);

                if (($res['success'] ?? false)) {
                    try {
                        $orderRes = $this->getOrderById($orderId);
                        if (($orderRes['success'] ?? false) && !empty($orderRes['data'])) {
                            $order = $orderRes['data'][0];
                            require_once __DIR__ . '/Notification.php';
                            $notif = new Notification($this->conn);
                            $orderNumber = $order['order_number'] ?? $orderId;
                            $title = "Order {$orderNumber} status updated";
                            $message = "Order {$orderNumber} status changed to {$status}.";

                            if (!empty($order['customer_id'])) {
                                $notif->create((int)$order['customer_id'], 'customer',  $title, $message, (int)$order['id']);
                            }

                            // if (!empty($order['cook_id'])) {
                            //     $notif->create((int)$order['cook_id'], 'chef', 'order_update', $title, $message, (int)$order['id']);
                            // }

                            // if (!empty($order['delivery_agent_id'])) {
                            //     $notif->create((int)$order['delivery_agent_id'], 'driver', 'order_update', $title, $message, (int)$order['id']);
                            // }
                        }
                    } catch (Exception $e) {
                        error_log('Notification error on updateOrderStatus: ' . $e->getMessage());
                    }
                }

                return $res;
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
                                         INNER JOIN orders ON orders.id = order_items.order_id
                                         SET order_items.order_item_status = :to_status
                                         WHERE order_items.order_id = :order_id
                                             AND orders.deliver_date = :deliver_date
                                             AND orders.deliver_time = :deliver_time
                                             AND orders.order_type = 'scheduled'
                                             AND COALESCE(order_items.order_item_status, orders.order_status, 'pending') = :from_status",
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
                $this->conn->runQuery("INSERT INTO complaints (complainant_id, complaint_against_type, complaint_against_id,order_id, description, status) VALUES (:complainant_id, :complaint_against_type, :complaint_against_id, :order_id, :description, :status)", [
                    'complainant_id' => $complaineeId,
                    'complaint_against_type' => $complaintAgainst,
                    'complaint_against_id' => $complaintAgainstId,
                    'order_id' => $orderNumber,
                    'description' => $complaintText,
                    'status' => 'open'
                ]);

                if(!in_array($complaintAgainst, ['chef', 'driver', 'customer','admin'], true)) {
                    return;
                }
                require_once __DIR__ . '/Notification.php';
                $notif = new Notification($this->conn);
                $title = "New Complaint Filed for Order {$orderNumber}";
                $message = "A new complaint has been filed regarding order {$orderNumber}.";
                if (!empty($complaintAgainstId) && in_array($complaintAgainst, ['chef', 'driver', 'customer', 'admin'], true)) {
                    $targetRole = $complaintAgainst;
                    $notif->create((int)$complaintAgainstId, $targetRole, $title, $message, null);
                }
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
                LEFT JOIN customer_addresses ca ON o.delivery_address_id = ca.id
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
                    $onlineRes = $this->conn->runQuery(
                        "SELECT is_online FROM delivery_profiles WHERE user_id = ? LIMIT 1",
                        [$agentUserId]
                    );
                    $isOnline = !empty($onlineRes['data']) ? (int) ($onlineRes['data'][0]['is_online'] ?? 0) : 0;
                    if ($isOnline !== 1) {
                        $this->conn->rollBack();
                        return ['success' => false, 'message' => 'Set your status to online before accepting orders'];
                    }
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

        public function getDriverDashboardOrders(int $agentUserId): array {
            $instrExpr = "COALESCE(orders.delivery_instructions, '')";
            $activeSql = "SELECT 
                orders.id,
                orders.order_number,
                orders.order_status AS status,
                orders.subtotal,
                orders.delivery_fee,
                orders.total_amount,
                $instrExpr AS special_instructions,
                orders.created_at,
                orders.delivery_agent_id,
                cook_profiles.business_name,
                customer_profiles.first_name AS customer_first_name,
                customer_profiles.last_name AS customer_last_name,
                users.phone AS cook_phone,
                customer_addresses.address_line1,
                customer_addresses.address_line2,
                customer_addresses.city,
                customer_addresses.state,
                GROUP_CONCAT(CONCAT(order_items.quantity, 'x ', meals.name) SEPARATOR '<br>') AS items
            FROM orders 
            LEFT JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id
            LEFT JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
            LEFT JOIN users ON cook_profiles.user_id = users.id
            LEFT JOIN customer_addresses ON orders.delivery_address_id = customer_addresses.id
            LEFT JOIN order_items ON orders.id = order_items.order_id
            LEFT JOIN meals ON order_items.meal_id = meals.id
            WHERE orders.order_status IN ('pending', 'confirmed', 'preparing', 'ready', 'picked_up')
              AND (
                orders.delivery_agent_id = ?
                OR (
                  orders.delivery_agent_id IS NULL
                  AND EXISTS (SELECT 1 FROM delivery_profiles dp WHERE dp.user_id = ? AND dp.is_online = 1)
                )
                AND orders.delivery_method = 'delivery'
              )
            GROUP BY orders.id
            ORDER BY orders.created_at DESC";

            $completedSql = "SELECT 
                orders.id,
                orders.order_number,
                orders.order_status AS status,
                orders.subtotal,
                orders.delivery_fee,
                orders.total_amount,
                orders.created_at,
                orders.actual_delivery_time,
                cook_profiles.business_name,
                customer_profiles.first_name AS customer_first_name,
                customer_profiles.last_name AS customer_last_name,
                GROUP_CONCAT(CONCAT(order_items.quantity, 'x ', meals.name) SEPARATOR '<br>') AS items
            FROM orders 
            LEFT JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id
            LEFT JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
            LEFT JOIN order_items ON orders.id = order_items.order_id
            LEFT JOIN meals ON order_items.meal_id = meals.id
            WHERE orders.order_status IN ('delivered', 'cancelled')
              AND orders.delivery_agent_id = ?
            GROUP BY orders.id
            ORDER BY orders.created_at DESC";

            try {
                $activeResult = $this->conn->runQuery($activeSql, [$agentUserId, $agentUserId]);
                $completedResult = $this->conn->runQuery($completedSql, [$agentUserId]);
                $onlineRes = $this->conn->runQuery('SELECT is_online FROM delivery_profiles WHERE user_id = ? LIMIT 1', [$agentUserId]);
                return [
                    'success' => true,
                    'data' => [
                        'active' => $activeResult['success'] ? $activeResult['data'] : [],
                        'completed' => $completedResult['success'] ? $completedResult['data'] : [],
                        'is_online' => !empty($onlineRes['data'][0]['is_online']),
                    ],
                ];
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function getDriverOrderEvents(int $agentUserId, string $since = ''): array {
            try {
                if ($since === '') {
                    $res = $this->conn->runQuery(
                        "SELECT MAX(o.updated_at) AS max_updated FROM orders o
                         WHERE o.order_status IN ('pending','confirmed','preparing','ready','picked_up')
                           AND (
                             o.delivery_agent_id = ?
                             OR (
                               o.delivery_agent_id IS NULL
                               AND EXISTS (SELECT 1 FROM delivery_profiles dp WHERE dp.user_id = ? AND dp.is_online = 1)
                             )
                           )",
                        [$agentUserId, $agentUserId]
                    );
                    $max = ($res['success'] && !empty($res['data'])) ? ($res['data'][0]['max_updated'] ?? null) : null;
                    return ['success' => true, 'data' => ['max_updated_at' => $max, 'changes' => []]];
                }

                $res = $this->conn->runQuery(
                    "SELECT o.order_number, o.order_status, o.updated_at, o.delivery_agent_id
                     FROM orders o
                     WHERE o.updated_at > ?
                       AND o.order_status IN ('pending','confirmed','preparing','ready','picked_up','delivered','cancelled')
                       AND (
                         o.delivery_agent_id = ?
                         OR (
                           o.delivery_agent_id IS NULL
                           AND EXISTS (SELECT 1 FROM delivery_profiles dp WHERE dp.user_id = ? AND dp.is_online = 1)
                         )
                       )
                     ORDER BY o.updated_at DESC
                     LIMIT 50",
                    [$since, $agentUserId, $agentUserId]
                );
                return ['success' => true, 'data' => ['changes' => $res['success'] ? $res['data'] : []]];
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function getDriverOrderDetails(int $agentUserId, string $orderNumber, bool $mustBeAssigned = false): array {
            try {
                $orderResult = $this->conn->runQuery(
                    "SELECT 
                        orders.id,
                        orders.order_number,
                        orders.order_status,
                        orders.delivery_agent_id,
                        orders.delivery_fee,
                        orders.total_amount,
                        orders.delivery_instructions,
                        orders.created_at,
                        orders.actual_delivery_time,
                        cook_profiles.business_name,
                        customer_profiles.first_name as customer_first_name,
                        customer_profiles.last_name as customer_last_name,
                        users.phone as customer_phone,
                        customer_addresses.address_line1,
                        customer_addresses.address_line2,
                        customer_addresses.city,
                        customer_addresses.state,
                        customer_addresses.postal_code
                    FROM orders 
                    LEFT JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id
                    LEFT JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
                    LEFT JOIN users ON customer_profiles.user_id = users.id
                    LEFT JOIN customer_addresses ON orders.delivery_address_id = customer_addresses.id
                    WHERE orders.order_number = ?
                    LIMIT 1",
                    [$orderNumber]
                );
                if (!$orderResult['success'] || empty($orderResult['data'])) {
                    return ['success' => false, 'message' => 'Order not found'];
                }
                $order = $orderResult['data'][0];
                $assigned = isset($order['delivery_agent_id']) && $order['delivery_agent_id'] !== '' && $order['delivery_agent_id'] !== null
                    ? (int) $order['delivery_agent_id'] : null;
                if ($mustBeAssigned && $assigned !== $agentUserId) {
                    return ['success' => false, 'message' => 'Forbidden'];
                }
                $itemsResult = $this->conn->runQuery(
                    "SELECT order_items.quantity, meals.name as meal_name, order_items.unit_price
                     FROM order_items
                     LEFT JOIN meals ON order_items.meal_id = meals.id
                     WHERE order_items.order_id = ?",
                    [$order['id']]
                );
                $order['items'] = $itemsResult['success'] ? $itemsResult['data'] : [];
                $order['customer_name'] = trim(($order['customer_first_name'] ?? '') . ' ' . ($order['customer_last_name'] ?? ''));
                $address = trim(($order['address_line1'] ?? '') . ' ' . ($order['address_line2'] ?? ''));
                $order['full_address'] = trim($address . ', ' . ($order['city'] ?? '') . ', ' . ($order['state'] ?? '') . ' ' . ($order['postal_code'] ?? ''));
                return ['success' => true, 'data' => $order];
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function getDriverDeliveriesWithStats(int $agentUserId): array {
            try {
                $res = $this->conn->runQuery(
                    "SELECT 
                        o.id, o.order_number, o.order_status, o.delivery_fee, o.created_at, o.actual_delivery_time, o.updated_at,
                        cp.first_name, cp.last_name,
                        ca.address_line1, ca.address_line2, ca.city, ca.state, ca.postal_code,
                        cook.business_name
                     FROM orders o
                     INNER JOIN customer_profiles cp ON o.customer_id = cp.user_id
                     LEFT JOIN customer_addresses ca ON o.delivery_address_id = ca.id
                     LEFT JOIN cook_profiles cook ON o.cook_id = cook.user_id
                     WHERE o.delivery_agent_id = ?
                     ORDER BY o.created_at DESC",
                    [$agentUserId]
                );
                $deliveries = $res['success'] ? $res['data'] : [];
                $active = 0;
                $completedToday = 0;
                $earningsToday = 0.0;
                $today = date('Y-m-d');
                foreach ($deliveries as &$d) {
                    $s = $d['order_status'];
                    if (in_array($s, ['pending','confirmed','ready','picked_up','preparing'], true)) {
                        $active++;
                    }
                    if ($s === 'delivered') {
                        $deliveryDate = $d['actual_delivery_time'] ? date('Y-m-d', strtotime($d['actual_delivery_time'])) : date('Y-m-d', strtotime($d['updated_at']));
                        if ($deliveryDate === $today) {
                            $completedToday++;
                            $earningsToday += (float) ($d['delivery_fee'] ?? 0);
                        }
                    }
                }
                return ['success' => true, 'data' => [
                    'deliveries' => $deliveries,
                    'stats' => ['active_count' => $active, 'completed_today' => $completedToday, 'earnings_today' => $earningsToday],
                ]];
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function isActiveDeliveryForDriver(int $agentUserId, string $orderNumber): array {
            try {
                $result = $this->conn->runQuery(
                    "SELECT order_status, delivery_agent_id FROM orders WHERE order_number = ? LIMIT 1",
                    [$orderNumber]
                );
                if (!$result['success'] || empty($result['data'])) {
                    return ['success' => false, 'message' => 'Order not found'];
                }
                $order = $result['data'][0];
                $assigned = isset($order['delivery_agent_id']) && $order['delivery_agent_id'] !== '' && $order['delivery_agent_id'] !== null
                    ? (int) $order['delivery_agent_id'] : null;
                if ($assigned !== $agentUserId) {
                    return ['success' => false, 'message' => 'Forbidden'];
                }
                $activeStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'picked_up'];
                return ['success' => true, 'is_active' => in_array($order['order_status'], $activeStatuses, true), 'status' => $order['order_status']];
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function submitCustomerRating(int $agentUserId, string $orderNumberOrId, int $customerId, int $rating, string $review): array {
            if ($rating < 1 || $rating > 5) {
                return ['success' => false, 'message' => 'Rating must be between 1 and 5'];
            }
            try {
                $orderIdAsInt = is_numeric($orderNumberOrId) ? (int) $orderNumberOrId : 0;
                $orderRes = $this->conn->runQuery(
                    "SELECT id, order_number, delivery_agent_id, customer_id, order_status FROM orders WHERE (order_number = ? OR id = ?) LIMIT 1",
                    [$orderNumberOrId, $orderIdAsInt]
                );
                if (!$orderRes['success'] || empty($orderRes['data'])) {
                    return ['success' => false, 'message' => 'Order not found'];
                }
                $order = $orderRes['data'][0];
                if ((int) $order['delivery_agent_id'] !== $agentUserId) {
                    return ['success' => false, 'message' => 'Driver mismatch for this order'];
                }
                if ((int) $order['customer_id'] !== $customerId) {
                    return ['success' => false, 'message' => 'This is not your order'];
                }
                if (($order['order_status'] ?? '') !== 'delivered') {
                    return ['success' => false, 'message' => 'You can only rate completed deliveries'];
                }
                // Ensure we check ratings by the public order_number (e.g. ORD-1234)
                $checkRes = $this->conn->runQuery(
                    "SELECT id FROM ratings WHERE order_number = ? AND reviewer_type IN ('customer') AND reviewer_id = ? LIMIT 1",
                    [$order['order_number'], $customerId]
                );
                if ($checkRes['success'] && !empty($checkRes['data'])) {
                    return ['success' => false, 'message' => 'You have already rated this customer for this order'];
                }
                // Insert rating referencing the public order_number (foreign key)
                $this->conn->runQuery(
                    "INSERT INTO ratings (order_number, reviewer_type, reviewer_id, reviewee_type, reviewee_id, rating, review_text, created_at)
                     VALUES (?, 'customer', ?, 'driver', ?, ?, ?, NOW())",
                    [$order['order_number'], $customerId, $agentUserId, $rating, trim($review)]
                );
                $this->conn->runQuery(
                    "UPDATE delivery_profiles
                     SET rating_average = (SELECT AVG(rating) FROM ratings WHERE reviewee_type = 'driver' AND reviewee_id = ?),
                         ratings_count = (SELECT COUNT(*) FROM ratings WHERE reviewee_type = 'driver' AND reviewee_id = ?)
                     WHERE user_id = ?",
                    [$agentUserId, $agentUserId, $agentUserId]
                );
                return ['success' => true, 'message' => 'Rating submitted successfully'];
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function getDriverRatingContext(int $agentUserId, string $orderId): array {
            try {
                $orderRes = $this->conn->runQuery(
                    "SELECT o.*, cp.first_name, cp.last_name, ca.address_line1, ca.address_line2, ca.city
                     FROM orders o
                     LEFT JOIN customer_profiles cp ON o.customer_id = cp.user_id
                     LEFT JOIN customer_addresses ca ON o.delivery_address_id = ca.id
                     WHERE o.order_number = ?
                     LIMIT 1",
                    [$orderId]
                );
                if (!$orderRes['success'] || empty($orderRes['data'])) {
                    return ['success' => false, 'message' => 'Order not found'];
                }
                $order = $orderRes['data'][0];
                if ((int) ($order['delivery_agent_id'] ?? 0) !== $agentUserId) {
                    return ['success' => false, 'message' => 'Forbidden'];
                }
                $existing = $this->conn->runQuery(
                    "SELECT * FROM ratings WHERE order_number = ? AND reviewer_type IN ('driver', 'delivery_agent') AND reviewer_id = ? ORDER BY id DESC LIMIT 1",
                    [$orderId, $agentUserId]
                );
                $customerName = trim((string) (($order['first_name'] ?? '') . ' ' . ($order['last_name'] ?? '')));
                if ($customerName === '') {
                    $customerName = 'Customer';
                }
                $address = (string) ($order['address_line1'] ?? '');
                if (!empty($order['address_line2'])) {
                    $address .= ', ' . $order['address_line2'];
                }
                if (!empty($order['city'])) {
                    $address .= ', ' . $order['city'];
                }
                return [
                    'success' => true,
                    'data' => [
                        'order' => $order,
                        'existing_rating' => ($existing['success'] && !empty($existing['data'])) ? $existing['data'][0] : null,
                        'customer_name' => $customerName,
                        'delivery_address' => $address,
                    ],
                ];
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }
        
    }