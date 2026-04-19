<!DOCTYPE html>
<?php
require_once '../../includes/Auth.php';
require_once '../../includes/My-deliveries.php';
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Deliveries - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/driver/view-deliveries.css">
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  

</head>
<body>
<?php
                include "../../includes/components/navbar.php";
                ?>
    <div style="display: flex;">
    <?php include '../../includes/components/driver_sidebar.php'; ?>
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">My Deliveries</h1>
            <div class="header-stats">
                <div class="header-stat">
                    <span class="stat-label">Active</span>
                    <span class="stat-value"><?php echo $active_count; ?></span>
                </div>
                <div class="header-stat">
                    <span class="stat-label">Completed Today</span>
                    <span class="stat-value"><?php echo $completed_today; ?></span>
                </div>
                <div class="header-stat">
                    <span class="stat-label">Earnings Today</span>
                    <span class="stat-value">Rs. <?php echo number_format($earnings_today, 2); ?></span>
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
                <button class="filter-btn" data-filter="pending,confirmed">Pending</button>
                <button class="filter-btn" data-filter="ready,picked_up,preparing">In Progress</button>
                <button class="filter-btn" data-filter="delivered">Completed</button>
                <!-- <button class="filter-btn" data-filter="cancelled">Cancelled</button> -->
            </div>
        </div>

        <!-- Deliveries List -->
        <div class="deliveries-container">
            <?php if (count($deliveries) > 0): ?>
                <?php foreach ($deliveries as $delivery): 
                    $customer_name = trim($delivery['first_name'] . ' ' . $delivery['last_name']);
                    if (empty($customer_name)) {
                        $customer_name = 'Customer';
                    }
                    
                    $delivery_address = $delivery['address_line1'];
                    if (!empty($delivery['address_line2'])) {
                        $delivery_address .= ', ' . $delivery['address_line2'];
                    }
                    if (!empty($delivery['city'])) {
                        $delivery_address .= ', ' . $delivery['city'];
                    }
                    
                    $status_class = getStatusClass($delivery['order_status']);
                    $status_label = getStatusLabel($delivery['order_status']);
                    
                    $time = date('g:i A', strtotime($delivery['created_at']));
                ?>
            <!-- Delivery Card -->
            <div class="delivery-card <?php echo $status_class; ?>" data-status="<?php echo $delivery['order_status']; ?>">
                <div class="delivery-header">
                    <div class="delivery-id">
                        <span class="order-id">#<?php echo htmlspecialchars($delivery['order_number']); ?></span>
                        <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_label; ?></span>
                    </div>
                    <div class="delivery-time">
                        <i class="fas fa-clock"></i>
                        <span><?php echo $time; ?></span>
                    </div>
                </div>

                <div class="delivery-content">
                    <div class="delivery-info">
                        <div class="info-row">
                            <span class="info-label">Customer:</span>
                            <span class="info-value"><?php echo htmlspecialchars($customer_name); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Pickup:</span>
                            <span class="info-value"><?php echo htmlspecialchars($delivery['business_name'] ?? 'Restaurant Location'); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Delivery:</span>
                            <span class="info-value"><?php echo htmlspecialchars($delivery_address); ?></span>
                        </div>
                    </div>

                    <div class="delivery-amount">
                        <span class="amount-label">Earning</span>
                        <span class="amount-value">Rs. <?php echo number_format($delivery['delivery_fee'], 2); ?></span>
                    </div>
                </div>

                <div class="delivery-actions">
                    <?php if (in_array($delivery['order_status'], ['pending', 'confirmed', 'preparing', 'ready'])): ?>
                        <button class="action-btn btn-primary accept-delivery-btn" data-order-number="<?php echo htmlspecialchars($delivery['order_number']); ?>">Accept Delivery</button>
                        <button class="action-btn btn-secondary" onclick="window.location.href='view-details.php?order_id=<?php echo $delivery['order_number']; ?>'">View Details</button>
                    <?php elseif ($delivery['order_status'] === 'picked_up'): ?>
                        <button class="action-btn btn-primary complete-delivery-btn" data-order-number="<?php echo htmlspecialchars($delivery['order_number']); ?>">Complete Delivery</button>
                        <button class="action-btn btn-secondary" onclick="window.location.href='view-details.php?order_id=<?php echo $delivery['order_number']; ?>'">View Details</button>
                    <?php elseif ($delivery['order_status'] === 'ready'): ?>
                        <button class="action-btn btn-primary pickup-delivery-btn" data-order-number="<?php echo htmlspecialchars($delivery['order_number']); ?>">Mark Picked Up</button>
                        <button class="action-btn btn-secondary" onclick="window.location.href='view-details.php?order_id=<?php echo $delivery['order_number']; ?>'">View Details</button>
                    <?php elseif ($delivery['order_status'] == 'delivered'): ?>
                        <button class="action-btn btn-secondary" onclick="window.location.href='view-details.php?order_id=<?php echo $delivery['order_number']; ?>'">View Details</button>
                        <!-- <button class="action-btn btn-secondary" onclick="window.location.href='rate-customer.php?order_id=<?php echo urlencode($delivery['order_number']); ?>'">Rate Customer</button> -->
                    <?php else: ?>
                        <button class="action-btn btn-secondary" onclick="window.location.href='view-details.php?order_id=<?php echo $delivery['order_number']; ?>'">View Details</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <p style="color: #666; font-size: 18px;">No deliveries assigned yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <!-- <div class="pagination">
            <button class="pagination-btn" disabled>&lt; Previous</button>
            <span class="pagination-info">Page 1 of 5</span>
            <button class="pagination-btn">Next &gt;</button>
        </div> -->
    </div>
    </div>
    <!-- Main Container -->
   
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
            const filterStatuses = filter.split(',');
            
            cards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                
                if (filter === 'all') {
                    card.style.display = 'block';
                } else {
                    // Check if card's status is in the filter list
                    card.style.display = filterStatuses.includes(cardStatus) ? 'block' : 'none';
                }
            });
        }

        // Search functionality
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const cards = document.querySelectorAll('.delivery-card');
                const activeFilter = document.querySelector('.filter-btn.active');
                const currentFilter = activeFilter ? activeFilter.dataset.filter : 'all';
                
                cards.forEach(card => {
                    const text = card.textContent.toLowerCase();
                    const matchesSearch = text.includes(searchTerm);
                    const cardStatus = card.getAttribute('data-status');
                    const filterStatuses = currentFilter.split(',');
                    const matchesFilter = currentFilter === 'all' || filterStatuses.includes(cardStatus);
                    
                    // Show only if matches both search and filter
                    card.style.display = (matchesSearch && matchesFilter) ? 'block' : 'none';
                });
            });
        }

        // Handle Accept Delivery button clicks
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('accept-delivery-btn')) {
                const orderNumber = e.target.getAttribute('data-order-number');
                handleDeliveryAction(orderNumber, 'accept', e.target);
            }
            
            if (e.target.classList.contains('pickup-delivery-btn')) {
                const orderNumber = e.target.getAttribute('data-order-number');
                handleDeliveryAction(orderNumber, 'pickup', e.target);
            }

            if (e.target.classList.contains('complete-delivery-btn')) {
                const orderNumber = e.target.getAttribute('data-order-number');
                handleDeliveryAction(orderNumber, 'complete', e.target);
            }
        });

        function handleDeliveryAction(orderNumber, action, button) {
            // Show confirmation
            const confirmMessage = action === 'accept' 
                ? 'Are you sure you want to accept this delivery?' 
                : (action === 'pickup'
                    ? 'Confirm that you have picked up this order?'
                    : 'Are you sure you want to mark this delivery as completed?');
            
            if (!confirm(confirmMessage)) {
                return;
            }
            
            // Disable the button to prevent double clicks
            button.disabled = true;
            button.textContent = 'Processing...';
            
            // Send request to backend
            fetch('../../api/driver/order-action.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    order_number: orderNumber,
                    action: action
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Order updated');
                    // Reload the page to show updated status
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                    button.disabled = false;
                    button.textContent = action === 'accept' ? 'Accept Delivery' : (action === 'pickup' ? 'Mark Picked Up' : 'Complete Delivery');
                }
            })
            .catch(error => {
                alert('Error: Could not process the request');
                button.disabled = false;
                button.textContent = action === 'accept' ? 'Accept Delivery' : (action === 'pickup' ? 'Mark Picked Up' : 'Complete Delivery');
            });
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'delivery-login.html';
            }
        }
    </script>
</body>
</html>
