<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="/homeplate/assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/orders.css">
</head>
<body>
     <?php
          require_once __DIR__ . '/../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("admin")) {
            header("Location: index.php");
            exit;
        }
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
            <div class="page-header">
                <h1 class="page-title">Orders Management</h1>
            </div>
            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-row">
                    <div class="search-box">
                        <input type="text" placeholder="Search by subject, complainant name, or order ID...">
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select>
                            <<option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="preparing">Preparing</option>
                            <option value="ready">Ready</option>
                            <option value="picked-up">Picked Up</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Payment Status:</label>
                        <select>
                            <option value="">All</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>From:</label>
                        <input type="date">
                        <label>To:</label>
                        <input type="date">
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
                            <th>Total Amount</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                        require_once __DIR__.'/../config.php'; 
                        require_once __DIR__.'/../includes/Order.php';
                            $order = new Order();
                            $orders = $order->getAllOrders();

                            if($orders['success']){
                                foreach($orders['data'] as $row){

                                    if($row['is_paid'] == 1) {
                                        $statusBadge = 'status-badge payment-paid';
                                    } 
                                    else {
                                        $statusBadge = 'status-badge payment-unpaid';
                                    }
                                        echo  "  <tr>
                                                        <td>{$row['order_number']}</td>
                                                        <td>{$row['customer_name']}</td>
                                                        <td>{$row['cook_name']}</td>
                                                        <td>{$row['delivery_agent_name']}</td>
                                                        <td>{$row['order_type']}</td>
                                                        <td>{$row['payment_method']}</td>
                                                        <td><span class='$statusBadge'>Paid</span></td>
                                                        <td>{$row['total_amount']}</td>
                                                        <td>{$row['created_at']}</td>
                                                        <td>
                                                            <div class='action-buttons'>
                                                                <button class='btn btn-secondary' onclick= 'viewOrderDetails('ORD-001')'>View Details</button>git
                                                                <button class='btn btn-danger'>Cancel</button>
                                                            </div>
                                                        </td>
                                                    </tr>";
                                }
                            }

                    ?>
                       
                        
                    </tbody>
                </table>

               <?php
                include "../includes/components/pagination.php";
                ?>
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
