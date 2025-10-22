<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Deliveries - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/driver/orders/view-deliveries.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <?php
                include "../../includes/components/navbar.php";
                ?>

    <?php include '../../includes/components/driver_sidebar.php'; ?>
</head>
<body>
    <!-- Navigation Bar -->
    <!-- <nav class="navbar">
        <div class="navbar-brand">🍽️ HomePlate</div>
        <div class="navbar-menu">
            <a href="driver-profile.html">Profile</a>
            <a href="view-deliveries.html" class="active">Deliveries</a>
            <a href="earnings.html">Earnings</a>
            <a href="notifications.html">Notifications</a>
            <button class="logout-btn" onclick="logout()">Logout</button>
        </div>
    </nav> -->

    <!-- Main Container -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">My Deliveries</h1>
            <div class="header-stats">
                <div class="header-stat">
                    <span class="stat-label">Active</span>
                    <span class="stat-value">3</span>
                </div>
                <div class="header-stat">
                    <span class="stat-label">Completed Today</span>
                    <span class="stat-value">12</span>
                </div>
                <div class="header-stat">
                    <span class="stat-label">Earnings Today</span>
                    <span class="stat-value">$84.50</span>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section">
            <div class="filter-group">
                <input type="text" class="search-input" placeholder="Search by order ID or customer name...">
                <i class="fas fa-search search-icon"></i>
            </div>
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="pending">Pending</button>
                <button class="filter-btn" data-filter="in-progress">In Progress</button>
                <button class="filter-btn" data-filter="completed">Completed</button>
                <button class="filter-btn" data-filter="cancelled">Cancelled</button>
            </div>
        </div>

        <!-- Deliveries List -->
        <div class="deliveries-container">
            <!-- Delivery Card 1 -->
            <div class="delivery-card pending">
                <div class="delivery-header">
                    <div class="delivery-id">
                        <span class="order-id">#ORD-2024-001</span>
                        <span class="status-badge pending">Pending</span>
                    </div>
                    <div class="delivery-time">
                        <i class="fas fa-clock"></i>
                        <span>2:30 PM</span>
                    </div>
                </div>

                <div class="delivery-content">
                    <div class="delivery-info">
                        <div class="info-row">
                            <span class="info-label">Customer:</span>
                            <span class="info-value">John Smith</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Pickup:</span>
                            <span class="info-value">Downtown Restaurant, Main St</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Delivery:</span>
                            <span class="info-value">123 Oak Avenue, Apt 4B</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Distance:</span>
                            <span class="info-value">2.5 km</span>
                        </div>
                    </div>

                    <div class="delivery-amount">
                        <span class="amount-label">Earning</span>
                        <span class="amount-value">$8.50</span>
                    </div>
                </div>

                <div class="delivery-actions">
                    <button class="action-btn btn-primary">Accept Delivery</button>
                    <button class="action-btn btn-secondary">View Details</button>
                </div>
            </div>

            <!-- Delivery Card 2 -->
            <div class="delivery-card in-progress">
                <div class="delivery-header">
                    <div class="delivery-id">
                        <span class="order-id">#ORD-2024-002</span>
                        <span class="status-badge in-progress">In Progress</span>
                    </div>
                    <div class="delivery-time">
                        <i class="fas fa-clock"></i>
                        <span>1:15 PM</span>
                    </div>
                </div>

                <div class="delivery-content">
                    <div class="delivery-info">
                        <div class="info-row">
                            <span class="info-label">Customer:</span>
                            <span class="info-value">Sarah Johnson</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Pickup:</span>
                            <span class="info-value">Italian Bistro, Park Road</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Delivery:</span>
                            <span class="info-value">456 Elm Street, Suite 200</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Distance:</span>
                            <span class="info-value">3.2 km</span>
                        </div>
                    </div>

                    <div class="delivery-amount">
                        <span class="amount-label">Earning</span>
                        <span class="amount-value">$10.25</span>
                    </div>
                </div>

                <div class="delivery-actions">
                    <button class="action-btn btn-primary">Complete Delivery</button>
                    <button class="action-btn btn-secondary">View Details</button>
                </div>
            </div>

            <!-- Delivery Card 3 -->
            <div class="delivery-card in-progress">
                <div class="delivery-header">
                    <div class="delivery-id">
                        <span class="order-id">#ORD-2024-003</span>
                        <span class="status-badge in-progress">In Progress</span>
                    </div>
                    <div class="delivery-time">
                        <i class="fas fa-clock"></i>
                        <span>12:45 PM</span>
                    </div>
                </div>

                <div class="delivery-content">
                    <div class="delivery-info">
                        <div class="info-row">
                            <span class="info-label">Customer:</span>
                            <span class="info-value">Michael Chen</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Pickup:</span>
                            <span class="info-value">Asian Fusion Kitchen, Harbor St</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Delivery:</span>
                            <span class="info-value">789 Pine Road, Downtown</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Distance:</span>
                            <span class="info-value">1.8 km</span>
                        </div>
                    </div>

                    <div class="delivery-amount">
                        <span class="amount-label">Earning</span>
                        <span class="amount-value">$7.75</span>
                    </div>
                </div>

                <div class="delivery-actions">
                    <button class="action-btn btn-primary">Complete Delivery</button>
                    <button class="action-btn btn-secondary">View Details</button>
                </div>
            </div>

            <!-- Delivery Card 4 - Completed -->
            <div class="delivery-card completed">
                <div class="delivery-header">
                    <div class="delivery-id">
                        <span class="order-id">#ORD-2024-004</span>
                        <span class="status-badge completed">Completed</span>
                    </div>
                    <div class="delivery-time">
                        <i class="fas fa-clock"></i>
                        <span>11:30 AM</span>
                    </div>
                </div>

                <div class="delivery-content">
                    <div class="delivery-info">
                        <div class="info-row">
                            <span class="info-label">Customer:</span>
                            <span class="info-value">Emma Wilson</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Pickup:</span>
                            <span class="info-value">Burger Palace, Central Ave</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Delivery:</span>
                            <span class="info-value">321 Maple Drive, Residential</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Distance:</span>
                            <span class="info-value">2.1 km</span>
                        </div>
                    </div>

                    <div class="delivery-amount">
                        <span class="amount-label">Earning</span>
                        <span class="amount-value">$9.00</span>
                    </div>
                </div>

                <div class="delivery-actions">
                    <button class="action-btn btn-secondary">View Details</button>
                    <button class="action-btn btn-secondary">Rate Customer</button>
                </div>
            </div>

            <!-- Delivery Card 5 - Completed -->
            <div class="delivery-card completed">
                <div class="delivery-header">
                    <div class="delivery-id">
                        <span class="order-id">#ORD-2024-005</span>
                        <span class="status-badge completed">Completed</span>
                    </div>
                    <div class="delivery-time">
                        <i class="fas fa-clock"></i>
                        <span>10:15 AM</span>
                    </div>
                </div>

                <div class="delivery-content">
                    <div class="delivery-info">
                        <div class="info-row">
                            <span class="info-label">Customer:</span>
                            <span class="info-value">David Brown</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Pickup:</span>
                            <span class="info-value">Sushi Master, Waterfront</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Delivery:</span>
                            <span class="info-value">555 Cedar Lane, Office Complex</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Distance:</span>
                            <span class="info-value">4.0 km</span>
                        </div>
                    </div>

                    <div class="delivery-amount">
                        <span class="amount-label">Earning</span>
                        <span class="amount-value">$12.00</span>
                    </div>
                </div>

                <div class="delivery-actions">
                    <button class="action-btn btn-secondary">View Details</button>
                    <button class="action-btn btn-secondary">Rate Customer</button>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <!-- <div class="pagination">
            <button class="pagination-btn" disabled>&lt; Previous</button>
            <span class="pagination-info">Page 1 of 5</span>
            <button class="pagination-btn">Next &gt;</button>
        </div> -->
    </div>
     <?php include '../../includes/components/footer.php'; ?>
    <script>
        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const filter = this.dataset.filter;
                filterDeliveries(filter);
            });
        });

        function filterDeliveries(filter) {
            const cards = document.querySelectorAll('.delivery-card');
            cards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'block';
                } else {
                    card.style.display = card.classList.contains(filter) ? 'block' : 'none';
                }
            });
        }

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.delivery-card');
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(searchTerm) ? 'block' : 'none';
            });
        });

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'delivery-login.html';
            }
        }
    </script>
</body>
</html>
