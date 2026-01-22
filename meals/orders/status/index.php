<?php
    if(empty($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - FreshBites</title>
    <link rel="stylesheet" href="../../../assets/css/customer/order-status.css">
    
</head>
<body>
    <?php include '../../../includes/components/searchnav.php' ?>

    <div class="container">
        <!-- Order Info Section -->
        <div class="order-info">
            <div class="order-header">
                <div class="order-id">Order #FB-2024-0156</div>
                <div class="eta"> 15-20 min</div>
            </div>

            <!-- Progress Tracker -->
            <div class="progress-tracker">
                <div class="progress-line">
                    <div class="progress-fill"></div>
                </div>
                
                <div class="progress-step">
                    <div class="step-icon completed">✓</div>
                    <div class="step-label">Order Confirmed</div>
                </div>
                
                <div class="progress-step">
                    <div class="step-icon completed">✓</div>
                    <div class="step-label">Being Prepared</div>
                </div>
                
                <div class="progress-step">
                    <div class="step-icon active">🚗</div>
                    <div class="step-label active">Out for Delivery</div>
                </div>
                
                <div class="progress-step">
                    <div class="step-icon pending">📦</div>
                    <div class="step-label">Delivered</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Map Section -->
            <div class="map-section">
                <div class="map-placeholder">
                    <div class="pickup-pin" title="Chef's Kitchen">🏠</div>
                    <div class="driver-pin" title="Driver Location">🚗</div>
                    <div class="dropoff-pin" title="Your Location">📍</div>
                    <div class="map-content">
                        <h3>Live Tracking Map</h3>
                        <p>Your driver is on the way!</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Driver Card -->
                <div class="driver-card">
                    <div class="driver-info">
                        <div class="driver-avatar">MJ</div>
                        <div class="driver-details">
                            <h3>Mike Johnson</h3>
                            <p>Honda Civic • ABC-123</p>
                        </div>
                    </div>
                    <div class="driver-actions">
                        <button class="btn btn-primary">📞 Call</button>
                        <button class="btn btn-outline">💬 Message</button>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <div class="summary-header">
                        <h3>Order Summary</h3>
                        <button class="toggle-btn">Hide ▲</button>
                    </div>
                    
                    <div class="order-items">
                        <div class="order-item">
                            <div class="item-info">
                                <div class="item-name">Grilled Chicken Bowl</div>
                                <div class="item-quantity">Qty: 1</div>
                            </div>
                            <div class="item-price">$12.99</div>
                        </div>
                        <div class="order-item">
                            <div class="item-info">
                                <div class="item-name">Caesar Salad</div>
                                <div class="item-quantity">Qty: 1</div>
                            </div>
                            <div class="item-price">$8.50</div>
                        </div>
                        <div class="order-item">
                            <div class="item-info">
                                <div class="item-name">Fresh Lemonade</div>
                                <div class="item-quantity">Qty: 2</div>
                            </div>
                            <div class="item-price">$6.00</div>
                        </div>
                    </div>

                    <div class="summary-totals">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <span>$27.49</span>
                        </div>
                        <div class="total-row">
                            <span>Delivery Fee</span>
                            <span>$2.99</span>
                        </div>
                        <div class="total-row">
                            <span>Tax</span>
                            <span>$2.44</span>
                        </div>
                        <div class="total-row final">
                            <span>Total</span>
                            <span>$32.92</span>
                        </div>
                    </div>

                    <button class="btn btn-primary" style="width: 100%;">🔄 Reorder</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Sticky Bottom -->
    <div class="mobile-sticky">
        <div class="mobile-actions">
            <button class="btn btn-primary">📞 Contact Driver</button>
            <button class="btn btn-outline">❓ Help</button>
        </div>
    </div>
</body>
</html>
