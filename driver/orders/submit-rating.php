<?php
// ===================================
// What does this file do?
// When driver submits a rating for customer,
// this file saves it to the database
// ===================================

// ===================================
// STEP 1: Include database connection file
// ===================================
require_once '../../includes/Database.php';

// ===================================
// STEP 2: Get data from JavaScript
// ===================================
// When JavaScript sends data, we read it here
$json_data = file_get_contents('php://input');

// Convert JSON text to PHP array
$data = json_decode($json_data, true);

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

// Check if customer_id is in the data
if (!isset($data['customer_id'])) {
    $error_message = array('success' => false, 'message' => 'Customer ID is missing');
    echo json_encode($error_message);
    exit;
}

// Check if rating is in the data
if (!isset($data['rating'])) {
    $error_message = array('success' => false, 'message' => 'Rating is missing');
    echo json_encode($error_message);
    exit;
}

// ===================================
// STEP 4: Get values from data array
// ===================================
$order_id = $data['order_id'];
$customer_id = $data['customer_id'];

// Convert rating to integer number
$rating = (int) $data['rating'];

// Get review text if it exists
$review = '';
if (isset($data['review'])) {
    // Remove extra spaces from beginning and end
    $review = trim($data['review']);
}

// ===================================
// STEP 5: Check if rating is valid (1 to 5)
// ===================================
if ($rating < 1) {
    $error_message = array('success' => false, 'message' => 'Rating must be between 1 and 5');
    echo json_encode($error_message);
    exit;
}

if ($rating > 5) {
    $error_message = array('success' => false, 'message' => 'Rating must be between 1 and 5');
    echo json_encode($error_message);
    exit;
}

// ===================================
// STEP 6: Connect to database
// ===================================
$db = new Database();
$conn = $db->getConnection();

// ===================================
// STEP 7: Start database operations
// ===================================
try {
    // ===================================
    // Check if driver already rated this order
    // ===================================
    
    // Prepare SQL to check existing rating
    $check_sql = "SELECT id FROM ratings WHERE order_id = :order_id AND reviewer_type = 'delivery_agent'";
    
    // Prepare the statement
    $check_stmt = $conn->prepare($check_sql);
    
    // Bind order_id
    $check_stmt->bindParam(':order_id', $order_id);
    
    // Execute query
    $check_stmt->execute();
    
    // Try to fetch a result
    $existing_rating = $check_stmt->fetch();
    
    // If rating exists, stop here
    if ($existing_rating) {
        $error_message = array('success' => false, 'message' => 'You have already rated this customer');
        echo json_encode($error_message);
        exit;
    }
    
    // ===================================
    // STEP 8: Insert the rating into database
    // ===================================
    
    // Prepare SQL to insert rating
    $sql = "INSERT INTO ratings (order_id, reviewer_type, reviewer_id, reviewee_type, reviewee_id, rating, review_text, created_at) 
            VALUES (:order_id, 'delivery_agent', 1, 'customer', :customer_id, :rating, :review, NOW())";
    
    // Prepare the statement
    $stmt = $conn->prepare($sql);
    
    // Bind all values
    $stmt->bindParam(':order_id', $order_id);
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':rating', $rating);
    $stmt->bindParam(':review', $review);
    
    // Execute the insert
    $stmt->execute();
    
    // ===================================
    // STEP 9: Update customer's average rating
    // ===================================
    // Calculate average of all ratings for this customer
    
    // Prepare SQL to update customer profile
    $update_sql = "UPDATE customer_profiles 
                   SET rating_average = (
                       SELECT AVG(rating) 
                       FROM ratings 
                       WHERE reviewee_type = 'customer' AND reviewee_id = :customer_id
                   ),
                   ratings_count = (
                       SELECT COUNT(*) 
                       FROM ratings 
                       WHERE reviewee_type = 'customer' AND reviewee_id = :customer_id
                   )
                   WHERE user_id = :customer_id";
    
    // Prepare the statement
    $update_stmt = $conn->prepare($update_sql);
    
    // Bind customer_id
    $update_stmt->bindParam(':customer_id', $customer_id);
    
    // Execute the update
    $update_stmt->execute();
    
    // ===================================
    // STEP 10: Send success message back to JavaScript
    // ===================================
    $success_response = array('success' => true, 'message' => 'Rating submitted successfully');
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
