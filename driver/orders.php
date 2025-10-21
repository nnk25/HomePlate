<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - HomeMade Delivery</title>
  <link rel="stylesheet" href="../assets/css/driver-orders.css"/>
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
                <h1 class="page-title">Orders</h1>
                <div class="filter-tabs">
                    <button class="filter-tab active" onclick="filterOrders('active')">Active</button>
                    <button class="filter-tab" onclick="filterOrders('completed')">Completed</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Active Orders -->
              <?php 
                         //include_once("../includes/Database.php");
                         // $db = new Database();
                         // $sql = "SELECT orders.*,customer_profiles.*,customer_addresses.* FROM orders 
                           //     INNER JOIN customer_profiles ON orders.id = customer_profiles.user_id
                             //   INNER JOIN customer_addresses ON customer_profiles.id = customer_addresses.customer_id";
                               // $result = $db->runQuery($sql);
                 ?>   
            <div id="active-orders">
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">Order #1234</div>
                            <div class="order-time">Placed 15 minutes ago</div>
                        </div>
                        <span class="order-status status-pickup">Ready for Pickup</span>
                    </div>
                    
                    
                    <div class="order-details">
                        <div class="restaurant-info">
                            <img src="/placeholder.svg?height=40&width=40" alt="Restaurant" class="restaurant-avatar">
                            <div class="restaurant-name">Radeesh's Kitchen</div>
                        </div>
                        
                        <div class="customer-info">
                            <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                            <span class="info-text">Migara</span>
                        </div>
                        
                        <div class="customer-info">
                            <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                            <span class="info-text">123 Kaluthara</span>
                        </div>
                        
                        <div class="customer-info">
                            <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                            </svg>
                            <span class="info-text">0716195816</span>
                        </div>
                    </div>
                    
                    <div class="order-items">
                        <div class="item-list">
                            2 x Homemade Lasagna<br>
                            1 x Caesar Salad<br>
                            1 x Garlic Bread
                        </div>
                    </div>
                    
                    <div class="earnings-info">
                        <div class="earnings-amount">Rs/=120.50 + Tips</div>
                        <div class="distance-info">2.3 miles • 8 min drive</div>
                    </div>
                    
                    <div class="order-actions">
                        <button class="action-btn btn-secondary">Call Customer</button>
                        <button class="action-btn btn-primary">Start Pickup</button>
                    </div>
                </div>



                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">Order #1235</div>
                            <div class="order-time">Picked up 5 minutes ago</div>
                        </div>
                        <span class="order-status status-delivery">In Delivery</span>
                    </div>
                    
                    <div class="order-details">
                        <div class="restaurant-info">
                            <img src="/placeholder.svg?height=40&width=40" alt="Restaurant" class="restaurant-avatar">
                            <div class="restaurant-name">Mom's Recipes</div>
                        </div>
                        
                        <div class="customer-info">
                            <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                            <span class="info-text">Kavindu</span>
                        </div>
                        
                        <div class="customer-info">
                            <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                            <span class="info-text">45 Rathnapura</span>
                        </div>
                    </div>
                    
                    <div class="order-items">
                        <div class="item-list">
                            1x Chicken Pot Pie<br>
                            1x Apple Pie Slice<br>
                            1x Iced Tea
                        </div>
                    </div>
                    
                    <div class="earnings-info">
                        <div class="earnings-amount">Rs/= 800.75 + Tips</div>
                        <div class="distance-info">1.8 miles • 6 min drive</div>
                    </div>
                    
                    <div class="order-actions">
                        <button class="action-btn btn-secondary">Call Customer</button>
                        <button class="action-btn btn-primary">Mark Delivered</button>
                    </div>
                </div>
            </div>

            

            <!-- Completed Orders (Hidden by default) -->
            <div id="completed-orders" style="display: none;">
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">Order #1233</div>
                            <div class="order-time">Completed 2 hours ago</div>
                        </div>
                        <span class="order-status status-completed">Delivered</span>
                    </div>
                    
                    <div class="order-details">
                        <div class="restaurant-info">
                            <img src="/placeholder.svg?height=40&width=40" alt="Restaurant" class="restaurant-avatar">
                            <div class="restaurant-name">Grandma's Kitchen</div>
                        </div>
                        
                        <div class="customer-info">
                            <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                            <span class="info-text">Michael Johnson</span>
                        </div>
                    </div>
                    
                    <div class="order-items">
                        <div class="item-list">
                            1x Beef Stew<br>
                            1x Cornbread<br>
                            1x Chocolate Cake
                        </div>
                    </div>
                    
                    <div class="earnings-info">
                        <div class="earnings-amount">Rs/= 15.25 (including Rs/= 3.50 tip)</div>
                        <div class="distance-info">3.1 miles • Rating: ⭐⭐⭐⭐⭐</div>
                    </div>
                </div>
            </div>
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
            <a href="orders.php" class="nav-item active">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 15a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v12z"/>
                </svg>
                <span class="nav-text">Orders</span>
            </a>
            <a href="earnings.php" class="nav-item">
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
        function filterOrders(type) {
            const activeOrders = document.getElementById('active-orders');
            const completedOrders = document.getElementById('completed-orders');
            const tabs = document.querySelectorAll('.filter-tab');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            
            if (type === 'active') {
                activeOrders.style.display = 'block';
                completedOrders.style.display = 'none';
                tabs[0].classList.add('active');
            } else {
                activeOrders.style.display = 'none';
                completedOrders.style.display = 'block';
                tabs[1].classList.add('active');
            }
        }
    </script>
</body>
</html>