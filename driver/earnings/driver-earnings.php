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

// Show all errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../includes/Users/Driver.php';
$driverObj = new Driver();
$summaryResult = $driverObj->getEarningsSummary((int) $logged_in_user_id);
if (!$summaryResult['success']) {
    die($summaryResult['message'] ?? 'Unable to load earnings');
}
$summary = $summaryResult['data'];
$account_balance = $summary['account_balance'];
$recent_deliveries = $summary['recent_deliveries'];
$today_deliveries = $summary['today_deliveries'];
$today_earnings = $summary['today_earnings'];
$today_tips = $summary['today_tips'];
$tips_from_customers = $summary['tips_from_customers'];
$week_earnings = $summary['week_earnings'];
$month_earnings = $summary['month_earnings'];
$year_earnings = $summary['year_earnings'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earnings Dashboard - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/driver/driver-earnings.css">
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css">
</head>
<body>
    <!-- Sidebar Navigation
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">🍽️ HomePlate</div>
            <button class="sidebar-close" onclick="toggleSidebar()">✕</button>
        </div>
        <nav class="sidebar-nav">
            <a href="deliverer-profile.html" class="sidebar-link">
                <span class="sidebar-icon">🚚</span>
                <span class="sidebar-text">My Profile</span>
            </a>
            <a href="deliverer-deliveries.html" class="sidebar-link">
                <span class="sidebar-icon">📦</span>
                <span class="sidebar-text">Deliveries</span>
            </a>
            <a href="deliverer-earnings.html" class="sidebar-link active">
                <span class="sidebar-icon">💰</span>
                <span class="sidebar-text">Earnings</span>
            </a>
            <hr class="sidebar-divider">
            <button class="sidebar-link logout-link" onclick="logout()">
                <span class="sidebar-icon">🚪</span>
                <span class="sidebar-text">Logout</span>
            </button>
        </nav>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div> -->

    <?php include '../../includes/components/navbar.php'; ?>
    <div style="display: flex; width: 100%;">
        <?php include '../../includes/components/driver_sidebar.php'; ?>

        <div class="main-container" style="width: calc(100% - 220px); margin-left: 220px;">
            <!-- Page Title -->
            <h1 class="page-title">Earnings Dashboard</h1>
    
            <!-- Today's Stats -->
            <div class="today-stats">
                <div class="stat-card">
                    <div class="stat-card-icon">💵</div>
                    <div class="stat-card-label">Today's Earnings</div>
                    <div class="stat-card-value">Rs. <?php echo number_format($today_earnings, 2); ?></div>
                    <div class="stat-card-subtext">From <?php echo $today_deliveries; ?> deliveries</div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-card-icon">📦</div>
                    <div class="stat-card-label">Deliveries Today</div>
                    <div class="stat-card-value"><?php echo $today_deliveries; ?></div>
                    <div class="stat-card-subtext">All completed</div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-card-icon">🎁</div>
                    <div class="stat-card-label">Tips Received</div>
                    <div class="stat-card-value">Rs. <?php echo number_format($today_tips, 2); ?></div>
                    <div class="stat-card-subtext">From <?php echo $tips_from_customers; ?> customers</div>
                </div>
            </div>
    
            <!-- Account Balance Section -->
            <div class="account-balance-section" style="background: linear-gradient(135deg, #3bb44a 0%, #2d8a39 100%); border-radius: 15px; padding: 30px; margin-bottom: 30px; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="margin: 0 0 10px 0; font-size: 18px; opacity: 0.9;">Account Balance</h3>
                        <div style="font-size: 42px; font-weight: bold; margin: 10px 0;">Rs. <?php echo number_format($account_balance, 2); ?></div>
                        <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 14px;">Available for withdrawal</p>
                    </div>
                   
                </div>
            </div>


    
            <!-- Recent Deliveries -->
            <div class="recent-deliveries">
                <h2 class="section-title">Recent Deliveries</h2>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Restaurant</th>
                                <th>Delivery Fee</th>
                                <th>Tip</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Check if we have any deliveries to show
                            if (!empty($recent_deliveries)): 
                            ?>
                                <?php 
                                // Loop through each delivery and display it
                                foreach ($recent_deliveries as $delivery): 
                                ?>
                                    <?php
                                        // Get delivery fee from database (default to 0 if not set)
                                        $delivery_fee = $delivery['delivery_fee'];
                                        if ($delivery_fee == null) {
                                            $delivery_fee = 0;
                                        }
                                        
                                        // Tip is not in database yet, so set it to 0
                                        $tip = 0;
                                        
                                        // Calculate total earnings for this delivery
                                        $total = $delivery_fee + $tip;
                                        
                                        // Format the delivery date
                                        // Use actual delivery time if available, otherwise use created date
                                        if ($delivery['actual_delivery_time'] != null) {
                                            $delivery_date = $delivery['actual_delivery_time'];
                                        } else {
                                            $delivery_date = $delivery['created_at'];
                                        }
                                        
                                        // Convert date string to DateTime object
                                        $date_obj = new DateTime($delivery_date);
                                        $today = new DateTime();
                                        
                                        // Check if delivery was today
                                        if ($date_obj->format('Y-m-d') === $today->format('Y-m-d')) {
                                            // If today, show "Today, 2:30 PM"
                                            $formatted_date = 'Today, ' . $date_obj->format('g:i A');
                                        } else {
                                            // If not today, show "Jan 31, 2:30 PM"
                                            $formatted_date = $date_obj->format('M d, g:i A');
                                        }
                                        
                                        // Get customer name, show "N/A" if not available
                                        $customer_name = $delivery['customer_name'];
                                        if ($customer_name == null) {
                                            $customer_name = 'N/A';
                                        }
                                        
                                        // Get restaurant name, show "N/A" if not available
                                        $restaurant_name = $delivery['restaurant_name'];
                                        if ($restaurant_name == null) {
                                            $restaurant_name = 'N/A';
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($delivery['order_number']); ?></td>
                                        <td><?php echo htmlspecialchars($customer_name); ?></td>
                                        <td><?php echo htmlspecialchars($restaurant_name); ?></td>
                                        <td>Rs. <?php echo number_format($delivery_fee, 2); ?></td>
                                        <td>Rs. <?php echo number_format($tip, 2); ?></td>
                                        <td>Rs. <?php echo number_format($total, 2); ?></td>
                                        <td><span class="status-badge status-completed">Completed</span></td>
                                        <td><?php echo $formatted_date; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 30px; color: #666;">
                                        No recent deliveries found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
    
           
        </div>

    </div>

    <!-- Main Content -->
    <?php include '../../includes/components/footer.php'; ?>

    <script>
        // Chart data from database
        const chartData = {
            week: <?php echo json_encode($week_earnings); ?>,
            month: <?php echo json_encode($month_earnings); ?>,
            year: <?php echo json_encode($year_earnings); ?>
        };

        function updateChart(period) {
            document.querySelectorAll('.period-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            const data = chartData[period];
            const maxValue = Math.max(...data.map(d => d.value));
            const container = document.getElementById('chartContainer');
            
            // If maxValue is 0 (no earnings), show a message
            if (maxValue === 0) {
                container.innerHTML = '<div style="text-align: center; padding: 50px; color: #666;">No earnings data available for this period</div>';
                return;
            }
            
            container.innerHTML = data.map(item => {
                const height = (item.value / maxValue) * 100;
                // Ensure minimum visible height if value > 0
                const displayHeight = item.value > 0 ? Math.max(height, 5) : 0;
                return `
                    <div class="chart-bar" style="height: ${displayHeight}%;" title="Rs. ${item.value}">
                        <div class="chart-bar-value">Rs. ${item.value}</div>
                        <div class="chart-bar-label">${item.label}</div>
                    </div>
                `;
            }).join('');
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }

        // Initialize chart on page load
        window.addEventListener('DOMContentLoaded', () => {
            // Simulate click on week button to properly trigger updateChart
            const weekBtn = document.querySelector('.period-btn');
            if (weekBtn) {
                weekBtn.click();
            }
        });
    </script>
</body>
</html>
