<?php
session_start();
require_once '../../includes/Auth.php';

// Check if user is logged in as delivery agent
$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$logged_in_user_id = $session['user_id'];

// ===================================
// STEP 1: Include database connection file
// ===================================
require_once '../../includes/Database.php';

// ===================================
// STEP 2: Get data from JavaScript
// ===================================
// When JavaScript sends data, we read it here
// Check if data is sent via POST (form data) or JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Data from URL-encoded form
    $data = $_POST;
} else {
    // Data from JSON
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);
}

// ===================================
// STEP 3: Check if we received data
// ===================================
// If no data received
if ($data == null) {
    $error_message = array('success' => false, 'message' => 'No data received');
    echo json_encode($error_message);
    exit;
}

// Check if order_id is in the data
if (!isset($data['order_id'])) {
    $error_message = array('success' => false, 'message' => 'Order ID is missing');
    echo json_encode($error_message);
    exit;
}

// Check if action is in the data
if (!isset($data['action'])) {
    $error_message = array('success' => false, 'message' => 'Action is missing');
    echo json_encode($error_message);
    exit;
}

// ===================================
// STEP 4: Get values from data array
// ===================================
$order_id = $data['order_id'];
$action = $data['action'];

// ===================================
// STEP 5: Decide new status based on action
// ===================================
// Initialize variables
$new_status = '';
$message = '';

// If action is "accept"
if ($action == 'accept') {
    $new_status = 'ready';
    $message = 'Order accepted successfully';
}
// If action is "pickup"
else if ($action == 'pickup') {
    $new_status = 'picked_up';
    $message = 'Order marked as picked up successfully';
}
// If action is "complete"
else if ($action == 'complete') {
    $new_status = 'delivered';
    $message = 'Delivery completed successfully';
}
// If action is "cancel"
else if ($action == 'cancel') {
    $new_status = 'pending';
    $message = 'Order cancelled successfully';
}
// If action is something else (invalid)
else {
    $error_message = array('success' => false, 'message' => 'Invalid action');
    echo json_encode($error_message);
    exit;
}

// ===================================
// STEP 6: Connect to database
// ===================================
$db = new Database();
$conn = $db->getConnection();

// Note: delivery_agent_id in orders table references delivery_profiles.user_id (not id)
// So we use the logged_in_user_id directly
$delivery_agent_id = $logged_in_user_id;

// ===================================
// STEP 7: Update order status in database
// ===================================
try {
    // Prepare SQL query to update order
    // Note: order_id parameter contains order_number (like 'ORD001'), not the numeric id
    if ($action == 'accept') {
        // When accepting order, set delivery_agent_id AND update status
        $sql = "UPDATE orders 
                SET order_status = :status, 
                    delivery_agent_id = :delivery_agent_id,
                    updated_at = NOW() 
                WHERE order_number = :order_id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':status', $new_status);
        $stmt->bindParam(':delivery_agent_id', $delivery_agent_id);
        $stmt->bindParam(':order_id', $order_id);
    } elseif ($action == 'complete') {
        // When completing delivery, also set actual_delivery_time
        $sql = "UPDATE orders 
                SET order_status = :status, 
                    actual_delivery_time = NOW(), 
                    updated_at = NOW() 
                WHERE order_number = :order_id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':status', $new_status);
        $stmt->bindParam(':order_id', $order_id);
    } else {
        // For pickup, cancel actions, just update status
        $sql = "UPDATE orders 
                SET order_status = :status, 
                    updated_at = NOW() 
                WHERE order_number = :order_id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':status', $new_status);
        $stmt->bindParam(':order_id', $order_id);
    }
    
    // Execute the query
    $stmt->execute();
    
    // Check if any row was affected
    if ($stmt->rowCount() == 0) {
        $error_message = array('success' => false, 'message' => 'Order not found or already updated');
        echo json_encode($error_message);
        exit;
    }
    
    // ===================================
    // STEP 8: Add record to history table
    // ===================================
    // This keeps track of all status changes
    
    // First, get the numeric order id from order_number
    $get_id_sql = "SELECT id FROM orders WHERE order_number = :order_number LIMIT 1";
    $get_id_stmt = $conn->prepare($get_id_sql);
    $get_id_stmt->bindParam(':order_number', $order_id);
    $get_id_stmt->execute();
    $order_row = $get_id_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order_row) {
        $numeric_order_id = $order_row['id'];
        
        // If delivery was completed successfully, update driver's profile
        if ($action == 'complete') {
            // Get the delivery fee for this order
            $fee_sql = "SELECT delivery_fee FROM orders WHERE order_number = ?";
            $fee_stmt = $conn->prepare($fee_sql);
            $fee_stmt->execute([$order_id]);
            $order_data = $fee_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($order_data) {
                $delivery_fee = $order_data['delivery_fee'] ?? 0;
                
                // Update delivery_profiles: increment total_deliveries and add to account_balance
                $profile_update_sql = "UPDATE delivery_profiles 
                                      SET total_deliveries = total_deliveries + 1,
                                          account_balance = account_balance + :delivery_fee
                                      WHERE user_id = :user_id";
                
                $profile_stmt = $conn->prepare($profile_update_sql);
                $profile_stmt->bindParam(':delivery_fee', $delivery_fee);
                $profile_stmt->bindParam(':user_id', $logged_in_user_id);
                $profile_stmt->execute();
            }
        }
        
        // Prepare SQL to insert into history
        $history_sql = "INSERT INTO order_status_history (order_id, status, notes, created_at) 
                        VALUES (:order_id, :status, :notes, NOW())";
        
        // Prepare the statement
        $history_stmt = $conn->prepare($history_sql);
        
        // Bind numeric order_id
        $history_stmt->bindParam(':order_id', $numeric_order_id);
        
        // Bind status
        $history_stmt->bindParam(':status', $new_status);
        
        // Create note text based on action
        if ($action == 'accept') {
            $notes = 'Driver accepted the delivery';
        } else if ($action == 'pickup') {
            $notes = 'Order picked up from restaurant';
        } else if ($action == 'cancel') {
            $notes = 'Order cancelled by driver';
        } else {
            $notes = 'Delivery completed by driver';
        }
        
        // Bind notes
        $history_stmt->bindParam(':notes', $notes);
        
        // Execute the insert
        $history_stmt->execute();
    }
    
    // ===================================
    // STEP 9: Send success message back to JavaScript
    // ===================================
    $success_response = array(
        'success' => true, 
        'message' => $message, 
        'new_status' => $new_status
    );
    echo json_encode($success_response);
    
} catch (PDOException $e) {
    // If there is a database error
    $error_message = array(
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    );
    echo json_encode($error_message);
}
?>
