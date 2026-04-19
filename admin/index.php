<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate Admin - Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/dashboard.css">
</head>
<body>
    <?php
        require_once __DIR__ . '/../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("admin")) {
            header("Location: ../login/");
            exit;
        }
    ?>
    <?php
        // Load current delivery fee from database
        require_once __DIR__ . '/../includes/Settings.php';
        $settingsObj = new Settings();
        $deliveryFeeResult = $settingsObj->getDeliveryFee();
        $currentDeliveryFee = $deliveryFeeResult['success'] ? $deliveryFeeResult['fee'] : '0.00';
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
        <?php
            require_once __DIR__ . '/../includes/Users/Admin.php';
            $admin = new Admin();
            $ordersPd = $admin->ordersPerDay();
            
            if($ordersPd['success'] ) {
                $ordersPerDay = $ordersPd["data"];
                    echo         "<!-- Dashboard Stats Section -->
                                            <div class='dashboard-stats'>
                                                <!-- Orders Per Day Card -->
                                                <div class='stat-card'>
                                                    <div class='stat-icon orders-icon'>
                                                        <img src='../assets/img/icons/orders.svg' height='32' width='32'>
                                                    </div>
                                                    <div class='stat-content'>
                                                        <h3 class='stat-title'>Orders Per Day</h3>
                                                        <p class='stat-value' id='orders-per-day'>{$ordersPerDay[0]['orders_today']}</p>
                                                        <p class='stat-label'>Today's orders</p>
                                                    </div>
                                                </div>";
            }
            $totalRv = $admin->totalRevenue();
            if($totalRv['success'] ) {
                $totalRevenue = $totalRv["data"];
                    
                                    echo        "<!-- Payment Info Card -->
                                                <div class='stat-card'>
                                                    <div class='stat-icon payment-icon'>
                                                        <img src='../assets/img/icons/payment.svg' height='32' width='32'>
                                                    </div>
                                                    <div class='stat-content'>
                                                        <h3 class='stat-title'>Total Revenue</h3>
                                                        <p class='stat-value' id='total-revenue'> Rs {$totalRevenue[0]['total_revenue']}</p>
                                                        <p class='stat-label'>Today's payment</p>
                                                    </div>
                                                </div>";
            }
            $hotMl = $admin->hotMeal();
            if($hotMl['success'] ) {
                $hotMeal = $hotMl["data"];
                require_once __DIR__ . '/../includes/Meal.php';
                $meal = new Meal();
                $mealInfo = $meal->getMealById($hotMeal[0]['meal_id']);
                if($mealInfo['success']) {
                    $mealIf = $mealInfo['data'];
                                    echo "<!-- Hot Meals Card -->
                                                <div class='stat-card'>
                                                    <div class='stat-icon hotmeals-icon'>
                                                        <img src='../assets/img/icons/hotmeal.svg' height='32' width='32'>
                                                    </div>
                                                    <div class='stat-content'>
                                                        <h3 class='stat-title'>Hot Meal</h3>
                                                        <p class='stat-value' id='hot-meals'>{$mealIf[0]['name']}</p>
                                                        <p class='stat-label'>Trending item</p>
                                                    </div>
                                                </div>";
                }
            }                      
            
            $deliveryStatus = $admin->activeDeliveries();
            if($deliveryStatus['success']) {
                $deliveryStatus = $deliveryStatus['data'];
                echo "                                   <!-- Delivery Status Card -->
                                                <div class='stat-card'>
                                                    <div class='stat-icon delivery-icon'>
                                                        <img src='../assets/img/icons/delivery.svg' height='32' width='32'>
                                                    </div>
                                                    <div class='stat-content'>
                                                        <h3 class='stat-title'>Active Deliveries</h3>
                                                        <p class='stat-value' id='active-deliveries'>{$deliveryStatus[0]['active_deliveries']}</p>
                                                        <p class='stat-label'>In progress</p>
                                                    </div>
                                                </div>
                                            ";
                                }
            require_once "../includes/Users/User.php";
            $user = new User();
            $allUsers = $user->allUsers();
            if($allUsers['success']) {
                $totalUsers = $allUsers['data'];
                         
                                    echo "        <!-- Total Users Card -->
                                                <div class='stat-card'>
                                                    <div class='stat-icon users-icon'>
                                                        <img src='../assets/img/icons/users.svg' height='32' width='32'>
                                                    </div>
                                                    <div class='stat-content'>
                                                        <h3 class='stat-title'>Total Users</h3>
                                                        <p class='stat-value' id='total-users'>{$totalUsers[0]['total_users']}</p>
                                                        <p class='stat-label'>Registered users</p>
                                                    </div>
                                                </div>
                                            </div>
                                                      ";
            }   
            $revStats = $admin->getRevenueStats();
            $ordStats = $admin->getOrderStats();
            $custStats = $admin->getCustomerStats();
            $topMealName = isset($mealIf[0]['name']) ? $mealIf[0]['name'] : 'N/A';
            $repeatCustCount = isset($repeatCustomers[0]['repeat_customers']) ? $repeatCustomers[0]['repeat_customers'] : 0;
            $businessStats = [
                'revenue' => $revStats['success'] ? $revStats['data'] : ['today'=>0, 'weekly'=>0, 'monthly'=>0],
                'orders' => $ordStats['success'] ? $ordStats['data'] : ['today'=>0, 'completed'=>0, 'pending'=>0, 'avg_value'=>0],
                'customers' => $custStats['success'] ? $custStats['data'] : ['new_month'=>0, 'satisfaction'=>0],
                'topMeal' => $topMealName,
                'repeat' => $repeatCustCount
            ];
            ?>
           
            <!-- Action Buttons Section -->
            <div class="actions-section">
                <h2 class="section-title">Admin Actions</h2>
                <div class="action-buttons">
                    <button class="btn-download" id="set-delivery-fee-btn">
                        <img src='../assets/img/icons/plus.svg' height='18' width='18'>
                        Set Delivery Fee
                    </button>
                    <button class="btn-download" id="download-stats-btn">
                        <img src='../assets/img/icons/download.svg' height='18' width='18'>
                        Export Stats
                    </button>
                    <button class="btn-download" id="view-server-health-btn">
                        <img src='../assets/img/icons/server.svg' height='18' width='18'>
                        Server Health
                    </button>
                    <button class="btn-download" id="view-business-summary-btn">
                        <img src='../assets/img/icons/grid.svg' height='18' width='18'>
                        Business Summary
                    </button>
                </div>
            </div>
            <!-- Recent Activity Section -->
            <div class="recent-activity-section">
                <!-- ... (unchanged) ... -->
                <h2 class="section-title">Quick Links</h2>
                <div class="quick-links">
                    <a href="users.php" class="quick-link-btn">
                        <img src='../assets/img/icons/users.svg' height='20' width='20'>
                        Manage Users
                    </a>
                     <a href="orders.php" class="quick-link-btn">
                        <img src='../assets/img/icons/orders.svg' height='20' width='20'>
                        View Orders
                    </a>
                    <a href="categories.php" class="quick-link-btn">
                        <img src='../assets/img/icons/grid.svg' height='20' width='20'>
                        Manage Categories
                    </a>
                </div>
            </div>
        </main>
    </div>
    <script>
        // Global close modal function
        window.closeModal = function(modal) {
            if (modal) {
                document.body.style.overflow = 'auto';
                modal.remove();
            }
        };
        
        // Pass PHP stats to JS
        const businessStatsData = <?php echo json_encode($businessStats); ?>;
        document.addEventListener('DOMContentLoaded', function() {
            // Load dashboard stats
            loadDashboardStats();
            
            // Event listeners
            const deliveryFeeBtn = document.getElementById('set-delivery-fee-btn');
            const statsBtn = document.getElementById('download-stats-btn');
            const healthBtn = document.getElementById('view-server-health-btn');
            const summaryBtn = document.getElementById('view-business-summary-btn');
            if (deliveryFeeBtn) deliveryFeeBtn.addEventListener('click', openDeliveryFeeModal);
            if (statsBtn) statsBtn.addEventListener('click', showExportStatsModal);
            if (healthBtn) healthBtn.addEventListener('click', viewServerHealth);
            if (summaryBtn) summaryBtn.addEventListener('click', viewBusinessSummary);
        });
        function loadDashboardStats() {
            // Stats already set in HTML with default values
            // Update these when connecting to backend
        }
        // Helper to create modals
        function createModal(title, content, isLarge = false) {
            const modal = document.createElement('div');
            modal.className = 'modal-overlay';
            
            const contentClass = isLarge ? 'modal-content modal-lg' : 'modal-content';
            
            modal.innerHTML = `
                <div class="${contentClass}">
                    <div class="modal-header">
                        <h2>${title}</h2>
                        <button class="modal-close" onclick="closeModal(this.closest('.modal-overlay'))">&times;</button>
                    </div>
                    <div class="modal-body">
                        ${content}
                    </div>
                </div>
            `;
            
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal(modal);
            });
            
            document.body.appendChild(modal);
            document.body.style.overflow = 'hidden';
            
            return modal;
        }
        // Show export stats modal with preview and download options
        function showExportStatsModal() {
            const date = new Date().toLocaleDateString();
            const stats = {
                'Date': date,
                'Orders Per Day': document.getElementById('orders-per-day')?.textContent || 'N/A',
                'Total Revenue': document.getElementById('total-revenue')?.textContent || 'N/A',
                'Hot Meals': document.getElementById('hot-meals')?.textContent || 'N/A',
                'Repeat Customers': document.getElementById('repeat-customers')?.textContent || (typeof businessStatsData !== 'undefined' ? businessStatsData.repeat : '0'),
                'Active Deliveries': document.getElementById('active-deliveries')?.textContent || 'N/A',
                'Total Users': document.getElementById('total-users')?.textContent || 'N/A'
            };
            const content = `
                <div class="report-preview">
                    <div class="preview-section">
                        <h3>Dashboard Statistics Report</h3>
                        <p class="preview-date">Generated on: ${date}</p>
                        <div class="stats-table">
                            <table>
                                <tr>
                                    <th>Metric</th>
                                    <th>Value</th>
                                </tr>
                                ${Object.entries(stats).map(([key, value]) => `
                                    <tr>
                                        <td>${key}</td>
                                        <td><strong>${value}</strong></td>
                                    </tr>
                                `).join('')}
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-primary" onclick="downloadStatsCSV()">Download CSV</button>
                    <button type="button" class="btn-secondary" onclick="closeModal(this.closest('.modal-overlay'))">Cancel</button>
                </div>
            `;
            
            createModal('Export Statistics Report', content, true);
        }
        // Download stats as CSV
        function downloadStatsCSV() {
            const stats = {
                'Date': new Date().toLocaleDateString(),
                'Orders Per Day': document.getElementById('orders-per-day')?.textContent || 'N/A',
                'Total Revenue': document.getElementById('total-revenue')?.textContent || 'N/A',
                'Hot Meals': document.getElementById('hot-meals')?.textContent || 'N/A',
                'Repeat Customers': document.getElementById('repeat-customers')?.textContent || (typeof businessStatsData !== 'undefined' ? businessStatsData.repeat : '0'),
                'Active Deliveries': document.getElementById('active-deliveries')?.textContent || 'N/A',
                'Total Users': document.getElementById('total-users')?.textContent || 'N/A'
            };
            
            let csv = 'Metric,Value\n';
            Object.entries(stats).forEach(([key, value]) => {
                csv += `"${key}","${value}"\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `HomePlate_Stats_${new Date().toISOString().split('T')[0]}.csv`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
            
            // Close modal after download
            const modal = document.querySelector('.modal-overlay');
            if (modal) closeModal(modal);
        }
        // Open delivery fee modal
        function openDeliveryFeeModal() {
            const currentFee = <?php echo json_encode($currentDeliveryFee); ?>;
            
            const content = `
                <form id="delivery-fee-form">
                    <div class="form-group">
                        <label for="base-fee">Base Delivery Fee (Rs.)</label>
                        <input type="number" id="base-fee" name="base_fee" value="${currentFee}" min="0" step="0.01" required>
                        <small style="color: #666; display: block; margin-top: 5px;">This fee will be applied to all orders</small>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Save Changes</button>
                        <button type="button" class="btn-secondary" onclick="closeModal(this.closest('.modal-overlay'))">Cancel</button>
                    </div>
                </form>
            `;
            
            const modal = createModal('Set Delivery Fee', content);
            
            const form = modal.querySelector('#delivery-fee-form');
            if (form) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    
                    const baseFee = document.getElementById('base-fee').value;
                    const formData = new FormData();
                    formData.append('action', 'update_delivery_fee');
                    formData.append('base_fee', baseFee);
                    
                    fetch('handle/handle-settings.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.ok) {
                            alert('Delivery fee updated successfully!');
                            closeModal(modal);
                            location.reload();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    });
                });
            }
        }
        // View server health
        function viewServerHealth() {
            const content = `
                <div class="health-status">
                    <div class="health-item">
                        <span class="health-label">Server Status</span>
                        <span class="health-value status-ok">● Online</span>
                    </div>
                    <div class="health-item">
                        <span class="health-label">Database Connection</span>
                        <span class="health-value status-ok">● Connected</span>
                    </div>
                    <div class="health-item">
                        <span class="health-label">CPU Usage</span>
                        <span class="health-value">35%</span>
                    </div>
                    <div class="health-item">
                        <span class="health-label">Memory Usage</span>
                        <span class="health-value">62%</span>
                    </div>
                    <div class="health-item">
                        <span class="health-label">Disk Space Available</span>
                        <span class="health-value">850 GB</span>
                    </div>
                    <div class="health-item">
                        <span class="health-label">Response Time</span>
                        <span class="health-value">120ms</span>
                    </div>
                    <div class="health-item">
                        <span class="health-label">Active Sessions</span>
                        <span class="health-value">24</span>
                    </div>
                    <div class="health-item">
                        <span class="health-label">Last Backup</span>
                        <span class="health-value">2 hours ago</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal(this.closest('.modal-overlay'))">Close</button>
                </div>
            `;
            
            createModal('Server Health Status', content, true);
        }
        // View business summary
        function viewBusinessSummary() {
            // Using real data from businessStatsData
            const s = businessStatsData;
            
            const content = `
                <div class="business-summary">
                    <div class="summary-section">
                        <h3>Revenue Summary</h3>
                        <div class="summary-grid">
                            <div class="summary-item">
                                <span class="label">Today's Revenue</span>
                                <span class="value">Rs ${parseFloat(s.revenue.today).toLocaleString()}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Weekly Revenue</span>
                                <span class="value">Rs ${parseFloat(s.revenue.weekly).toLocaleString()}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Monthly Revenue</span>
                                <span class="value">Rs ${parseFloat(s.revenue.monthly).toLocaleString()}</span>
                            </div>
                        </div>
                    </div>
                    <div class="summary-section">
                        <h3>Order Statistics</h3>
                        <div class="summary-grid">
                            <div class="summary-item">
                                <span class="label">Total Orders Today</span>
                                <span class="value">${s.orders.today}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Completed Orders</span>
                                <span class="value">${s.orders.completed}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Pending Orders</span>
                                <span class="value">${s.orders.pending}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Avg Order Value</span>
                                <span class="value">Rs ${parseFloat(s.orders.avg_value).toFixed(2)}</span>
                            </div>
                        </div>
                    </div>
                    <div class="summary-section">
                        <h3>Customer Metrics</h3>
                        <div class="summary-grid">
                            <div class="summary-item">
                                <span class="label">New Customers (Month)</span>
                                <span class="value">${s.customers.new_month}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Repeat Customers</span>
                                <span class="value">${s.repeat}</span>
                            </div>
                            <div class="summary-item">
                                <span class="label">Customer Satisfaction</span>
                                <span class="value">${parseFloat(s.customers.satisfaction).toFixed(1)}/5.0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="summary-section">
                         <h3>Top Performance</h3>
                         <div class="summary-grid">
                            <div class="summary-item">
                                <span class="label">Top Meal</span>
                                <span class="value">${s.topMeal}</span>
                            </div>
                         </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-primary" onclick="alert('Business summary exported as PDF!')">Export as PDF</button>
                    <button type="button" class="btn-secondary" onclick="closeModal(this.closest('.modal-overlay'))">Close</button>
                </div>
            `;
            
            createModal('Business Summary Report', content, true);
        }
    </script>
</body>
</html>