<!DOCTYPE html>
<?php
require_once '../../includes/Auth.php';
require_once '../../includes/Order.php';

// ===================================
// STEP 2: Get order ID from URL
// ===================================
// Check if order_id exists in URL
$session = Auth::isLoggedIn('driver');
if (!$session) {
    header('Location: ../../login/index.php');
    exit;
}
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 0;

// If order_id is 0, go back to deliveries page
if ($order_id == 0) {
    header('Location: view-deliveries.php');
    exit;
}

$orderObj = new Order();
$contextResult = $orderObj->getDriverRatingContext((int) $session['user_id'], $order_id);
if (!$contextResult['success']) {
    // header('Location: view-deliveries.php');
    print_r($contextResult);
    exit;
}
$ctx = $contextResult['data'];
$order = $ctx['order'];
$existing_rating = $ctx['existing_rating'];
$customer_name = $ctx['customer_name'];
$delivery_address = $ctx['delivery_address'];
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Customer - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/driver/rate-customer.css">
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <?php include "../../includes/components/navbar.php"; ?>
</head>
<body>
    <div style="display: flex;">
        <?php include '../../includes/components/driver_sidebar.php'; ?>
        
        <div class="main-container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="header-left">
                    <a href="view-deliveries.php" class="back-btn">
                        <i class="fas fa-arrow-left"></i> Back to Deliveries
                    </a>
                    <h1 class="page-title">Rate Customer</h1>
                </div>
            </div>

            <div class="content-wrapper">
                <!-- Order Summary Card -->
                <div class="order-summary-card">
                    <h2 class="section-title">Order Details</h2>
                    <div class="order-info">
                        <div class="info-item">
                            <span class="info-label">Order Number:</span>
                            <span class="info-value">#<?php echo htmlspecialchars($order['order_number']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Customer Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($customer_name); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Delivery Address:</span>
                            <span class="info-value"><?php echo htmlspecialchars($delivery_address); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Delivery Fee:</span>
                            <span class="info-value">$<?php echo number_format($order['delivery_fee'], 2); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Delivered At:</span>
                            <span class="info-value"><?php echo date('M d, Y g:i A', strtotime($order['updated_at'])); ?></span>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>

    <?php include '../../includes/components/footer.php'; ?>

</body>
</html>
