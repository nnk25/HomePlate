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
            header("Location: login.php");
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
                                                        <svg width='32' height='32' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                            <circle cx='9' cy='21' r='1'></circle>
                                                            <circle cx='20' cy='21' r='1'></circle>
                                                            <path d='M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6'></path>
                                                        </svg>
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
                                                        <svg width='32' height='32' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                            <rect x='1' y='4' width='22' height='16' rx='2' ry='2'></rect>
                                                            <line x1='1' y1='10' x2='23' y2='10'></line>
                                                        </svg>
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
                                                        <svg width='32' height='32' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                            <path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z'></path>
                                                            <line x1='12' y1='6' x2='12' y2='12'></line>
                                                            <line x1='12' y1='12' x2='15.5' y2='15.5'></line>
                                                        </svg>
                                                    </div>
                                                    <div class='stat-content'>
                                                        <h3 class='stat-title'>Hot Meal</h3>
                                                        <p class='stat-value' id='hot-meals'>{$mealIf[0]['name']}</p>
                                                        <p class='stat-label'>Trending item</p>
                                                    </div>
                                                </div>";
                }
            }                      

            $repeatCu = $admin->reapetCustomers();
            if($repeatCu['success'] ) {
                $repeatCustomers = $repeatCu['data'];                                                

            echo "                                   <!-- Repeat Customers Card -->
                                                <div class='stat-card'>
                                                    <div class='stat-icon repeat-icon'>
                                                        <svg width='32' height='32' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                            <path d='M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2'></path>
                                                            <circle cx='12' cy='7' r='4'></circle>
                                                            <path d='M16.5 3.5a2 2 0 1 1 0 4'></path>
                                                        </svg>
                                                    </div>
                                                    <div class='stat-content'>
                                                        <h3 class='stat-title'>Repeat Customers</h3>
                                                        <p class='stat-value' id='repeat-customers'>{$repeatCustomers[0]['repeat_customers']}</p>
                                                        <p class='stat-label'>Loyal users</p>
                                                    </div>
                                                </div>
            ";
            }

            $deliveryStatus = $admin->activeDeliveries();
            if($deliveryStatus['success']) {
                $deliveryStatus = $deliveryStatus['data'];
                echo "                                   <!-- Delivery Status Card -->
                                                <div class='stat-card'>
                                                    <div class='stat-icon delivery-icon'>
                                                        <svg width='32' height='32' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                            <rect x='2' y='6' width='20' height='12' rx='2'></rect>
                                                            <path d='M6 9v6'></path>
                                                            <path d='M18 9v6'></path>
                                                            <circle cx='6' cy='19' r='1'></circle>
                                                            <circle cx='18' cy='19' r='1'></circle>
                                                        </svg>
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
                                                        <svg width='32' height='32' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                            <path d='M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2'></path>
                                                            <circle cx='9' cy='7' r='4'></circle>
                                                            <path d='M23 21v-2a4 4 0 0 0-3-3.87'></path>
                                                            <path d='M16 3.13a4 4 0 0 1 0 7.75'></path>
                                                        </svg>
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
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="16"></line>
                            <line x1="8" y1="12" x2="16" y2="12"></line>
                        </svg>
                        Set Delivery Fee
                    </button>
                    <button class="btn-download" id="download-stats-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Export Stats
                    </button>
                    <button class="btn-download" id="view-server-health-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <rect x="4" y="6" width="8" height="12"></rect>
                            <circle cx="15.5" cy="12" r="1.5"></circle>
                            <circle cx="19.5" cy="12" r="1.5"></circle>
                        </svg>
                        Server Health
                    </button>
                    <button class="btn-download" id="view-business-summary-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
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
                'Orders Per Day': document.getElementById('orders-per-day').textContent,
                'Total Revenue': document.getElementById('total-revenue').textContent,
                'Hot Meals': document.getElementById('hot-meals').textContent,
                'Repeat Customers': document.getElementById('repeat-customers').textContent,
                'Active Deliveries': document.getElementById('active-deliveries').textContent,
                'Total Users': document.getElementById('total-users').textContent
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
                'Orders Per Day': document.getElementById('orders-per-day').textContent,
                'Total Revenue': document.getElementById('total-revenue').textContent,
                'Hot Meals': document.getElementById('hot-meals').textContent,
                'Repeat Customers': document.getElementById('repeat-customers').textContent,
                'Active Deliveries': document.getElementById('active-deliveries').textContent,
                'Total Users': document.getElementById('total-users').textContent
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
