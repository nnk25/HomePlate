<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate Admin - Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="/homeplate/assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/dashboard.css">
</head>
<body>
    <?php
        require_once __DIR__ . '/../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("admin")) {
            header("Location: index.php");
            exit;
        }
    ?>
    <?php
        include "../includes/components/navbar.php";
    ?>
    
    <div class="admin-container">
        <?php
            include "../includes/components/sidebar.php";
        ?>
        
        <!-- Main Content -->
        <main class="main-content">
            <header class="page-header">
                <h1 class="page-title">Dashboard</h1>
            </header>

            <!-- Dashboard Stats Section -->
            <div class="dashboard-stats">
                <!-- Total Users Card -->
                <div class="stat-card">
                    <div class="stat-icon users-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-title">Total Users</h3>
                        <p class="stat-value" id="total-users">0</p>
                        <p class="stat-label">Registered users</p>
                    </div>
                </div>

                <!-- Total Orders Card -->
                <div class="stat-card">
                    <div class="stat-icon orders-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-title">Total Orders</h3>
                        <p class="stat-value" id="total-orders">0</p>
                        <p class="stat-label">Completed orders</p>
                    </div>
                </div>

                <!-- Active Customers Card -->
                <div class="stat-card">
                    <div class="stat-icon customers-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-title">Active Customers</h3>
                        <p class="stat-value" id="active-customers">0</p>
                        <p class="stat-label">Currently active</p>
                    </div>
                </div>

                <!-- Total Chefs Card -->
                <div class="stat-card">
                    <div class="stat-icon chefs-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 13.87A4 4 0 0 1 7.41 6.5a5.11 5.11 0 0 1 9.18 0A4 4 0 0 1 18 13.87"></path>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-title">Total Chefs</h3>
                        <p class="stat-value" id="total-chefs">0</p>
                        <p class="stat-label">Registered chefs</p>
                    </div>
                </div>

                <!-- Total Drivers Card -->
                <div class="stat-card">
                    <div class="stat-icon drivers-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                            <path d="M6 9v6"></path>
                            <path d="M18 9v6"></path>
                            <circle cx="6" cy="19" r="1"></circle>
                            <circle cx="18" cy="19" r="1"></circle>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-title">Total Drivers</h3>
                        <p class="stat-value" id="total-drivers">0</p>
                        <p class="stat-label">Delivery agents</p>
                    </div>
                </div>

                <!-- Pending Orders Card -->
                <div class="stat-card">
                    <div class="stat-icon pending-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-title">Pending Orders</h3>
                        <p class="stat-value" id="pending-orders">0</p>
                        <p class="stat-label">Awaiting processing</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons Section -->
            <div class="actions-section">
                <h2 class="section-title">Export Data</h2>
                <div class="action-buttons">
                    <button class="btn-download" id="download-users-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Download Users Report
                    </button>
                    <button class="btn-download" id="download-orders-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Download Orders Report
                    </button>
                    <button class="btn-download" id="download-full-report-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Download Full Report
                    </button>
                </div>
            </div>

            <!-- Statistics Charts Section (UI Placeholder) -->
            <div class="charts-section">
                <div class="chart-container">
                    <h3 class="chart-title">Orders Trend</h3>
                    <div class="chart-placeholder">
                        <p>Chart will be implemented with CRUD functionality</p>
                    </div>
                </div>

                <div class="chart-container">
                    <h3 class="chart-title">User Distribution</h3>
                    <div class="chart-placeholder">
                        <p>Chart will be implemented with CRUD functionality</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Section -->
            <div class="recent-activity-section">
                <h2 class="section-title">Quick Links</h2>
                <div class="quick-links">
                    <a href="users.php" class="quick-link-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        Manage Users
                    </a>
                    <a href="orders.php" class="quick-link-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        View Orders
                    </a>
                    <a href="deliveries.php" class="quick-link-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                            <path d="M6 9v6"></path>
                            <path d="M18 9v6"></path>
                            <circle cx="6" cy="19" r="1"></circle>
                            <circle cx="18" cy="19" r="1"></circle>
                        </svg>
                        View Deliveries
                    </a>
                    <a href="categories.php" class="quick-link-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        Manage Categories
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Placeholder script for future CRUD functionality
        // Here you'll add the logic to fetch and display data
        
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize dashboard
            console.log('Dashboard loaded');
            
            // Add event listeners for download buttons
            document.getElementById('download-users-btn').addEventListener('click', function() {
                // Download users report - CRUD implementation
                console.log('Download users report clicked');
            });
            
            document.getElementById('download-orders-btn').addEventListener('click', function() {
                // Download orders report - CRUD implementation
                console.log('Download orders report clicked');
            });
            
            document.getElementById('download-full-report-btn').addEventListener('click', function() {
                // Download full report - CRUD implementation
                console.log('Download full report clicked');
            });
        });
    </script>
</body>
</html>
