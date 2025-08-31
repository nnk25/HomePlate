<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Orders Management - HomeMade Delivery</title>
    <link rel="stylesheet" href="../assets/css/chef/dashboard.css">
</head>
<body>
    <?php include '../includes/components/navbar.php'; ?>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h1 class="page-title">Orders</h1>
                <div class="header-actions">
                    <div class="notification-bell" onclick="toggleNotifications()">
                        🔔
                        <div class="notification-badge">3</div>
                    </div>
                    <select class="sort-dropdown" onchange="sortOrders(this.value)">
                        <option value="newest">Sort by Newest</option>
                        <option value="oldest">Sort by Oldest</option>
                        <option value="highest">Sort by Highest Value</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <div class="filter-tab active" onclick="filterOrders('all')">All Orders</div>
            <div class="filter-tab" onclick="filterOrders('pending')">Pending</div>
            <div class="filter-tab" onclick="filterOrders('in-progress')">In Progress</div>
            <div class="filter-tab" onclick="filterOrders('completed')">Completed</div>
            <div class="filter-tab" onclick="filterOrders('cancelled')">Cancelled</div>
            <div class="filter-tab" onclick="filterOrders('ready')">Ready</div>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <input type="text" class="search-bar" placeholder="Search by customer name or order ID..." oninput="searchOrders(this.value)">
        </div>

        <!-- New Order Alert -->
        <div class="new-order-alert" id="newOrderAlert">
            <div class="alert-icon">🎉</div>
            <div>
                <strong>New Order Received!</strong> Order #ORD-2024-001 from Sarah Johnson
            </div>
        </div>

        <!-- Orders Grid -->
        <div class="orders-grid" id="ordersGrid">
            <!-- Current Orders Column -->
            <div class="orders-column">
                <div class="column-header">
                    <h3 class="column-title">Current Orders</h3>
                    <p class="column-subtitle">Active orders in progress</p>
                </div>

                <!-- Order Card 1 - Pending -->
                <div class="order-card new-order" data-status="pending" onclick="openOrderDetails('ORD-2024-001')">
                    <div class="order-header">
                        <div>
                            <div class="order-id">#ORD-2024-001</div>
                            <div class="order-time">2 minutes ago</div>
                        </div>
                        <div class="status-badge status-pending">Pending</div>
                    </div>
                    
                    <div class="customer-info">
                        <div class="customer-name">Sarah Johnson</div>
                        <div class="delivery-address">123 Oak Street, Downtown...</div>
                    </div>
                    
                    <div class="order-summary">
                        <div class="meal-item">
                            <span class="meal-name">Chicken Tikka Masala</span>
                            <span class="meal-quantity">x2</span>
                        </div>
                        <div class="meal-item">
                            <span class="meal-name">Garlic Naan</span>
                            <span class="meal-quantity">x3</span>
                        </div>
                        <div class="meal-item">
                            <span class="meal-name">Basmati Rice</span>
                            <span class="meal-quantity">x1</span>
                        </div>
                    </div>
                    
                    <div class="order-total">
                        <span class="total-label">Total</span>
                        <span class="total-amount">$42.50</span>
                    </div>
                </div>

                <!-- Order Card 2 - In Progress -->
                <div class="order-card" data-status="in-progress" onclick="openOrderDetails('ORD-2024-002')">
                    <div class="order-header">
                        <div>
                            <div class="order-id">#ORD-2024-002</div>
                            <div class="order-time">15 minutes ago</div>
                        </div>
                        <div class="status-badge status-in-progress">In Progress</div>
                    </div>
                    
                    <div class="customer-info">
                        <div class="customer-name">Mike Chen</div>
                        <div class="delivery-address">456 Pine Avenue, Midtown...</div>
                    </div>
                    
                    <div class="order-summary">
                        <div class="meal-item">
                            <span class="meal-name">Margherita Pizza</span>
                            <span class="meal-quantity">x1</span>
                        </div>
                        <div class="meal-item">
                            <span class="meal-name">Caesar Salad</span>
                            <span class="meal-quantity">x1</span>
                        </div>
                    </div>
                    
                    <div class="order-total">
                        <span class="total-label">Total</span>
                        <span class="total-amount">$28.75</span>
                    </div>
                </div>

                <!-- Order Card 3 - Ready -->
                <div class="order-card" data-status="ready" onclick="openOrderDetails('ORD-2024-004')">
                    <div class="order-header">
                        <div>
                            <div class="order-id">#ORD-2024-004</div>
                            <div class="order-time">5 minutes ago</div>
                        </div>
                        <div class="status-badge status-ready">Ready</div>
                    </div>
                    
                    <div class="customer-info">
                        <div class="customer-name">Alex Rodriguez</div>
                        <div class="delivery-address">321 Cedar Lane, Westside...</div>
                    </div>
                    
                    <div class="order-summary">
                        <div class="meal-item">
                            <span class="meal-name">Butter Chicken</span>
                            <span class="meal-quantity">x1</span>
                        </div>
                        <div class="meal-item">
                            <span class="meal-name">Jasmine Rice</span>
                            <span class="meal-quantity">x1</span>
                        </div>
                    </div>
                    
                    <div class="order-total">
                        <span class="total-label">Total</span>
                        <span class="total-amount">$24.90</span>
                    </div>
                </div>
            </div>

            <!-- Past Orders Column -->
            <div class="orders-column">
                <div class="column-header">
                    <h3 class="column-title">Past Orders</h3>
                    <p class="column-subtitle">Completed and cancelled orders</p>
                </div>

                <!-- Order Card 4 - Completed -->
                <div class="order-card" data-status="completed" onclick="openOrderDetails('ORD-2024-003')">
                    <div class="order-header">
                        <div>
                            <div class="order-id">#ORD-2024-003</div>
                            <div class="order-time">1 hour ago</div>
                        </div>
                        <div class="status-badge status-completed">Completed</div>
                    </div>
                    
                    <div class="customer-info">
                        <div class="customer-name">Emma Davis</div>
                        <div class="delivery-address">789 Maple Drive, Uptown...</div>
                    </div>
                    
                    <div class="order-summary">
                        <div class="meal-item">
                            <span class="meal-name">Quinoa Buddha Bowl</span>
                            <span class="meal-quantity">x2</span>
                        </div>
                        <div class="meal-item">
                            <span class="meal-name">Green Smoothie</span>
                            <span class="meal-quantity">x1</span>
                        </div>
                    </div>
                    
                    <div class="order-total">
                        <span class="total-label">Total</span>
                        <span class="total-amount">$35.20</span>
                    </div>
                </div>

                <!-- Order Card 5 - Completed -->
                <div class="order-card" data-status="completed" onclick="openOrderDetails('ORD-2024-005')">
                    <div class="order-header">
                        <div>
                            <div class="order-id">#ORD-2024-005</div>
                            <div class="order-time">2 hours ago</div>
                        </div>
                        <div class="status-badge status-completed">Completed</div>
                    </div>
                    
                    <div class="customer-info">
                        <div class="customer-name">David Kim</div>
                        <div class="delivery-address">654 Birch Street, Eastside...</div>
                    </div>
                    
                    <div class="order-summary">
                        <div class="meal-item">
                            <span class="meal-name">Thai Green Curry</span>
                            <span class="meal-quantity">x1</span>
                        </div>
                        <div class="meal-item">
                            <span class="meal-name">Coconut Rice</span>
                            <span class="meal-quantity">x1</span>
                        </div>
                    </div>
                    
                    <div class="order-total">
                        <span class="total-label">Total</span>
                        <span class="total-amount">$31.45</span>
                    </div>
                </div>

                <!-- Order Card 6 - Cancelled -->
                <div class="order-card" data-status="cancelled" onclick="openOrderDetails('ORD-2024-006')">
                    <div class="order-header">
                        <div>
                            <div class="order-id">#ORD-2024-006</div>
                            <div class="order-time">3 hours ago</div>
                        </div>
                        <div class="status-badge status-cancelled">Cancelled</div>
                    </div>
                    
                    <div class="customer-info">
                        <div class="customer-name">Lisa Thompson</div>
                        <div class="delivery-address">987 Elm Avenue, Southside...</div>
                    </div>
                    
                    <div class="order-summary">
                        <div class="meal-item">
                            <span class="meal-name">Mediterranean Wrap</span>
                            <span class="meal-quantity">x2</span>
                        </div>
                    </div>
                    
                    <div class="order-total">
                        <span class="total-label">Total</span>
                        <span class="total-amount">$18.60</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State (hidden by default) -->
        <div class="empty-state" id="emptyState" style="display: none;">
            <div class="empty-illustration">📋</div>
            <h3 class="empty-title">No new orders right now</h3>
            <p class="empty-text">You'll see them here as soon as they come in. Take a break and check back soon!</p>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal-overlay" id="orderModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Order Details</h2>
                <button class="close-btn" onclick="closeOrderDetails()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="detail-section">
                    <h3 class="section-title">Order Information</h3>
                    <p><strong>Order ID:</strong> #ORD-2024-001</p>
                    <p><strong>Customer:</strong> Sarah Johnson</p>
                    <p><strong>Phone:</strong> (555) 123-4567</p>
                    <p><strong>Delivery Address:</strong> 123 Oak Street, Downtown, City 12345</p>
                    <p><strong>Special Instructions:</strong> Please ring the doorbell twice. Leave at door if no answer.</p>
                </div>

                <div class="detail-section">
                    <h3 class="section-title">Order Items</h3>
                    <div class="meal-item">
                        <span class="meal-name">Chicken Tikka Masala</span>
                        <span class="meal-quantity">x2 - $24.00</span>
                    </div>
                    <div class="meal-item">
                        <span class="meal-name">Garlic Naan</span>
                        <span class="meal-quantity">x3 - $12.00</span>
                    </div>
                    <div class="meal-item">
                        <span class="meal-name">Basmati Rice</span>
                        <span class="meal-quantity">x1 - $4.50</span>
                    </div>
                    <div class="order-total">
                        <span class="total-label">Subtotal: $40.50</span>
                    </div>
                    <div class="order-total">
                        <span class="total-label">Delivery Fee: $2.00</span>
                    </div>
                    <div class="order-total">
                        <span class="total-label"><strong>Total: $42.50</strong></span>
                    </div>
                </div>

                <div class="detail-section">
                    <h3 class="section-title">Driver Information</h3>
                    <p><strong>Driver:</strong> Alex Rodriguez</p>
                    <p><strong>Phone:</strong> (555) 987-6543</p>
                    <p><strong>ETA:</strong> 25 minutes</p>
                </div>

                <div class="detail-section">
                    <h3 class="section-title">Order Timeline</h3>
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="timeline-time">2:30 PM</div>
                            <div class="timeline-text">Order placed</div>
                        </div>
                        <div class="timeline-item completed">
                            <div class="timeline-time">2:32 PM</div>
                            <div class="timeline-text">Order accepted by chef</div>
                        </div>
                        <div class="timeline-item pending">
                            <div class="timeline-time">Pending</div>
                            <div class="timeline-text">Food preparation</div>
                        </div>
                        <div class="timeline-item pending">
                            <div class="timeline-time">Pending</div>
                            <div class="timeline-text">Ready for pickup</div>
                        </div>
                        <div class="timeline-item pending">
                            <div class="timeline-time">Pending</div>
                            <div class="timeline-text">Out for delivery</div>
                        </div>
                        <div class="timeline-item pending">
                            <div class="timeline-time">Pending</div>
                            <div class="timeline-text">Delivered</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Filter functionality
        function filterOrders(status) {
            const tabs = document.querySelectorAll('.filter-tab');
            const orders = document.querySelectorAll('.order-card');
            const emptyState = document.getElementById('emptyState');
            const ordersGrid = document.getElementById('ordersGrid');
            
            // Update active tab
            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');
            
            let visibleCount = 0;
            
            orders.forEach(order => {
                const orderStatus = order.dataset.status;
                if (status === 'all' || orderStatus === status) {
                    order.style.display = 'block';
                    visibleCount++;
                } else {
                    order.style.display = 'none';
                }
            });
            
            // Show/hide empty state
            if (visibleCount === 0) {
                ordersGrid.style.display = 'none';
                emptyState.style.display = 'block';
            } else {
                ordersGrid.style.display = 'grid';
                emptyState.style.display = 'none';
            }
        }

        // Search functionality
        function searchOrders(query) {
            const orders = document.querySelectorAll('.order-card');
            const emptyState = document.getElementById('emptyState');
            const ordersGrid = document.getElementById('ordersGrid');
            let visibleCount = 0;
            
            orders.forEach(order => {
                const orderId = order.querySelector('.order-id').textContent.toLowerCase();
                const customerName = order.querySelector('.customer-name').textContent.toLowerCase();
                
                if (orderId.includes(query.toLowerCase()) || customerName.includes(query.toLowerCase())) {
                    order.style.display = 'block';
                    visibleCount++;
                } else {
                    order.style.display = 'none';
                }
            });
            
            // Show/hide empty state
            if (visibleCount === 0 && query.length > 0) {
                ordersGrid.style.display = 'none';
                emptyState.style.display = 'block';
                emptyState.querySelector('.empty-title').textContent = 'No orders found';
                emptyState.querySelector('.empty-text').textContent = `No orders match "${query}". Try searching with a different term.`;
            } else {
                ordersGrid.style.display = 'grid';
                emptyState.style.display = 'none';
                emptyState.querySelector('.empty-title').textContent = 'No new orders right now';
                emptyState.querySelector('.empty-text').textContent = "You'll see them here as soon as they come in. Take a break and check back soon!";
            }
        }

        // Sort functionality
        function sortOrders(sortBy) {
            const ordersGrid = document.getElementById('ordersGrid');
            const orders = Array.from(ordersGrid.querySelectorAll('.order-card'));
            
            orders.sort((a, b) => {
                if (sortBy === 'newest') {
                    // Sort by time (newest first)
                    return 0; // Already in correct order
                } else if (sortBy === 'oldest') {
                    // Sort by time (oldest first)
                    return 0; // Reverse order
                } else if (sortBy === 'highest') {
                    // Sort by total amount
                    const amountA = parseFloat(a.querySelector('.total-amount').textContent.replace('$', ''));
                    const amountB = parseFloat(b.querySelector('.total-amount').textContent.replace('$', ''));
                    return amountB - amountA;
                }
            });
            
            // Re-append sorted orders
            orders.forEach(order => ordersGrid.appendChild(order));
        }

        // Modal functionality
        function openOrderDetails(orderId) {
            const modal = document.getElementById('orderModal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeOrderDetails() {
            const modal = document.getElementById('orderModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Notification functionality
        function toggleNotifications() {
            alert('Notification settings opened!');
        }

        // Close modal when clicking outside
        document.getElementById('orderModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeOrderDetails();
            }
        });

        // Hide new order alert after 5 seconds
        setTimeout(() => {
            const alert = document.getElementById('newOrderAlert');
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.classList.add('hidden');
            }, 300);
        }, 5000);

        // Simulate real-time updates
        setInterval(() => {
            // In a real application, this would check for new orders via WebSocket or polling
            console.log('Checking for new orders...');
        }, 30000);
    </script>
</body>
</html>
