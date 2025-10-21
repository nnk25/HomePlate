<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earnings - HomeMade Delivery</title>
   <link rel="stylesheet" href="../assets/css/driver-earnings.css"/>
   <link rel="stylesheet" href="../assets/css/vars.css">
    <?php
        include "../includes/components/navbar.php";
        ?>
        <link rel="stylesheet" href="../assets/css/styles.css">

</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">Earnings</h1>
                <div class="period-selector">
                    <button class="period-btn active" onclick="changePeriod('today')">Today</button>
                    <button class="period-btn" onclick="changePeriod('week')">Week</button>
                    <button class="period-btn" onclick="changePeriod('month')">Month</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Earnings Summary -->
            <div class="earnings-summary">
                <div class="summary-card primary">
                    <div class="summary-amount">$127.50</div>
                    <div class="summary-label">Total Earned Today</div>
                    <div class="summary-change change-positive">+$23.75 from yesterday</div>
                </div>
                <div class="summary-card">
                    <div class="summary-amount">12</div>
                    <div class="summary-label">Deliveries Completed</div>
                    <div class="summary-change change-positive">+3 from yesterday</div>
                </div>
                <div class="summary-card">
                    <div class="summary-amount">$15.25</div>
                    <div class="summary-label">Tips Received</div>
                    <div class="summary-change change-positive">+$4.50 from yesterday</div>
                </div>
                <div class="summary-card">
                    <div class="summary-amount">$10.63</div>
                    <div class="summary-label">Average per Delivery</div>
                    <div class="summary-change change-positive">+$1.25 from yesterday</div>
                </div>
            </div>

            <!-- Weekly Chart -->
            <section class="section">
                <h2 class="section-title">Weekly Overview</h2>
                <div class="chart-container">
                    <div class="chart-placeholder">
                        📊 Earnings chart would be displayed here
                    </div>
                </div>
            </section>

            <!-- Daily Breakdown -->
            <section class="section">
                <h2 class="section-title">Recent Activity</h2>
                
                <div class="breakdown-card">
                    <div class="breakdown-header">
                        <div class="breakdown-date">Today - December 15, 2024</div>
                        <div class="breakdown-total">Rs:127.50</div>
                    </div>
                    <div class="breakdown-details">
                        <div class="detail-item">
                            <div class="detail-value">12</div>
                            <div class="detail-label">Deliveries</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">Rs:96.00</div>
                            <div class="detail-label">Base Pay</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">Rs:15.25</div>
                            <div class="detail-label">Tips</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">$16.25</div>
                            <div class="detail-label">Bonuses</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">6.2 hrs</div>
                            <div class="detail-label">Online Time</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">4.8⭐</div>
                            <div class="detail-label">Avg Rating</div>
                        </div>
                    </div>
                </div>

                <div class="breakdown-card">
                    <div class="breakdown-header">
                        <div class="breakdown-date">Yesterday - December 14, 2024</div>
                        <div class="breakdown-total">$103.75</div>
                    </div>
                    <div class="breakdown-details">
                        <div class="detail-item">
                            <div class="detail-value">9</div>
                            <div class="detail-label">Deliveries</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">$72.00</div>
                            <div class="detail-label">Base Pay</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">$10.75</div>
                            <div class="detail-label">Tips</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">$21.00</div>
                            <div class="detail-label">Bonuses</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">5.5 hrs</div>
                            <div class="detail-label">Online Time</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-value">4.9⭐</div>
                            <div class="detail-label">Avg Rating</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Payment Information -->
            <section class="section">
                <h2 class="section-title">Payment Information</h2>
                <div class="payment-info">
                    <div class="payment-method">
                        <div class="payment-icon">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>
                            </svg>
                        </div>
                        <div class="payment-details">
                            <h4>Bank Account</h4>
                            <p>People's Bank •••• 4567</p>
                        </div>
                    </div>
                    
                    <div class="next-payout">
                        <div class="payout-info">
                            <div>
                                <div class="payout-amount">$231.25</div>
                                <div class="payout-date">Next payout: Monday, Dec 18</div>
                            </div>
                            <button class="period-btn">Instant Pay</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer Navigation -->
    <nav class="footer-nav">
        <div class="nav-items">
            <a href="dashboard.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="orders.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 15a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v12z"/>
                </svg>
                <span class="nav-text">Orders</span>
            </a>
            <a href="earnings.php" class="nav-item active">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                </svg>
                <span class="nav-text">Earnings</span>
            </a>
            <a href="profile.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <span class="nav-text">Profile</span>
            </a>
        </div>
    </nav>

    <script>
        function changePeriod(period) {
            const buttons = document.querySelectorAll('.period-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            
            // Find and activate the clicked button
            const activeButton = Array.from(buttons).find(btn => 
                btn.textContent.toLowerCase() === period
            );
            if (activeButton) {
                activeButton.classList.add('active');
            }
            
            // Here you would typically update the data based on the selected period
            console.log('Period changed to:', period);
        }
    </script>
</body>
</html>