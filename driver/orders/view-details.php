<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - HomeMade Delivery</title>
    <link rel="stylesheet" href="../../assets/css/driver/view-details.css" />
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css" />
</head>

<body>
    <?php 
    session_start();
    require_once '../../includes/Auth.php';
    
    // Check authentication
    $session = Auth::isLoggedIn('delivery_agent');
    if (!$session) {
        header('Location: ../../login/index.php');
        exit;
    }
    
    $logged_in_user_id = $session['user_id'];
    
    require_once("../../includes/Order.php");
    
    // Get order_id from URL
    $orderNumber = $_GET['order_id'] ?? null;
    
    if (!$orderNumber) {
        header('Location: driver-orders.php');
        exit;
    }
    
    $orderObj = new Order();
    $orderResult = $orderObj->getDriverOrderDetails((int) $logged_in_user_id, (string) $orderNumber, false);
    if (!$orderResult['success']) {
        header('Location: driver-orders.php');
        exit;
    }
    $order = $orderResult['data'];
    $orderItems = $order['items'] ?? [];
    $customerName = $order['customer_name'] ?? '';
    $fullAddress = $order['full_address'] ?? '';
    
    // Get status display
    function getStatusText($status) {
        $statuses = [
            'pending' => 'Order Placed',
            'confirmed' => 'Confirmed',
            'preparing' => 'Preparing',
            'ready' => 'Ready for Pickup',
            'picked_up' => 'In Delivery',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled'
        ];
        return $statuses[$status] ?? ucfirst($status);
    }
    
    include "../../includes/components/navbar.php"; 
    ?>

    <div style="display: flex;">
        <?php include '../../includes/components/driver_sidebar.php'; ?>

        <div style="flex-grow:1;">
            <div class="main-container">
                <div class="content-wrapper">
                    <!-- Header -->
                    <header class="header">
                        <div class="container">
                            <div class="header-content">
                                <button class="back-btn" onclick="window.location.href='view-deliveries.php'">
                                    <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                        <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                                    </svg>
                                    Back to Orders
                                </button>
                            </div>
                            <h1>Order Details</h1>
                        </div>
                    </header>

                    <!-- Main Content -->
                    <main class="main-content">
                        <div class="container">
                            <!-- Order Details Card -->
                            <div class="details-card">
                                <!-- Order Header -->
                                <div class="order-header-section">
                                    <div class="order-info">
                                        <h2 class="order-number">Order #<?php echo htmlspecialchars($order['order_number']); ?></h2>
                                        <span class="order-status status-<?php echo $order['order_status']; ?>">
                                            <?php echo getStatusText($order['order_status']); ?>
                                        </span>
                                    </div>
                                    <div class="order-dates">
                                        <div class="date-item">
                                            <span class="date-label">Placed:</span>
                                            <span class="date-value"><?php echo date('M d, Y g:i A', strtotime($order['created_at'])); ?></span>
                                        </div>
                                        <?php if ($order['actual_delivery_time']): ?>
                                        <div class="date-item">
                                            <span class="date-label">Delivered:</span>
                                            <span class="date-value"><?php echo date('M d, Y g:i A', strtotime($order['actual_delivery_time'])); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Restaurant & Customer Info -->
                                <div class="info-section">
                                    <h3 class="section-title">Delivery Information</h3>
                                    <div class="info-grid">
                                        <div class="info-card">
                                            <div class="info-header">
                                                <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                                </svg>
                                                <span class="info-title">Pickup Location</span>
                                            </div>
                                            <p class="info-content"><?php echo htmlspecialchars($order['business_name'] ?? 'Unknown Restaurant'); ?></p>
                                        </div>

                                        <div class="info-card">
                                            <div class="info-header">
                                                <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                                </svg>
                                                <span class="info-title">Customer</span>
                                            </div>
                                            <p class="info-content"><?php echo htmlspecialchars($customerName ?: 'Unknown Customer'); ?></p>
                                            <p class="info-sub"><?php echo htmlspecialchars($order['customer_phone'] ?? 'No phone'); ?></p>
                                        </div>

                                        <div class="info-card">
                                            <div class="info-header">
                                                <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                                </svg>
                                                <span class="info-title">Delivery Address</span>
                                            </div>
                                            <p class="info-content"><?php echo htmlspecialchars($fullAddress ?: 'Address not available'); ?></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <div class="items-section">
                                    <h3 class="section-title">Order Items</h3>
                                    <div class="items-table">
                                        <?php if (!empty($orderItems)): ?>
                                            <?php foreach ($orderItems as $item): ?>
                                                <div class="item-row">
                                                    <span class="item-quantity"><?php echo htmlspecialchars($item['quantity']); ?>x</span>
                                                    <span class="item-name"><?php echo htmlspecialchars($item['meal_name']); ?></span>
                                                    <span class="item-price">Rs <?php echo number_format($item['unit_price'], 2); ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <p class="no-items">No items found</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Earnings Summary -->
                                <div class="earnings-section">
                                    <h3 class="section-title">Earnings Summary</h3>
                                    <div class="earnings-details">
                                        <div class="earnings-row">
                                            <span class="earnings-label">Delivery Fee</span>
                                            <span class="earnings-value">Rs <?php echo number_format($order['delivery_fee'] ?? 0, 2); ?></span>
                                        </div>
                                        <div class="earnings-row total">
                                            <span class="earnings-label">Total Earnings</span>
                                            <span class="earnings-value">Rs <?php echo number_format($order['total_amount'] ?? 0, 2); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <?php if ($order['delivery_instructions']): ?>
                                <!-- Special Instructions -->
                                <div class="instructions-section">
                                    <h3 class="section-title">Special Instructions</h3>
                                    <p class="instructions-text"><?php echo htmlspecialchars($order['delivery_instructions']); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Navigation -->
    <?php include '../../includes/components/footer.php'; ?>
</body>

</html>
