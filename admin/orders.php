<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/orders.css">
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
                        <input type="text" id="searchOrders" placeholder="Search by order number, customer, or cook...">
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select id="filterOrderStatus">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="preparing">Preparing</option>
                            <option value="ready">Ready</option>
                            <option value="picked_up">Picked Up</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Payment Status:</label>
                        <select id="filterPaymentStatus">
                            <option value="">All</option>
                            <option value="1">Paid</option>
                            <option value="0">Unpaid</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>From:</label>
                        <input type="date" id="filterFrom">
                        <label>To:</label>
                        <input type="date" id="filterTo">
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
                            $limit = 20;
                            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
                            $page = max(1, $page);
                            $offset = ($page - 1) * $limit;

                            $filters = [
                                'q' => $_GET['q'] ?? '',
                                'order_status' => $_GET['order_status'] ?? '',
                                'is_paid' => $_GET['is_paid'] ?? '',
                                'from' => $_GET['from'] ?? '',
                                'to' => $_GET['to'] ?? '',
                            ];

                            $totalRows = $order->countAllOrders($filters);
                            $orders = $order->getAllOrders($filters, $limit, $offset);

                            if($orders['success']){
                                foreach($orders['data'] as $row){

                                    if($row['is_paid'] == 1) {
                                        $statusBadge = 'status-badge payment-paid';
                                        $statusText = 'Paid';
                                    } 
                                    else {
                                        $statusBadge = 'status-badge payment-unpaid';
                                        $statusText = 'Unpaid';
                                    }
                                        echo  "  <tr>
                                                        <td>{$row['order_number']}</td>
                                                        <td>{$row['customer_name']}</td>
                                                        <td>{$row['cook_name']}</td>
                                                        <td>{$row['delivery_agent_name']}</td>
                                                        <td>{$row['order_type']}</td>
                                                        <td>{$row['payment_method']}</td>
                                                        <td><span class='$statusBadge'>$statusText</span></td>
                                                        <td>Rs. {$row['total_amount']}</td>
                                                        <td>{$row['created_at']}</td>
                                                        <td>
                                                            <div class='action-buttons'>
                                                                <button class='btn btn-secondary' onclick= 'viewOrderDetails({$row['id']})'>Details</button>";
                                                                
                                                                if ($row['order_status'] === 'cancelled') {
                                                                    echo "<button class='btn' style='background-color: #28a745; color: white;'>Cancelled</button>";
                                                                } else {
                                                                    echo "<button class='btn btn-danger' onclick='cancelOrder({$row['id']})'>Cancel</button>";
                                                                }
                                                                
                                                                echo "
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
                <h2 class="modal-title">Order Details</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <!-- Content will be populated dynamically -->
            </div>
        </div>
    </div>


<script src="../assets/js/admin/table-filters.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.initTableFilters !== 'function') return;
        window.initTableFilters({
            bindings: [
                { selector: '#searchOrders', param: 'q' },
                { selector: '#filterOrderStatus', param: 'order_status' },
                { selector: '#filterPaymentStatus', param: 'is_paid' },
                { selector: '#filterFrom', param: 'from' },
                { selector: '#filterTo', param: 'to' }
            ],
            debounceMs: 350
        });
    });
</script>
<script src="../assets/js/admin/admin-orders.js"></script>

</body>
</html>
