<?php
session_start();
require_once("../../includes/Auth.php");

// Check authentication
$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    header('Location: ../../login/index.php');
    exit;
}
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
                                <div class="status-toggle" style="display:flex;align-items:center;gap:8px;">
                                    <label class="switch">
                                        <input type="checkbox" id="ordersStatusToggle">
                                        <span class="slider"></span>
                                    </label>
                                    <span class="status-text" id="ordersStatusText">Offline</span>
                                </div>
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
                                <button type="button" class="notice-btn" onclick="window.HomePlateDriver && window.HomePlateDriver.viewActiveDelivery()">
                                    View Active Delivery
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <main class="main-content">
                        <div class="container">
                            <div id="active-orders" class="orders-container">
                                <p style="text-align:center;padding:24px;color:#666;">Loading orders…</p>
                            </div>
                            <div id="completed-orders" class="orders-container" style="display: none;">
                                <p style="text-align:center;padding:24px;color:#666;">Loading…</p>
                            </div>
                        </div>
                    </main>
                </div>


            </div>
    </div>

    <!-- Header -->



    <!-- Footer Navigation -->
    <?php include '../../includes/components/footer.php'; ?>
    <script src="../../assets/js/driver/driver-orders.js"></script>
</body>

</html>