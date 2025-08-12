<?php
require_once '../../config/database.php';
require_once '../../includes/Auth.php';
require_once '../../includes/Response.php';

class OrdersAPI {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function createOrder($data, $customerId) {
        try {
            $this->conn->beginTransaction();
            

            $orderNumber = 'ORD-' . time() . '-' . rand(1000, 9999);
            

            $subtotal = 0;
            foreach ($data->items as $item) {
                $subtotal += $item->price * $item->quantity;
            }
            
            $deliveryFee = $data->delivery_method === 'delivery' ? ($data->delivery_fee ?? 3.99) : 0;
            $taxAmount = $subtotal * 0.08; // 8% tax
            $totalAmount = $subtotal + $deliveryFee + $taxAmount;
            

            $orderQuery = "INSERT INTO orders (order_number, customer_id, cook_id, delivery_address_id,
                                             order_type, scheduled_for, delivery_method, payment_method,
                                             subtotal, delivery_fee, tax_amount, total_amount,
                                             special_instructions, lead_time_minutes)
                          VALUES (:order_number, :customer_id, :cook_id, :delivery_address_id,
                                  :order_type, :scheduled_for, :delivery_method, :payment_method,
                                  :subtotal, :delivery_fee, :tax_amount, :total_amount,
                                  :special_instructions, :lead_time_minutes)";
            
            $stmt = $this->conn->prepare($orderQuery);
            $stmt->bindParam(':order_number', $orderNumber);
            $stmt->bindParam(':customer_id', $customerId);
            $stmt->bindParam(':cook_id', $data->cook_id);
            $stmt->bindParam(':delivery_address_id', $data->delivery_address_id);
            $stmt->bindParam(':order_type', $data->order_type ?? 'one_time');
            $stmt->bindParam(':scheduled_for', $data->scheduled_for ?? null);
            $stmt->bindParam(':delivery_method', $data->delivery_method);
            $stmt->bindParam(':payment_method', $data->payment_method);
            $stmt->bindParam(':subtotal', $subtotal);
            $stmt->bindParam(':delivery_fee', $deliveryFee);
            $stmt->bindParam(':tax_amount', $taxAmount);
            $stmt->bindParam(':total_amount', $totalAmount);
            $stmt->bindParam(':special_instructions', $data->special_instructions ?? '');
            $stmt->bindParam(':lead_time_minutes', $data->lead_time_minutes ?? 30);
            
            $stmt->execute();
            $orderId = $this->conn->lastInsertId();
            

            foreach ($data->items as $item) {
                $itemQuery = "INSERT INTO order_items (order_id, meal_id, quantity, unit_price, 
                                                     customization_requests, subtotal)
                             VALUES (:order_id, :meal_id, :quantity, :unit_price,
                                     :customization_requests, :subtotal)";
                
                $itemStmt = $this->conn->prepare($itemQuery);
                $itemStmt->bindParam(':order_id', $orderId);
                $itemStmt->bindParam(':meal_id', $item->meal_id);
                $itemStmt->bindParam(':quantity', $item->quantity);
                $itemStmt->bindParam(':unit_price', $item->price);
                $itemStmt->bindParam(':customization_requests', $item->customization_requests ?? '');
                $itemSubtotal = $item->price * $item->quantity;
                $itemStmt->bindParam(':subtotal', $itemSubtotal);
                $itemStmt->execute();
            }
            

            $statusQuery = "INSERT INTO order_status_history (order_id, status, updated_by_type, updated_by_id)
                           VALUES (:order_id, 'pending', 'customer', :customer_id)";
            $statusStmt = $this->conn->prepare($statusQuery);
            $statusStmt->bindParam(':order_id', $orderId);
            $statusStmt->bindParam(':customer_id', $customerId);
            $statusStmt->execute();
            
            $this->conn->commit();
            return $orderId;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            error_log("Order creation error: " . $e->getMessage());
            return false;
        }
    }
    
    public function getOrdersByUser($userId, $role, $status = null) {
        $query = "SELECT o.*, cp.business_name as cook_name, 
                         cust.first_name as customer_name,
                         ca.address_line1, ca.city
                  FROM orders o
                  LEFT JOIN cook_profiles cp ON o.cook_id = cp.id
                  LEFT JOIN customer_profiles cust ON o.customer_id = cust.id
                  LEFT JOIN customer_addresses ca ON o.delivery_address_id = ca.id";
        
        $params = [];
        
        switch ($role) {
            case 'customer':
                $query .= " WHERE o.customer_id = :user_id";
                $params[':user_id'] = $userId;
                break;
            case 'cook':
                $query .= " WHERE o.cook_id = :user_id";
                $params[':user_id'] = $userId;
                break;
            case 'delivery_agent':
                $query .= " WHERE o.delivery_agent_id = :user_id";
                $params[':user_id'] = $userId;
                break;
            default:
                return [];
        }
        
        if ($status) {
            $query .= " AND o.order_status = :status";
            $params[':status'] = $status;
        }
        
        $query .= " ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindParam($key, $value);
        }
        $stmt->execute();
        
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        

        foreach ($orders as &$order) {
            $itemQuery = "SELECT oi.*, m.name as meal_name, m.price as current_price
                          FROM order_items oi
                          LEFT JOIN meals m ON oi.meal_id = m.id
                          WHERE oi.order_id = :order_id";
            $itemStmt = $this->conn->prepare($itemQuery);
            $itemStmt->bindParam(':order_id', $order['id']);
            $itemStmt->execute();
            $order['items'] = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $orders;
    }
    
    public function updateOrderStatus($orderId, $status, $userId, $userType) {
        try {
            $this->conn->beginTransaction();
            

            $query = "UPDATE orders SET order_status = :status, updated_at = CURRENT_TIMESTAMP 
                      WHERE id = :order_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':order_id', $orderId);
            $stmt->execute();
            

            $historyQuery = "INSERT INTO order_status_history (order_id, status, updated_by_type, updated_by_id)
                            VALUES (:order_id, :status, :updated_by_type, :updated_by_id)";
            $historyStmt = $this->conn->prepare($historyQuery);
            $historyStmt->bindParam(':order_id', $orderId);
            $historyStmt->bindParam(':status', $status);
            $historyStmt->bindParam(':updated_by_type', $userType);
            $historyStmt->bindParam(':updated_by_id', $userId);
            $historyStmt->execute();
            
            $this->conn->commit();
            return true;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
}

$auth = new Auth();
$user = $auth->authenticate();

if (!$user) {
    Response::unauthorized();
}

$ordersAPI = new OrdersAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $status = isset($_GET['status']) ? $_GET['status'] : null;
        $role = isset($_GET['role']) ? $_GET['role'] : 'customer';
        

        $profileId = null;
        if ($role === 'customer') {
            $profileQuery = "SELECT id FROM customer_profiles WHERE user_id = :user_id";
        } elseif ($role === 'cook') {
            $profileQuery = "SELECT id FROM cook_profiles WHERE user_id = :user_id";
        } elseif ($role === 'delivery_agent') {
            $profileQuery = "SELECT id FROM delivery_profiles WHERE user_id = :user_id";
        }
        
        $database = new Database();
        $conn = $database->getConnection();
        $profileStmt = $conn->prepare($profileQuery);
        $profileStmt->bindParam(':user_id', $user['user_id']);
        $profileStmt->execute();
        $profile = $profileStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($profile) {
            $orders = $ordersAPI->getOrdersByUser($profile['id'], $role, $status);
            Response::success($orders);
        } else {
            Response::error('Profile not found for user role', 404);
        }
        break;
        
    case 'POST':
        if (!in_array('customer', $user['roles'])) {
            Response::error('Only customers can create orders', 403);
        }
        
        $data = json_decode(file_get_contents("php://input"));
        
        if (!isset($data->items) || empty($data->items));