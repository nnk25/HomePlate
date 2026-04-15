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

// Step 1: Connect to database
require_once '../../includes/Database.php';
$database = new Database();
$conn = $database->getConnection();

// Step 2: Get the logged-in driver's profile and account balance
// Note: delivery_agent_id references delivery_profiles.user_id, so we use user_id as driver_id
$driver_id = $logged_in_user_id;

$sql = "SELECT account_balance FROM delivery_profiles WHERE user_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->execute([$driver_id]);
$driver_profile = $stmt->fetch();

// Check if driver profile exists
if (!$driver_profile) {
    die("Delivery profile not found. Please complete your profile setup.");
}

// Get account balance from delivery_profiles table
$account_balance = $driver_profile['account_balance'];

// If account balance is null, set to 0
if ($account_balance == null) {
    $account_balance = 0;
}

// Step 3: Fetch recent completed deliveries for this driver
$sql = "SELECT 
    o.id,
    o.order_number,
    o.delivery_fee,
    o.order_status,
    o.created_at,
    o.actual_delivery_time,
    CONCAT(cp.first_name, ' ', cp.last_name) as customer_name,
    ckp.business_name as restaurant_name
FROM orders o
LEFT JOIN customer_profiles cp ON o.customer_id = cp.user_id
LEFT JOIN cook_profiles ckp ON o.cook_id = ckp.user_id
WHERE o.delivery_agent_id = ?
AND o.order_status = 'delivered'
ORDER BY o.actual_delivery_time DESC
LIMIT 10";

$stmt = $conn->prepare($sql);
$stmt->execute([$driver_id]);
$recent_deliveries = $stmt->fetchAll();

// Step 4: Calculate today's statistics
// First, get today's date (example: 2026-02-01)
$today_date = date('Y-m-d');

// Query to count deliveries and sum earnings for today only
$sql = "SELECT 
    COUNT(*) as deliveries_count,
    SUM(o.delivery_fee) as total_earnings
FROM orders o
WHERE o.delivery_agent_id = ?
AND o.order_status = 'delivered'
AND DATE(o.actual_delivery_time) = ?";

// Execute the query
$stmt = $conn->prepare($sql);
$stmt->execute([$driver_id, $today_date]);
$today_stats = $stmt->fetch();

// Get number of deliveries today
$today_deliveries = $today_stats['deliveries_count'];

// Get total earnings today
$today_earnings = $today_stats['total_earnings'];

// If no deliveries today, earnings will be null, so set to 0
if ($today_earnings == null) {
    $today_earnings = 0;
}

// Tips are not stored in database yet
// So we set tips to 0 for now
$today_tips = 0;
$tips_from_customers = 0;

// Step 5: Get weekly earnings (last 7 days)
// Initialize array to store earnings for each day
$week_earnings = [];

// Loop through last 7 days
for ($i = 6; $i >= 0; $i--) {
    // Calculate the date for each day
    $date = date('Y-m-d', strtotime("-$i days"));
    
    // Get day name (Mon, Tue, Wed, etc.)
    $day_name = date('D', strtotime("-$i days"));
    
    // Query to get earnings for this specific day
    $sql = "SELECT SUM(o.delivery_fee) as day_earnings
            FROM orders o
            WHERE o.delivery_agent_id = ?
            AND o.order_status = 'delivered'
            AND DATE(o.actual_delivery_time) = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$driver_id, $date]);
    $result = $stmt->fetch();
    
    // Get earnings for this day (if null, set to 0)
    $day_earnings = $result['day_earnings'];
    if ($day_earnings == null) {
        $day_earnings = 0;
    }
    
    // Add to week earnings array
    $week_earnings[] = [
        'label' => $day_name,
        'value' => $day_earnings
    ];
}

// Step 6: Get monthly earnings (last 4 weeks)
$month_earnings = [];

for ($i = 3; $i >= 0; $i--) {
    // Calculate start and end date for each week
    $week_start = date('Y-m-d', strtotime("-" . (($i + 1) * 7) . " days"));
    $week_end = date('Y-m-d', strtotime("-" . ($i * 7) . " days"));
    
    // Query to get earnings for this week
    $sql = "SELECT SUM(o.delivery_fee) as week_earnings
            FROM orders o
            WHERE o.delivery_agent_id = ?
            AND o.order_status = 'delivered'
            AND DATE(o.actual_delivery_time) BETWEEN ? AND ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$driver_id, $week_start, $week_end]);
    $result = $stmt->fetch();
    
    // Get earnings for this week (if null, set to 0)
    $week_earnings_value = $result['week_earnings'];
    if ($week_earnings_value == null) {
        $week_earnings_value = 0;
    }
    
    // Add to month earnings array
    $month_earnings[] = [
        'label' => 'Week ' . (4 - $i),
        'value' => $week_earnings_value
    ];
}

// Step 7: Get yearly earnings (last 12 months)
$year_earnings = [];

for ($i = 11; $i >= 0; $i--) {
    // Calculate year and month
    $year_month = date('Y-m', strtotime("-$i months"));
    
    // Get month name (Jan, Feb, Mar, etc.)
    $month_name = date('M', strtotime("-$i months"));
    
    // Query to get earnings for this month
    $sql = "SELECT SUM(o.delivery_fee) as month_earnings
            FROM orders o
            WHERE o.delivery_agent_id = ?
            AND o.order_status = 'delivered'
            AND DATE_FORMAT(o.actual_delivery_time, '%Y-%m') = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$driver_id, $year_month]);
    $result = $stmt->fetch();
    
    // Get earnings for this month (if null, set to 0)
    $month_earnings_value = $result['month_earnings'];
    if ($month_earnings_value == null) {
        $month_earnings_value = 0;
    }
    
    // Add to year earnings array
    $year_earnings[] = [
        'label' => $month_name,
        'value' => $month_earnings_value
    ];
}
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
                    <div style="text-align: right;">
                        <button style="background: rgba(255,255,255,0.2); border: 2px solid white; color: white; padding: 12px 24px; border-radius: 8px; font-size: 16px; cursor: pointer; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                            Withdraw Funds
                        </button>
                    </div>
                </div>
            </div>

            <!-- Earnings Overview -->
            <div class="earnings-section">
                <h2 class="section-title">Earnings Overview</h2>
                
                <div class="time-period-buttons">
                    <button class="period-btn active" onclick="updateChart('week')">This Week</button>
                    <button class="period-btn" onclick="updateChart('month')">This Month</button>
                    <button class="period-btn" onclick="updateChart('year')">This Year</button>
                </div>
    
                <div class="chart-container" id="chartContainer">
                    <!-- Chart bars will be generated by JavaScript -->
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
    
            <!-- Payment Information -->
            <div class="payment-info">
                <h2 class="section-title">Payment Information</h2>
                
                <div class="payment-grid">
                    <div class="payment-card">
                        <div class="payment-card-label">Bank Account Number</div>
                        <div class="payment-card-value">****-****-****-4829</div>
                        <div class="payment-details">
                            <p><strong>Bank Name:</strong> First National Bank</p>
                            <p><strong>Account Type:</strong> Checking</p>
                            <p><strong>Account Holder:</strong> John Anderson</p>
                        </div>
                    </div>
    
                    <div class="payment-card">
                        <div class="payment-card-label">Routing Number</div>
                        <div class="payment-card-value">021000021</div>
                        <div class="payment-details">
                            <p><strong>Last Updated:</strong> Jan 15, 2024</p>
                            <p><strong>Status:</strong> Verified</p>
                            <p><a href="#" style="color: #fff; text-decoration: underline;">Update Payment Method</a></p>
                        </div>
                    </div>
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
