<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #f8f9fa;
            border-right: 1px solid #e9ecef;
            
        }

     
        .sidebar-nav {
            list-style: none;
        }

       
        .sidebar-nav a {
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.2s;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background-color: #3BB44A;
            color: white;
        }


        /* Main Content */
        .main-content {
            flex: 1;
            padding: 0 60px;
            background-color: white;
        }

        .page-header {
            padding: 30px 0;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: #666;
            font-size: 16px;
        }

        /* Filters Section */
        .filters-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .filters-row {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
        }

        .search-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .filter-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            background-color: white;
        }

        .date-input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        /* Table */
        .table-container {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background-color: #f8f9fa;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e9ecef;
            font-size: 14px;
        }

        .data-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .data-table tbody tr:hover {
            background-color: #e8f5e8;
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-confirmed { background-color: #cce5ff; color: #004085; }
        .status-preparing { background-color: #fff3cd; color: #856404; }
        .status-ready { background-color: #d1ecf1; color: #0c5460; }
        .status-picked-up { background-color: #e2e3ff; color: #383d41; }
        .status-delivered { background-color: #d4edda; color: #155724; }
        .status-cancelled { background-color: #f8d7da; color: #721c24; }

        .payment-paid { background-color: #d4edda; color: #155724; }
        .payment-unpaid { background-color: #f8d7da; color: #721c24; }

        /* Status Dropdown */
        .status-dropdown {
            padding: 4px 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
            background-color: white;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #3BB44A;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2a8f3a;
        }

        .btn-secondary {
            background-color: transparent;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background-color: #f8f9fa;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 2% auto;
            padding: 0;
            border-radius: 8px;
            width: 90%;
            max-width: 1000px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 20px 30px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .close {
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #aaa;
        }

        .close:hover {
            color: #333;
        }

        .modal-body {
            padding: 30px;
        }

        .order-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .detail-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }

        .detail-section h4 {
            color: #3BB44A;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .detail-label {
            font-weight: 500;
            color: #666;
        }

        .detail-value {
            color: #333;
        }

        .items-section {
            grid-column: 1 / -1;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .items-table th,
        .items-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        .items-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .status-history {
            grid-column: 1 / -1;
        }

        .timeline {
            margin-top: 15px;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            background-color: white;
            border-radius: 6px;
        }

        .timeline-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #3BB44A;
            margin-right: 15px;
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-status {
            font-weight: 500;
            color: #333;
        }

        .timeline-time {
            font-size: 12px;
            color: #666;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            gap: 10px;
        }

        .pagination button {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background-color: white;
            cursor: pointer;
            border-radius: 4px;
        }

        .pagination button:hover {
            background-color: #f8f9fa;
        }

        .pagination button.active {
            background-color: #3BB44A;
            color: white;
            border-color: #3BB44A;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                padding: 0 20px;
            }
            
            .filters-row {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box {
                min-width: auto;
            }
            
            .order-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php
        include "../includes/components/navbar.php";
        ?>
    <div class="admin-container">
        <!-- Sidebar -->
         <nav class="sidebar">
            <ul class="sidebar-nav">
                <li><a href="index.php">Users</a></li>
                <li><a href="category.php">Categories</a></li>
                <li><a href="complaints.php">Complaints</a></li>
                <li><a href="orders.php" class="active">Orders</a></li>
                <li><a href="settings.php">Settings</a></li>
            </ul>
        </nav>


        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Orders Management</h1>
                <p class="page-subtitle">Manage and track all customer orders</p>
            </div>

            <!-- Filters Section -->
            <div class="filters-section">
                <div class="filters-row">
                    <div class="search-box">
                        <input type="text" class="search-input" placeholder="Search by Order Number, Customer Name, or Cook Name...">
                    </div>
                    <div class="filter-group">
                        <select class="filter-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="preparing">Preparing</option>
                            <option value="ready">Ready</option>
                            <option value="picked-up">Picked Up</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <select class="filter-select">
                            <option value="">Payment Status</option>
                            <option value="paid">Paid</option>
                            <option value="unpaid">Unpaid</option>
                        </select>
                        <select class="filter-select">
                            <option value="">Order Type</option>
                            <option value="one-time">One-time</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="subscription">Subscription</option>
                        </select>
                        <input type="date" class="date-input" placeholder="From">
                        <input type="date" class="date-input" placeholder="To">
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Cook</th>
                            <th>Delivery Agent</th>
                            <th>Type</th>
                            <th>Payment Method</th>
                            <th>Payment Status</th>
                            <th>Order Status</th>
                            <th>Total Amount</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#ORD-001</td>
                            <td>John Smith</td>
                            <td>Maria's Kitchen</td>
                            <td>Mike Johnson</td>
                            <td>One-time</td>
                            <td>Credit Card</td>
                            <td><span class="status-badge payment-paid">Paid</span></td>
                            <td>
                                <select class="status-dropdown">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="preparing" selected>Preparing</option>
                                    <option value="ready">Ready</option>
                                    <option value="picked-up">Picked Up</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </td>
                            <td>$45.99</td>
                            <td>2024-01-15 10:30 AM</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-secondary" onclick="viewOrderDetails('ORD-001')">View Details</button>
                                    <button class="btn btn-primary">Modify</button>
                                    <button class="btn btn-danger">Cancel</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORD-002</td>
                            <td>Sarah Davis</td>
                            <td>Tony's Grill</td>
                            <td>Unassigned</td>
                            <td>Scheduled</td>
                            <td>PayPal</td>
                            <td><span class="status-badge payment-paid">Paid</span></td>
                            <td>
                                <select class="status-dropdown">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed" selected>Confirmed</option>
                                    <option value="preparing">Preparing</option>
                                    <option value="ready">Ready</option>
                                    <option value="picked-up">Picked Up</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </td>
                            <td>$32.50</td>
                            <td>2024-01-15 11:45 AM</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-secondary" onclick="viewOrderDetails('ORD-002')">View Details</button>
                                    <button class="btn btn-primary">Modify</button>
                                    <button class="btn btn-danger">Cancel</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORD-003</td>
                            <td>Robert Wilson</td>
                            <td>Healthy Bites</td>
                            <td>Lisa Brown</td>
                            <td>Subscription</td>
                            <td>Bank Transfer</td>
                            <td><span class="status-badge payment-unpaid">Unpaid</span></td>
                            <td>
                                <select class="status-dropdown">
                                    <option value="pending" selected>Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="preparing">Preparing</option>
                                    <option value="ready">Ready</option>
                                    <option value="picked-up">Picked Up</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </td>
                            <td>$28.75</td>
                            <td>2024-01-15 12:15 PM</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-secondary" onclick="viewOrderDetails('ORD-003')">View Details</button>
                                    <button class="btn btn-primary">Modify</button>
                                    <button class="btn btn-danger">Cancel</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORD-004</td>
                            <td>Emily Johnson</td>
                            <td>Spice Garden</td>
                            <td>David Lee</td>
                            <td>One-time</td>
                            <td>Credit Card</td>
                            <td><span class="status-badge payment-paid">Paid</span></td>
                            <td>
                                <select class="status-dropdown">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="preparing">Preparing</option>
                                    <option value="ready">Ready</option>
                                    <option value="picked-up">Picked Up</option>
                                    <option value="delivered" selected>Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </td>
                            <td>$52.25</td>
                            <td>2024-01-14 2:30 PM</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-secondary" onclick="viewOrderDetails('ORD-004')">View Details</button>
                                    <button class="btn btn-primary">Modify</button>
                                    <button class="btn btn-secondary">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORD-005</td>
                            <td>Michael Brown</td>
                            <td>Pizza Corner</td>
                            <td>Anna Garcia</td>
                            <td>One-time</td>
                            <td>Cash on Delivery</td>
                            <td><span class="status-badge payment-unpaid">Unpaid</span></td>
                            <td>
                                <select class="status-dropdown">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="preparing">Preparing</option>
                                    <option value="ready" selected>Ready</option>
                                    <option value="picked-up">Picked Up</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </td>
                            <td>$38.90</td>
                            <td>2024-01-15 1:00 PM</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-secondary" onclick="viewOrderDetails('ORD-005')">View Details</button>
                                    <button class="btn btn-primary">Modify</button>
                                    <button class="btn btn-danger">Cancel</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination">
                    <button>&laquo; Previous</button>
                    <button class="active">1</button>
                    <button>2</button>
                    <button>3</button>
                    <button>Next &raquo;</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Order Details Modal -->
    <div id="orderDetailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Order Details - #ORD-001</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="order-details">
                    <!-- Customer Details -->
                    <div class="detail-section">
                        <h4>Customer Information</h4>
                        <div class="detail-item">
                            <span class="detail-label">Name:</span>
                            <span class="detail-value">John Smith</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value">john.smith@email.com</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value">+1 (555) 123-4567</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Address:</span>
                            <span class="detail-value">123 Main St, City, State 12345</span>
                        </div>
                    </div>

                    <!-- Cook Details -->
                    <div class="detail-section">
                        <h4>Cook Information</h4>
                        <div class="detail-item">
                            <span class="detail-label">Business Name:</span>
                            <span class="detail-value">Maria's Kitchen</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Contact:</span>
                            <span class="detail-value">maria@mariaskitchen.com</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value">+1 (555) 987-6543</span>
                        </div>
                    </div>

                    <!-- Delivery Details -->
                    <div class="detail-section">
                        <h4>Delivery Information</h4>
                        <div class="detail-item">
                            <span class="detail-label">Agent:</span>
                            <span class="detail-value">Mike Johnson</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value">+1 (555) 456-7890</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Estimated Time:</span>
                            <span class="detail-value">2:30 PM</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Actual Time:</span>
                            <span class="detail-value">2:45 PM</span>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="detail-section">
                        <h4>Payment Information</h4>
                        <div class="detail-item">
                            <span class="detail-label">Method:</span>
                            <span class="detail-value">Credit Card</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value"><span class="status-badge payment-paid">Paid</span></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Subtotal:</span>
                            <span class="detail-value">$42.00</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Delivery Fee:</span>
                            <span class="detail-value">$2.99</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Tax:</span>
                            <span class="detail-value">$1.00</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label"><strong>Total:</strong></span>
                            <span class="detail-value"><strong>$45.99</strong></span>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="detail-section items-section">
                        <h4>Order Items</h4>
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Meal Name</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Grilled Chicken Salad</td>
                                    <td>2</td>
                                    <td>$15.00</td>
                                    <td>$30.00</td>
                                </tr>
                                <tr>
                                    <td>Vegetable Soup</td>
                                    <td>1</td>
                                    <td>$8.00</td>
                                    <td>$8.00</td>
                                </tr>
                                <tr>
                                    <td>Garlic Bread</td>
                                    <td>1</td>
                                    <td>$4.00</td>
                                    <td>$4.00</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="detail-item" style="margin-top: 15px;">
                            <span class="detail-label">Special Instructions:</span>
                            <span class="detail-value">Extra dressing on the side, no onions in salad</span>
                        </div>
                    </div>

                    <!-- Status History -->
                    <div class="detail-section status-history">
                        <h4>Status History</h4>
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="timeline-status">Order Placed</div>
                                    <div class="timeline-time">Jan 15, 2024 - 10:30 AM</div>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="timeline-status">Payment Confirmed</div>
                                    <div class="timeline-time">Jan 15, 2024 - 10:32 AM</div>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="timeline-status">Order Confirmed by Cook</div>
                                    <div class="timeline-time">Jan 15, 2024 - 10:45 AM</div>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="timeline-status">Preparing</div>
                                    <div class="timeline-time">Jan 15, 2024 - 11:00 AM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!--     <script>
        function viewOrderDetails(orderId) {
            document.getElementById('orderDetailsModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('orderDetailsModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('orderDetailsModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script> -->
</body>
</html>
