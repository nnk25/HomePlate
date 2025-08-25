<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard - HomeMade Delivery</title>
    <link rel="stylesheet" href="../assets/css/vars.css">
    <link rel="stylesheet" href="../assets/css/driver-dash.css"/>
</head>
<body>
    <?php
        require_once '../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("driver")) {
            header("Location: login.php");
            exit;
        }
    ?>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="driver-info">
                    <img src="/placeholder.svg?height=48&width=48" alt="Driver" class="driver-avatar">
                    <div class="driver-details">
                        <h3>Alex Johnson</h3>
                        <p>Driver ID: #DR2024</p>
                    </div>
                </div>
                <div class="status-toggle">
                    <div class="toggle-switch active" onclick="toggleStatus()">
                        <div class="toggle-slider"></div>
                    </div>
                    <span class="status-text status-online" id="statusText">Online</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Active Orders -->
            <section class="section">
                <h2 class="section-title">Active Orders</h2>
                <div class="card active-orders-card">
                    <div class="order-item">
                        <div class="order-info">
                            <h4>Order #1234</h4>
                            <p>Sarah's Kitchen → 123 Oak Street</p>
                        </div>
                        <span class="order-status status-pickup">Ready for Pickup</span>
                    </div>
                    <div class="order-item">
                        <div class="order-info">
                            <h4>Order #1235</h4>
                            <p>Mom's Recipes → 456 Pine Avenue</p>
                        </div>
                        <span class="order-status status-delivery">In Delivery</span>
                    </div>
                </div>
            </section>

            <!-- Earnings Summary -->
            <section class="section">
                <h2 class="section-title">Today's Earnings</h2>
                <div class="earnings-grid">
                    <div class="earnings-item">
                        <div class="earnings-amount">$127.50</div>
                        <div class="earnings-label">Total Earned</div>
                    </div>
                    <div class="earnings-item">
                        <div class="earnings-amount">12</div>
                        <div class="earnings-label">Deliveries</div>
                    </div>
                    <div class="earnings-item">
                        <div class="earnings-amount">$15.25</div>
                        <div class="earnings-label">Tips</div>
                    </div>
                </div>
            </section>

            <!-- Quick Access -->
            <section class="section">
                <h2 class="section-title">Quick Actions</h2>
                <div class="quick-actions">
                    <a href="orders.html" class="action-btn">
                        <svg class="action-icon" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 15a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v12z"/>
                        </svg>
                        <span class="action-text">View Orders</span>
                    </a>
                    <button class="action-btn">
                        <svg class="action-icon" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                        <span class="action-text">Report Issue</span>
                    </button>
                    <button class="action-btn">
                        <svg class="action-icon" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        <span class="action-text">Rate Customer</span>
                    </button>
                    <button class="action-btn">
                        <svg class="action-icon" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                        <span class="action-text">Contact Support</span>
                    </button>
                </div>
            </section>

            <!-- Notifications -->
            <section class="section">
                <h2 class="section-title">Recent Notifications</h2>
                <div class="card">
                    <div class="notification-item">
                        <svg class="notification-icon" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                        <div class="notification-content">
                            <h5>Order #1234 Ready</h5>
                            <p>Sarah's Kitchen - 2 minutes ago</p>
                        </div>
                    </div>
                    <div class="notification-item">
                        <svg class="notification-icon" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        <div class="notification-content">
                            <h5>5-Star Rating Received</h5>
                            <p>Great service! - 15 minutes ago</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer Navigation -->
    <nav class="footer-nav">
        <div class="nav-items">
            <a href="index.html" class="nav-item active">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="orders.html" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 15a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v12z"/>
                </svg>
                <span class="nav-text">Orders</span>
            </a>
            <a href="earnings.html" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                </svg>
                <span class="nav-text">Earnings</span>
            </a>
            <a href="profile.html" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <span class="nav-text">Profile</span>
            </a>
        </div>
    </nav>

    <script>
        function toggleStatus() {
            const toggle = document.querySelector('.toggle-switch');
            const statusText = document.getElementById('statusText');
            
            toggle.classList.toggle('active');
            
            if (toggle.classList.contains('active')) {
                statusText.textContent = 'Online';
                statusText.className = 'status-text status-online';
            } else {
                statusText.textContent = 'Offline';
                statusText.className = 'status-text status-offline';
            }
        }
    </script>
</body>
</html>