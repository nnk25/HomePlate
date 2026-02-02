<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery in Progress - HomeMade Delivery</title>
    <link rel="stylesheet" href="delivery-in-progress.css" />
</head>

<body>
    <?php 
    require_once("../../includes/Database.php");
    
    // Get order_id from URL
    $orderNumber = $_GET['order_id'] ?? null;
    
    if (!$orderNumber) {
        header('Location: driver-orders.php');
        exit;
    }
    
    // Fetch order details from database
    $db = new Database();
    
    $orderSql = "SELECT 
        orders.id,
        orders.order_number,
        orders.order_status,
        orders.delivery_fee,
        orders.special_instructions,
        orders.created_at,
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
    LEFT JOIN cook_profiles ON orders.cook_id = cook_profiles.id
    LEFT JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
    LEFT JOIN users ON customer_profiles.user_id = users.id
    LEFT JOIN customer_addresses ON orders.delivery_address_id = customer_addresses.id
    WHERE orders.order_number = :order_number
    LIMIT 1";
    
    $orderResult = $db->runQuery($orderSql, ['order_number' => $orderNumber]);
    
    if (!$orderResult['success'] || empty($orderResult['data'])) {
        header('Location: driver-orders.php');
        exit;
    }
    
    $order = $orderResult['data'][0];
    
    // Fetch order items
    $itemsSql = "SELECT 
        order_items.quantity,
        meals.name as meal_name
    FROM order_items
    LEFT JOIN meals ON order_items.meal_id = meals.id
    WHERE order_items.order_id = :order_id";
    
    $itemsResult = $db->runQuery($itemsSql, ['order_id' => $order['id']]);
    $orderItems = $itemsResult['success'] ? $itemsResult['data'] : [];
    
    // Format address
    $customerName = trim(($order['customer_first_name'] ?? '') . ' ' . ($order['customer_last_name'] ?? ''));
    $address = trim(($order['address_line1'] ?? '') . ' ' . ($order['address_line2'] ?? ''));
    $fullAddress = $address . ', ' . ($order['city'] ?? '') . ', ' . ($order['state'] ?? '') . ' ' . ($order['postal_code'] ?? '');
    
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
                                <h1 class="page-title">Delivery in Progress</h1>
                                <div class="status-badge">
                                    <span class="status-indicator"></span>
                                    <span>Active Delivery</span>
                                </div>
                            </div>
                        </div>
                    </header>

                    <!-- Main Content -->
                    <main class="main-content">
                        <div class="container">
                            <!-- Delivery Progress Card -->
                            <div class="delivery-card">
                                <!-- Order Info Section -->
                                <div class="order-info-section">
                                    <div class="section-header">
                                        <h2 class="section-title">Order Details</h2>
                                        <span class="order-number">#<?php echo htmlspecialchars($order['order_number']); ?></span>
                                    </div>

                                    <div class="info-grid">
                                        <div class="info-item">
                                            <div class="info-label">Restaurant</div>
                                            <div class="info-value">
                                                <img src="/placeholder.svg?height=32&width=32" alt="Restaurant" class="avatar-small">
                                                <span><?php echo htmlspecialchars($order['business_name'] ?? 'Unknown Restaurant'); ?></span>
                                            </div>
                                        </div>

                                        <div class="info-item">
                                            <div class="info-label">Customer</div>
                                            <div class="info-value">
                                                <svg class="icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                                </svg>
                                                <span><?php echo htmlspecialchars($customerName ?: 'Unknown Customer'); ?></span>
                                            </div>
                                        </div>

                                        <div class="info-item">
                                            <div class="info-label">Delivery Address</div>
                                            <div class="info-value">
                                                <svg class="icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                                </svg>
                                                <span><?php echo htmlspecialchars($fullAddress ?: 'Address not available'); ?></span>
                                            </div>
                                        </div>

                                        <div class="info-item">
                                            <div class="info-label">Phone</div>
                                            <div class="info-value">
                                                <svg class="icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                                </svg>
                                                <span><?php echo htmlspecialchars($order['customer_phone'] ?? 'No phone'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delivery Progress Timeline -->
                                <div class="progress-section">
                                    <h2 class="section-title">Delivery Progress</h2>
                                    
                                    <div class="timeline">
                                        <div class="timeline-item completed">
                                            <div class="timeline-marker">
                                                <svg class="checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </div>
                                            <div class="timeline-content">
                                                <div class="timeline-title">Order Accepted</div>
                                                <div class="timeline-time">2:30 PM</div>
                                            </div>
                                        </div>

                                        <div class="timeline-item completed">
                                            <div class="timeline-marker">
                                                <svg class="checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </div>
                                            <div class="timeline-content">
                                                <div class="timeline-title">Picked up from Restaurant</div>
                                                <div class="timeline-time">2:45 PM</div>
                                            </div>
                                        </div>

                                        <div class="timeline-item active">
                                            <div class="timeline-marker">
                                                <div class="pulse"></div>
                                            </div>
                                            <div class="timeline-content">
                                                <div class="timeline-title">On the Way to Customer</div>
                                                <div class="timeline-time">ETA: 6 mins</div>
                                            </div>
                                        </div>

                                        <div class="timeline-item">
                                            <div class="timeline-marker"></div>
                                            <div class="timeline-content">
                                                <div class="timeline-title">Delivered to Customer</div>
                                                <div class="timeline-time">Pending</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <div class="items-section">
                                    <h2 class="section-title">Order Items</h2>
                                    <div class="items-list">
                                        <?php if (!empty($orderItems)): ?>
                                            <?php foreach ($orderItems as $item): ?>
                                                <div class="item-row">
                                                    <span class="item-quantity"><?php echo htmlspecialchars($item['quantity']); ?>x</span>
                                                    <span class="item-name"><?php echo htmlspecialchars($item['meal_name']); ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="item-row">
                                                <span class="item-name">No items found</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Earnings Info -->
                                <div class="earnings-section">
                                    <div class="earnings-row">
                                        <span class="earnings-label">Delivery Fee</span>
                                        <span class="earnings-value">Rs <?php echo number_format($order['delivery_fee'], 2); ?></span>
                                    </div>
                                    <div class="earnings-row">
                                        <span class="earnings-label">Tips (if any)</span>
                                        <span class="earnings-value pending">Pending</span>
                                    </div>
                                    <div class="earnings-row total">
                                        <span class="earnings-label">Total Earnings</span>
                                        <span class="earnings-value">Rs <?php echo number_format($order['delivery_fee'], 2); ?>+</span>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="action-section">
                                    <button class="action-btn btn-secondary" onclick="callCustomer('<?php echo htmlspecialchars($order['customer_phone'] ?? ''); ?>')">
                                        <svg class="btn-icon" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                        </svg>
                                        Call Customer
                                    </button>
                                    <button class="action-btn btn-secondary" onclick="openNavigation()">
                                        <svg class="btn-icon" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                        </svg>
                                        Navigate
                                    </button>
                                    <button class="action-btn btn-secondary" onclick="makeComplaint()">
                                        <svg class="btn-icon" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                        </svg>
                                        Make Complaint
                                    </button>
                                    <button class="action-btn btn-primary" onclick="markDelivered('<?php echo htmlspecialchars($order['id']); ?>', '<?php echo htmlspecialchars($order['order_number']); ?>')">
                                        <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Mark as Delivered
                                    </button>
                                </div>

                                <!-- Notice Message -->
                                <div class="notice-message">
                                    <svg class="notice-icon" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                    </svg>
                                    <div class="notice-text">
                                        <strong>Note:</strong> You cannot accept new orders while a delivery is in progress. Complete this delivery to start accepting orders again.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Navigation -->
    <?php include '../../includes/components/footer.php'; ?>

    <script>
        // Check if there's an active delivery
        window.addEventListener('DOMContentLoaded', function() {
            const activeDelivery = sessionStorage.getItem('activeDelivery');
            if (!activeDelivery) {
                // If no active delivery, redirect back to orders page
                alert('No active delivery found. Please start a delivery first.');
                window.location.href = 'driver-orders.php';
            }
        });

        function callCustomer(phone) {
            if (phone) {
                window.location.href = 'tel:' + phone;
            } else {
                alert('Customer phone number not available.');
            }
        }

        function openNavigation() {
            // Implement navigation functionality
            alert('Opening navigation...');
        }

        function makeComplaint() {
            // Implement complaint functionality
            window.location.href = 'make-complaints.php';
        }

        function markDelivered(orderId, orderNumber) {
            // Implement mark delivered functionality
            if (confirm('Are you sure you want to mark this order as delivered?')) {
                // Show loading state
                event.target.disabled = true;
                event.target.textContent = 'Processing...';
                
                // Send request to mark as delivered
                fetch('handle-delivery-action.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        order_id: orderId,
                        action: 'complete'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Clear active delivery from session storage
                        sessionStorage.removeItem('activeDelivery');
                        sessionStorage.removeItem('deliveryStartTime');
                        
                        // Redirect to rating page
                        window.location.href = 'rate-customer.php?order_id=' + orderNumber;
                    } else {
                        alert('Error: ' + (data.message || 'Failed to mark as delivered'));
                        event.target.disabled = false;
                        event.target.textContent = 'Mark as Delivered';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                    event.target.disabled = false;
                    event.target.textContent = 'Mark as Delivered';
                });
            }
        }
    </script>
</body>

</html>
