<?php
session_start();
require_once("../../includes/Auth.php");

// Check authentication
$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    header('Location: ../../login.php');
    exit;
}

$logged_in_user_id = $session['user_id'];

// Note: delivery_agent_id in orders table references delivery_profiles.user_id (not id)
// So we use the user_id directly for filtering
$delivery_agent_id = $logged_in_user_id;

// Get delivery profile ID for logged-in driver
require_once("../../includes/Database.php");
$db = new Database();
$conn = $db->getConnection();

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - HomeMade Delivery</title>
    <link rel="stylesheet" href="../../assets/css/driver/driver-orders.css" />
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css" />


</head>

<body>
    <?php
                include "../../includes/components/navbar.php";
                ?>
    <?php include '../../includes/components/driver_sidebar.php'; ?>
    <div style="display: flex; width: 100%;">
        

        <div style="width: calc(100% - 220px); margin-left: 220px; padding: 0;">
                <div style="width:100%">
                    <header class="header">
                        <div class="container">
                            <div class="header-content">
                                <h1 class="page-title">Orders</h1>
                                <div class="filter-tabs">
                                    <button class="filter-tab active" onclick="filterOrders('active')">Active</button>
                                    <button class="filter-tab" onclick="filterOrders('completed')">Completed</button>
                                </div>
                            </div>
                        </div>
                    </header>

                    <!-- Active Delivery Notice -->
                    <div id="activeDeliveryNotice" class="active-delivery-notice" style="display: none;">
                        <div class="container">
                            <div class="notice-content">
                                <svg class="notice-icon" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                </svg>
                                <div class="notice-text">
                                    <strong>Active Delivery in Progress</strong>
                                    <p>You can only handle one order at a time. Complete your current delivery to accept new orders.</p>
                                </div>
                                <button class="notice-btn" onclick="viewActiveDelivery()">
                                    View Active Delivery
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <main class="main-content">
                        <div class="container">
                            <!-- Active Orders -->
                            <?php
                            // Query for active orders - show unassigned orders OR orders assigned to this driver
                            $activeSql = "SELECT 
                                orders.id,
                                orders.order_number,
                                orders.order_status as status,
                                orders.subtotal,
                                orders.delivery_fee,
                                orders.total_amount,
                                orders.special_instructions,
                                orders.created_at,
                                orders.delivery_agent_id,
                                cook_profiles.business_name,
                                customer_profiles.first_name as customer_first_name,
                                customer_profiles.last_name as customer_last_name,
                                users.phone as customer_phone,
                                customer_addresses.address_line1,
                                customer_addresses.address_line2,
                                customer_addresses.city,
                                customer_addresses.state,
                                GROUP_CONCAT(CONCAT(order_items.quantity, 'x ', meals.name) SEPARATOR '<br>') as items
                            FROM orders 
                            LEFT JOIN cook_profiles ON orders.cook_id = cook_profiles.user_id
                            LEFT JOIN customer_profiles ON orders.customer_id = customer_profiles.user_id
                            LEFT JOIN users ON customer_profiles.user_id = users.id
                            LEFT JOIN customer_addresses ON orders.delivery_address_id = customer_addresses.id
                            LEFT JOIN order_items ON orders.id = order_items.order_id
                            LEFT JOIN meals ON order_items.meal_id = meals.id
                            WHERE orders.order_status IN ('pending', 'confirmed', 'preparing', 'ready', 'picked_up')
                                AND (orders.delivery_agent_id IS NULL OR orders.delivery_agent_id = ?)
                            GROUP BY orders.id
                            ORDER BY orders.created_at DESC";
                            
                            try {
                                $activeResult = $db->runQuery($activeSql, [$delivery_agent_id]);
                                $activeOrders = [];
                                if ($activeResult['success'] && isset($activeResult['data'])) {
                                    $activeOrders = $activeResult['data'];
                                }
                                // Debug output
                                echo "<!-- Active Orders Query Success: " . ($activeResult['success'] ? 'true' : 'false') . " -->";
                                echo "<!-- Active Orders Count: " . count($activeOrders) . " -->";
                                if (!empty($activeOrders)) {
                                    echo "<!-- First Order: " . print_r($activeOrders[0], true) . " -->";
                                }
                            } catch (Exception $e) {
                                $activeOrders = [];
                                echo "<!-- Error fetching active orders: " . htmlspecialchars($e->getMessage()) . " -->";
                            }
                            
                            // Query for completed orders - show only this driver's completed deliveries
                            $completedSql = "SELECT 
                                orders.id,
                                orders.order_number,
                                orders.order_status as status,
                                orders.subtotal,
                                orders.delivery_fee,
                                orders.total_amount,
                                orders.created_at,
                                orders.actual_delivery_time,
                                cook_profiles.business_name,
                                customer_profiles.first_name as customer_first_name,
                                customer_profiles.last_name as customer_last_name,
                                GROUP_CONCAT(CONCAT(order_items.quantity, 'x ', meals.name) SEPARATOR '<br>') as items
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
                                $completedResult = $db->runQuery($completedSql, [$delivery_agent_id]);
                                $completedOrders = [];
                                if ($completedResult['success'] && isset($completedResult['data'])) {
                                    $completedOrders = $completedResult['data'];
                                }
                            } catch (Exception $e) {
                                $completedOrders = [];
                            }
                            
                            // Helper function to get time ago
                            function getTimeAgo($timestamp) {
                                $time = strtotime($timestamp);
                                $diff = time() - $time;
                                
                                if ($diff < 60) return $diff . ' seconds ago';
                                if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
                                if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
                                return floor($diff / 86400) . ' days ago';
                            }
                            
                            // Helper function to get status display
                            function getStatusDisplay($status) {
                                $statuses = [
                                    'pending' => ['text' => 'Order Placed', 'class' => 'status-pickup'],
                                    'confirmed' => ['text' => 'Confirmed', 'class' => 'status-pickup'],
                                    'preparing' => ['text' => 'Preparing', 'class' => 'status-pickup'],
                                    'ready' => ['text' => 'Ready for Pickup', 'class' => 'status-pickup'],
                                    'picked_up' => ['text' => 'In Delivery', 'class' => 'status-delivery'],
                                    'delivered' => ['text' => 'Delivered', 'class' => 'status-completed'],
                                    'cancelled' => ['text' => 'Cancelled', 'class' => 'status-completed']
                                ];
                                return $statuses[$status] ?? ['text' => ucfirst($status), 'class' => 'status-pickup'];
                            }
                            ?>
                            <div id="active-orders" class="orders-container">
                                <?php if (empty($activeOrders)): ?>
                                    <div style="text-align: center; padding: 40px; color: #666;">
                                        <p style="font-size: 18px;">No active orders at the moment</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($activeOrders as $order): 
                                        $statusInfo = getStatusDisplay($order['status']);
                                        $customerName = trim(($order['customer_first_name'] ?? '') . ' ' . ($order['customer_last_name'] ?? ''));
                                        $address = trim(($order['address_line1'] ?? '') . ' ' . ($order['address_line2'] ?? ''));
                                        $fullAddress = $address . ', ' . ($order['city'] ?? '') . ', ' . ($order['state'] ?? '');
                                    ?>
                                    <div class="order-card">
                                        <div class="order-header">
                                            <div>
                                                <div class="order-id">Order #<?php echo htmlspecialchars($order['order_number']); ?></div>
                                                <div class="order-time">Placed <?php echo getTimeAgo($order['created_at']); ?></div>
                                            </div>
                                            <span class="order-status <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['text']; ?></span>
                                        </div>

                                        <div class="order-details">
                                            <div class="restaurant-info">
                                                <img src="/placeholder.svg?height=40&width=40" alt="Restaurant"
                                                    class="restaurant-avatar">
                                                <div class="restaurant-name"><?php echo htmlspecialchars($order['business_name'] ?? 'Unknown Restaurant'); ?></div>
                                            </div>

                                            <div class="customer-info">
                                                <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                                </svg>
                                                <span class="info-text"><?php echo htmlspecialchars($customerName ?: 'Unknown Customer'); ?></span>
                                            </div>

                                            <div class="customer-info">
                                                <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                                </svg>
                                                <span class="info-text"><?php echo htmlspecialchars($fullAddress ?: 'Address not available'); ?></span>
                                            </div>

                                            <div class="customer-info">
                                                <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                                </svg>
                                                <span class="info-text"><?php echo htmlspecialchars($order['customer_phone'] ?? 'No phone'); ?></span>
                                            </div>
                                        </div>

                                        <div class="order-items">
                                            <div class="item-list">
                                                <?php echo $order['items'] ?? 'No items'; ?>
                                            </div>
                                        </div>

                                        <div class="earnings-info">
                                            <div class="earnings-amount">Rs <?php echo number_format($order['delivery_fee'], 2); ?> + Tips</div>
                                            <div class="time-info">Estimated: 8 mins</div>
                                        </div>

                                        <div class="order-actions">
                                            <button class="action-btn btn-secondary" onclick="window.location.href='tel:<?php echo htmlspecialchars($order['customer_phone'] ?? ''); ?>'">Call Customer</button>
                                            <?php if ($order['status'] === 'picked_up'): ?>
                                                <button class="action-btn btn-primary" onclick="continueDelivery('<?php echo htmlspecialchars($order['order_number'] ?? ''); ?>')">Continue Delivery</button>
                                            <?php else: ?>
                                                <button class="action-btn btn-primary" onclick="startDelivery('<?php echo htmlspecialchars($order['order_number'] ?? ''); ?>')">Accept Order</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>



                            <!-- Completed Orders (Hidden by default) -->
                            <div id="completed-orders" class="orders-container" style="display: none;">
                                <?php if (empty($completedOrders)): ?>
                                    <div style="text-align: center; padding: 40px; color: #666;">
                                        <p style="font-size: 18px;">No completed orders yet</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($completedOrders as $order): 
                                        $statusInfo = getStatusDisplay($order['status']);
                                        $customerName = trim(($order['customer_first_name'] ?? '') . ' ' . ($order['customer_last_name'] ?? ''));
                                    ?>
                                    <div class="order-card">
                                        <div class="order-header">
                                            <div>
                                                <div class="order-id">Order #<?php echo htmlspecialchars($order['order_number']); ?></div>
                                                <div class="order-time">Completed <?php echo getTimeAgo($order['actual_delivery_time'] ?? $order['created_at']); ?></div>
                                            </div>
                                            <span class="order-status <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['text']; ?></span>
                                        </div>

                                        <div class="order-details">
                                            <div class="restaurant-info">
                                                <img src="/placeholder.svg?height=40&width=40" alt="Restaurant"
                                                    class="restaurant-avatar">
                                                <div class="restaurant-name"><?php echo htmlspecialchars($order['business_name'] ?? 'Unknown Restaurant'); ?></div>
                                            </div>

                                            <div class="customer-info">
                                                <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                                </svg>
                                                <span class="info-text"><?php echo htmlspecialchars($customerName ?: 'Unknown Customer'); ?></span>
                                            </div>
                                        </div>

                                        <div class="order-items">
                                            <div class="item-list">
                                                <?php echo $order['items'] ?? 'No items'; ?>
                                            </div>
                                        </div>

                                        <div class="earnings-info">
                                            <div class="earnings-amount">Rs <?php echo number_format($order['delivery_fee'], 2); ?> (including tips)</div>
                                            <div class="time-info">Delivered</div>
                                        </div>

                                        <div class="order-actions">
                                            <button class="action-btn btn-secondary" onclick="window.location.href='view-details.php?order_id=<?php echo htmlspecialchars($order['order_number']); ?>'">View Details</button>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </main>
                </div>


            </div>
    </div>

    <!-- Header -->



    <!-- Footer Navigation -->
    <?php include '../../includes/components/footer.php'; ?>
    <script>
    // Check for active delivery on page load
    window.addEventListener('DOMContentLoaded', function() {
        checkActiveDelivery();
    });

    function viewActiveDelivery() {
        // Get the active delivery order ID from sessionStorage
        const activeDeliveryOrderId = sessionStorage.getItem('activeDelivery');
        
        if (activeDeliveryOrderId) {
            // Redirect to delivery in progress page with the order ID
            window.location.href = 'delivery-in-progress.php?order_id=' + activeDeliveryOrderId;
        } else {
            // If no active delivery found in session, clear the notice
            sessionStorage.removeItem('activeDelivery');
            sessionStorage.removeItem('deliveryStartTime');
            window.location.reload();
        }
    }

    function checkActiveDelivery() {
        const activeDelivery = sessionStorage.getItem('activeDelivery');
        const activeDeliveryNotice = document.getElementById('activeDeliveryNotice');
        const activeOrdersContainer = document.getElementById('active-orders');
        
        if (activeDelivery) {
            // Verify with server if this order is still actually active
            fetch('check-active-delivery.php?order_id=' + activeDelivery)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.is_active) {
                        // Order is still active, show notice
                        activeDeliveryNotice.style.display = 'block';
                        
                        // Disable all Accept Order buttons
                        const startButtons = document.querySelectorAll('.action-btn.btn-primary');
                        startButtons.forEach(button => {
                            if (button.textContent.includes('Accept Order')) {
                                button.disabled = true;
                                button.style.opacity = '0.5';
                                button.style.cursor = 'not-allowed';
                                button.textContent = 'Delivery in Progress';
                                button.onclick = function(e) {
                                    e.preventDefault();
                                    alert('You already have an active delivery in progress. Please complete your current delivery before accepting a new order.');
                                };
                            }
                        });
                        
                        // Add overlay to order cards
                        const orderCards = activeOrdersContainer.querySelectorAll('.order-card');
                        orderCards.forEach(card => {
                            card.style.opacity = '0.6';
                            card.style.pointerEvents = 'none';
                        });
                    } else {
                        // Order is completed or doesn't exist, clear session
                        sessionStorage.removeItem('activeDelivery');
                        sessionStorage.removeItem('deliveryStartTime');
                        activeDeliveryNotice.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error checking active delivery:', error);
                    // On error, clear session to be safe
                    sessionStorage.removeItem('activeDelivery');
                    sessionStorage.removeItem('deliveryStartTime');
                    activeDeliveryNotice.style.display = 'none';
                });
        }
    }

    function startDelivery(orderId) {
        // Check if there's already an active delivery
        const activeDelivery = sessionStorage.getItem('activeDelivery');
        
        if (activeDelivery) {
            alert('You already have an active delivery in progress. Please complete your current delivery before accepting a new order.');
            return;
        }
        
        // Confirm starting delivery
        if (confirm('Start delivery for Order #' + orderId + '?')) {
            // Send accept request to server to update order status to 'ready'
            fetch('handle-delivery-action.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'accept',
                    order_id: orderId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    alert('Order #' + orderId + ' accepted successfully! You cannot accept new orders until this delivery is completed.');
                    
                    // Set active delivery in session storage
                    sessionStorage.setItem('activeDelivery', orderId);
                    sessionStorage.setItem('deliveryStartTime', new Date().toISOString());
                    
                    // Redirect to delivery in progress page
                    window.location.href = 'delivery-in-progress.php?order_id=' + orderId;
                } else {
                    alert('Failed to accept order: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error accepting order:', error);
                alert('An error occurred while accepting the order. Please try again.');
            });
        }
    }

    function continueDelivery(orderId) {
        // Set active delivery in session storage
        sessionStorage.setItem('activeDelivery', orderId);
        
        // Redirect to delivery in progress page
        window.location.href = 'delivery-in-progress.php?order_id=' + orderId;
    }

    function filterOrders(type) {
        const activeOrders = document.getElementById('active-orders');
        const completedOrders = document.getElementById('completed-orders');
        const tabs = document.querySelectorAll('.filter-tab');

        tabs.forEach(tab => tab.classList.remove('active'));

        if (type === 'active') {
            activeOrders.style.display = 'flex';
            completedOrders.style.display = 'none';
            tabs[0].classList.add('active');
        } else {
            activeOrders.style.display = 'none';
            completedOrders.style.display = 'flex';
            tabs[1].classList.add('active');
        }
    }
    </script>
</body>

</html>