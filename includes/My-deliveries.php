<?php
// Step 1: Connect to database
require_once __DIR__ . '/Database.php';
$database = new Database();
$conn = $database->getConnection();

// Step 2: Get the first delivery driver's ID
$stmt = $conn->prepare("SELECT id FROM delivery_profiles LIMIT 1");
$stmt->execute();
$delivery_profile = $stmt->fetch();

if (!$delivery_profile) {
    die("Delivery profile not found. Please complete your profile setup.");
}

$delivery_agent_id = $delivery_profile['id'];

// Step 3: Get all orders for this driver with customer info
$sql = "SELECT 
    o.id,
    o.order_number,
    o.order_status,
    o.delivery_fee,
    o.created_at,
    o.actual_delivery_time,
    o.updated_at,
    cp.first_name,
    cp.last_name,
    ca.address_line1,
    ca.address_line2,
    ca.city,
    ca.state,
    ca.postal_code,
    cook.business_name
FROM orders o
INNER JOIN customer_profiles cp ON o.customer_id = cp.user_id
LEFT JOIN customer_addresses ca ON o.delivery_address_id = ca.id
LEFT JOIN cook_profiles cook ON o.cook_id = cook.id
WHERE o.delivery_agent_id = ?
ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$delivery_agent_id]);
$deliveries = $stmt->fetchAll();

// Step 4: Count statistics
$active_count = 0;        // How many orders are not completed yet
$completed_today = 0;     // How many orders delivered today
$earnings_today = 0;      // Money earned today

// Loop through each delivery
foreach ($deliveries as $delivery) {
    $status = $delivery['order_status'];
    
    // Count active orders (not completed/cancelled)
    if ($status == 'pending' || $status == 'confirmed' || $status == 'ready' || $status == 'picked_up' || $status == 'preparing') {
        $active_count++;
    }
    
    // Count completed orders today
    if ($status == 'delivered') {
        // Get delivery date
        if ($delivery['actual_delivery_time']) {
            $delivery_date = date('Y-m-d', strtotime($delivery['actual_delivery_time']));
        } else {
            $delivery_date = date('Y-m-d', strtotime($delivery['updated_at']));
        }
        
        // Check if delivered today
        $today = date('Y-m-d');
        if ($delivery_date == $today) {
            $completed_today++;
            $earnings_today += $delivery['delivery_fee'];
        }
    }
}

// Step 5: Helper function - Convert status to CSS class
function getStatusClass($status) {
    if ($status == 'pending' || $status == 'confirmed') {
        return 'pending';
    } elseif ($status == 'ready' || $status == 'picked_up') {
        return 'in-progress';
    } elseif ($status == 'delivered') {
        return 'completed';
    } elseif ($status == 'cancelled') {
        return 'cancelled';
    } else {
        return 'pending';
    }
}

// Step 6: Helper function - Convert status to display text
function getStatusLabel($status) {
    if ($status == 'pending' || $status == 'confirmed') {
        return 'Pending';
    } elseif ($status == 'ready' || $status == 'picked_up') {
        return 'In Progress';
    } elseif ($status == 'delivered') {
        return 'Completed';
    } elseif ($status == 'cancelled') {
        return 'Cancelled';
    } else {
        return ucfirst($status);
    }
}
?>
