<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/chef/orders/order_management.css">
</head>
<body>
    <!-- Navigation Bar -->
    <?php include '../includes/components/navbar.php'; ?>
    
    <!-- Main Content -->
    <div class="container">
        <!-- Page Header -->
        <?php include '../includes/components/chef_sidebar.php'; ?>

        <div class="content-body">
        <div class="page-header"> 
            <h1 class="page-title">Order Management</h1>
            <p>Manage customer orders</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <button class="filter-btn active" onclick="filterOrders('all')">All Orders</button>
            <button class="filter-btn" onclick="filterOrders('pending')">Pending</button>
            <button class="filter-btn" onclick="filterOrders('preparing')"> Preparing</button>
            <button class="filter-btn" onclick="filterOrders('finished')"> Finished</button>
            <button class="filter-btn" onclick="filterOrders('rejected')">Rejected</button>
        </div>

        <!-- Orders Grid - PHP loop will populate this -->
        <div class="orders-grid" id="ordersGrid">
            <!-- PHP loop will generate order cards here -->
            <!-- Example order card structure for PHP:
            <div class="order-card pending" id="order-<?php echo $order['id']; ?>">
                <div class="order-header">
                    <div>
                        <div class="order-id">Order #<?php echo $order['id']; ?></div>
                        <div class="order-time"><?php echo $order['created_at']; ?></div>
                    </div>
                    <span class="order-status status-pending">Pending</span>
                </div>
                <div class="order-body">
                    <div class="customer-info">
                        <div class="customer-name"><?php echo $order['customer_name']; ?></div>
                        <div class="customer-phone"><?php echo $order['customer_phone']; ?></div>
                        <div class="customer-address"><?php echo $order['customer_address']; ?></div>
                    </div>
                    <div class="order-items">
                        <div class="items-title">Items</div>
                        <?php foreach($order['items'] as $item): ?>
                        <div class="item">
                            <div>
                                <div class="item-name"><?php echo $item['name']; ?></div>
                                <div class="item-qty">Qty: <?php echo $item['quantity']; ?></div>
                            </div>
                            <div class="item-price">$<?php echo $item['price']; ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="order-total">
                        <div class="total-label">Total Amount:</div>
                        <div class="total-amount">$<?php echo $order['total']; ?></div>
                    </div>
                    <?php if($order['notes']): ?>
                    <div class="order-notes">
                        <div class="notes-title">Special Instructions</div>
                        <div class="notes-text"><?php echo $order['notes']; ?></div>
                    </div>
                    <?php endif; ?>
                    <div class="order-actions">
                        <?php if($order['status'] == 'pending'): ?>
                        <button class="action-btn btn-accept" onclick="acceptOrder(<?php echo $order['id']; ?>)">✅ Accept</button>
                        <button class="action-btn btn-reject" onclick="rejectOrder(<?php echo $order['id']; ?>)">❌ Reject</button>
                        <?php elseif($order['status'] == 'preparing'): ?>
                        <button class="action-btn btn-finished" onclick="finishOrder(<?php echo $order['id']; ?>)">✅ Mark Finished</button>
                        <?php elseif($order['status'] == 'finished'): ?>
                        <button class="action-btn btn-disabled" disabled>✅ Completed</button>
                        <?php elseif($order['status'] == 'rejected'): ?>
                        <button class="action-btn btn-disabled" disabled>❌ Rejected</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            -->
        </div>

        <!-- Empty State (shown when no orders) -->
        <div class="empty-state" id="emptyState" style="display: none;">
            <div class="empty-state-icon">📭</div>
            <div class="empty-state-title">No Orders Found</div>
            <div class="empty-state-text">You don't have any orders in this category yet.</div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal" id="confirmModal">
        <div class="modal-content">
            <div class="modal-header" id="modalTitle">Confirm Action</div>
            <div class="modal-body">
                <p id="modalMessage">Are you sure?</p>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" onclick="closeModal()">Cancel</button>
                <button class="modal-btn modal-btn-confirm" onclick="confirmAction()">Confirm</button>
            </div>
        </div>
        </div>
      
    </div>

    <script>
        let currentAction = null;
        let currentOrderId = null;

        // Filter orders by status
        function filterOrders(status) {
            // Update active filter button
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            // Filter logic - PHP will handle this server-side
            // This is just for UI feedback
            console.log('Filtering orders by status:', status);
            
            // Send filter request to PHP backend
            fetch('get-orders.php?status=' + status)
                .then(response => response.json())
                .then(data => {
                    // Update orders grid with filtered results
                    console.log('Filtered orders:', data);
                })
                .catch(error => console.error('Error:', error));
        }

        // Accept order
        function acceptOrder(orderId) {
            currentOrderId = orderId;
            currentAction = 'accept';
            document.getElementById('modalTitle').textContent = 'Accept Order';
            document.getElementById('modalMessage').textContent = 'Are you sure you want to accept this order? You will start preparing it.';
            document.getElementById('confirmModal').classList.add('active');
        }

        // Reject order
        function rejectOrder(orderId) {
            currentOrderId = orderId;
            currentAction = 'reject';
            document.getElementById('modalTitle').textContent = 'Reject Order';
            document.getElementById('modalMessage').textContent = 'Are you sure you want to reject this order? The customer will be notified.';
            document.getElementById('confirmModal').classList.add('active');
        }

        // Mark order as finished
        function finishOrder(orderId) {
            currentOrderId = orderId;
            currentAction = 'finish';
            document.getElementById('modalTitle').textContent = 'Mark as Finished';
            document.getElementById('modalMessage').textContent = 'Are you sure the order is ready for delivery?';
            document.getElementById('confirmModal').classList.add('active');
        }

        // Confirm action
        function confirmAction() {
            if (!currentOrderId || !currentAction) return;

            const actionMap = {
                'accept': 'accept-order.php',
                'reject': 'reject-order.php',
                'finish': 'finish-order.php'
            };

            const endpoint = actionMap[currentAction];

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'order_id=' + currentOrderId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show updated orders
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error processing order');
            });

            closeModal();
        }

        // Close modal
        function closeModal() {
            document.getElementById('confirmModal').classList.remove('active');
            currentAction = null;
            currentOrderId = null;
        }

        // Close modal when clicking outside
        document.getElementById('confirmModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }
    </script>

    <?php include '../includes/components/footer.php' ?>
</body>
</html>
