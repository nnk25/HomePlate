<?php 
    require_once '../../includes/Auth.php'; 
    $auth = new Auth();
    $userSession = $auth->isLoggedIn("customer");
    if(!$userSession) {
        header("Location: ../../../login");
        exit();
    }
    
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate - My Orders</title>
    <link rel="stylesheet" href="../../assets/css/customer/orders.css">
</head>
<body>
        <?php include '../../includes/components/searchnav.php'; ?>
    <div class="container">
        <div class="header">
            <h1>My Orders</h1>
            <p class="subtitle">Track and manage all your orders</p>
        </div>

        <!-- Tab Navigation -->
        <div class="tabs-container">
            <button class="tab-btn active" data-tab="pending">Pending</button>
            <button class="tab-btn" data-tab="active">Active</button>
            <button class="tab-btn" data-tab="completed">Completed</button>
            <button class="tab-btn" data-tab="cancelled">Cancelled</button>
        </div>

        <!-- Orders List -->
        <div class="orders-wrapper">

            <?php
                require_once '../../includes/Order.php';;
                $orderObj = new Order();
                $customerId = $userSession['user_id'];
                try {
                    $pendingOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "pending")["data"];
                    $confirmedOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "confirmed")["data"];
                    $preparingOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "preparing")["data"];
                    $readyOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "ready")["data"];
                    $pickedupOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "picked_up")["data"];
                    $deliveredOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "delivered")["data"];
                    $cancelledOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "cancelled")["data"];
                } catch(Exception $e) {
                    echo "<p class='error-message'>Error fetching orders: " . $e->getMessage() . "</p>";
                }

            ?>

            <!-- Pending Orders -->
            <div id="pending" class="tab-content active">
                <div class="orders-container">

                <?php
                    foreach($pendingOrders as $pendingOrder) {
                        $date = new DateTime($pendingOrder['created_at']);
                        $orderItems = $orderObj->getOrderItemsByOrderId($pendingOrder['id'])["data"];
                        print_r($orderItems);
                        echo "
                        <div class='order-card' onclick='openModal(this)'>
                        <img src='../../uploads/meals/default-meal.png' alt=''>
                        <div class='order-info'>
                            <span class='order-date'>{$date->format("M j, Y")}</span>
                            <div class='order-header'>
                                <span class='order-number'>#{$pendingOrder["order_number"]}</span>
                                <span class='order-status-badge status-pending'>Pending</span>
                            </div>
                            <p class='order-chef'>Chef {$pendingOrder["cook_name"]}</p>
                            <p class='order-items'>";
                            foreach($orderItems as $orderItem) {
                                echo $orderItem['meal_name'] . "";
                            }
                            echo "</p>
                            <div class='order-footer'>
                                <span class='order-price'>Rs.{$pendingOrder["total_amount"]}</span>
                            </div>
                        </div>
                        <div class='order-data' style='display:none;' data-order='{'id':'ORD001','items':'Chicken Tikka Masala, Basmati Rice','chef':'Chef Maria','status':'Pending','address':'123 Main St, Apt 4B, New York, NY','subtotal':23.99,'delivery':2.00,'total':25.99}'></div>
                    </div>
                        ";
                    }

                ?>
                    

                </div>
                <div class="pagination">
                    <button class="pagination-btn" onclick="changePagePending(0)" disabled>← Previous</button>
                    <button class="pagination-btn active">1</button>
                    <button class="pagination-btn" onclick="changePagePending(1)">Next →</button>
                </div>
            </div>

            <!-- Active Orders -->
            <div id="active" class="tab-content">
                <div class="orders-container">
                    <div class="order-card" onclick="openModal(this)">
                        <img src="../../uploads/meals/default-meal.png" alt="Butter Chicken">
                        <div class="order-info">
                            <div class="order-header">
                                <span class="order-number">#ORD003</span>
                                <span class="order-date">Jan 19, 2024</span>
                                <span class="order-status-badge status-confirmed">Confirmed</span>
                            </div>
                            <p class="order-chef">Chef Rajesh</p>
                            <p class="order-items">Butter Chicken, Naan Bread</p>
                            <div class="order-footer">
                                <span class="order-price">$28.75</span>
                                <button class="btn-action-small" onclick="trackOrder('ORD003', event)">Track</button>
                            </div>
                        </div>
                        <div class="order-data" style="display:none;" data-order='{"id":"ORD003","items":"Butter Chicken, Naan Bread","chef":"Chef Rajesh","status":"Confirmed","address":"789 Pine Rd, Apt 5C, New York, NY","subtotal":26.75,"delivery":2.00,"total":28.75}'></div>
                    </div>
                </div>
                <div class="pagination">
                    <button class="pagination-btn" disabled>← Previous</button>
                    <button class="pagination-btn active">1</button>
                    <button class="pagination-btn">Next →</button>
                </div>
            </div>

            <!-- Completed Orders -->
            <div id="completed" class="tab-content">
                <div class="orders-container">
                    <div class="order-card" onclick="openModal(this)">
                        <img src="../../uploads/meals/default-meal.png" alt="Garlic Naan">
                        <div class="order-info">
                            <div class="order-header">
                                <span class="order-number">#ORD006</span>
                                <span class="order-date">Jan 15, 2024</span>
                                <span class="order-status-badge status-completed">Completed</span>
                            </div>
                            <p class="order-chef">Chef Priya</p>
                            <p class="order-items">Garlic Naan, Paneer Tikka</p>
                            <div class="order-footer">
                                <span class="order-price">$24.99</span>
                                <button class="btn-action-small btn-reorder" onclick="reorder('ORD006', event)">Reorder</button>
                            </div>
                        </div>
                        <div class="order-data" style="display:none;" data-order='{"id":"ORD006","items":"Garlic Naan, Paneer Tikka","chef":"Chef Priya","status":"Completed","address":"999 Cedar Ln, Apt 6F, New York, NY","subtotal":22.99,"delivery":2.00,"total":24.99}'></div>
                    </div>

                </div>
                <div class="pagination">
                    <button class="pagination-btn" disabled>← Previous</button>
                    <button class="pagination-btn active">1</button>
                    <button class="pagination-btn">Next →</button>
                </div>
            </div>

            <!-- Cancelled Orders -->
            <div id="cancelled" class="tab-content">
                <div class="orders-container">
                    <div class="order-card" onclick="openModal(this)">
                        <img src="../../uploads/meals/default-meal.png" alt="Quinoa Buddha Bowl">
                        <div class="order-info">
                            <div class="order-header">
                                <span class="order-number">#ORD009</span>
                                <span class="order-date">Jan 8, 2024</span>
                                <span class="order-status-badge status-cancelled">Cancelled</span>
                            </div>
                            <p class="order-chef">Chef Sophie</p>
                            <p class="order-items">Quinoa Buddha Bowl</p>
                            <div class="order-footer">
                                <span class="order-price">$19.99</span>
                            </div>
                        </div>
                        <div class="order-data" style="display:none;" data-order='{"id":"ORD009","items":"Quinoa Buddha Bowl","chef":"Chef Sophie","status":"Cancelled","address":"333 Willow Rd, Apt 9I, New York, NY","subtotal":17.99,"delivery":2.00,"total":19.99}'></div>
                    </div>
                </div>
                <div class="pagination">
                    <button class="pagination-btn" disabled>← Previous</button>
                    <button class="pagination-btn active">1</button>
                    <button class="pagination-btn">Next →</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Detail Modal -->
    <div class="modal" id="orderModal">
        <div class="modal-content">
            <button class="modal-close" id="closeModal">&times;</button>
            <div class="modal-header">
                <h2 id="modalTitle">Order Details</h2>
            </div>
            <div class="modal-body">
                <div class="detail-section">
                    <h3>Order Items</h3>
                    <div id="modalItems" class="item-list"></div>
                </div>
                <div class="detail-section">
                    <h3>Chef Information</h3>
                    <p id="modalChef" class="detail-text"></p>
                </div>
                <div class="detail-section">
                    <h3>Delivery Address</h3>
                    <p id="modalAddress" class="detail-text"></p>
                </div>
                <div class="detail-section">
                    <h3>Price Breakdown</h3>
                    <div class="detail-item">
                        <span>Subtotal</span>
                        <span id="modalSubtotal">$0.00</span>
                    </div>
                    <div class="detail-item">
                        <span>Delivery Fee</span>
                        <span id="modalDelivery">$0.00</span>
                    </div>
                    <div class="detail-item total">
                        <span>Total</span>
                        <span id="modalTotal">$0.00</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <script src="../../assets/js/customer/orders.js"></script>
</body>
</html>
