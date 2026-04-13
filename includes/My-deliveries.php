<?php
if(!isset($_SESSION)) {
    session_start();
}
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Order.php';

// Check authentication
$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    header('Location: ../login/index.php');
    exit;
}

$logged_in_user_id = $session['user_id'];
$orderObj = new Order();
$deliveryResult = $orderObj->getDriverDeliveriesWithStats((int) $logged_in_user_id);
$deliveries = $deliveryResult['data']['deliveries'] ?? [];
$active_count = (int) ($deliveryResult['data']['stats']['active_count'] ?? 0);
$completed_today = (int) ($deliveryResult['data']['stats']['completed_today'] ?? 0);
$earnings_today = (float) ($deliveryResult['data']['stats']['earnings_today'] ?? 0);

// Step 5: Helper function - Convert status to CSS class
function getStatusClass($status) {
    if ($status == 'pending' || $status == 'confirmed') {
        return 'pending';
    } elseif ($status == 'ready' || $status == 'picked_up' || $status == 'preparing') {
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
    } elseif ($status == 'ready' || $status == 'picked_up' || $status == 'preparing') {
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
