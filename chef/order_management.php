<?php
    session_start();
    

    require_once '../includes/Auth.php';
    require_once '../includes/Database.php';
    require_once '../includes/Order.php';
    require_once '../includes/Users/Chef.php';
    require_once '../includes/Users/Customer.php';
    require_once '../includes/Meal.php';

    $user = Auth::isLoggedIn('chef');
    if(!$user) {
        header("Location: ../login/index.php");
    }

    $chef_id = $_SESSION['user_id'];

    $db = new Database();
    $chef = new Chef($db);
    $chefData = $chef->getChefById($chef_id);
    $orders = new Order($db);
    $customer = new Customer($db);
    $meal = new Meal($db);
    $pendingCount = 0;
    $confirmedCount = 0;
    $preparingCount = 0;
    $finishedCount = 0;
    $deliveredCount = 0;

    $ordersData = $orders->getOrdersByChefId($chef_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $orderId = $_POST['orderId'] ?? null;
        $action = $_POST['action'] ?? null;
    
        if(!$orderId || !$action) {
            echo json_encode(['success' => false, 'message' => 'Missing parameters']);
            exit();
        }
    
        $statusMap = [
            'accept' => 'confirmed',
            'reject' => 'cancelled',
            'prepare' => 'preparing',
            'finish' => 'ready',
            'deliver' => 'picked_up'
        ];
    
        $newStatus = $statusMap[$action] ?? null;
    
        if(!$newStatus) {
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            exit();
        }
    
        $result = $orders->updateOrderStatus($orderId, $newStatus);
    
        if($result|| (is_array($result) && !isset($result['success']))) {
            echo json_encode(['success' => true, 'message' => 'Order updated successfully', 'status' => $newStatus]);
    
        }else {
            echo json_encode(['success' => false, 'message' => 'Failed to update order status']);
        }

        exit();

    }

    if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
        foreach($ordersData['data'] as $order) {
            switch($order['order_status']) {
                case 'pending':
                    $pendingCount++;
                    break;
                case 'confirmed':
                    $confirmedCount++;
                    break;
                case 'preparing':
                    $preparingCount++;
                    break;
                case 'ready':
                    $finishedCount++;
                    break;
                case 'delivered':
                    $deliveredCount++;
                    break;
                case 'cancelled':
                    $cancelledCount++;
                    break;
            }
        }
    }



    function getTimeElapsed($createdAt) {
        $created = new DateTime($createdAt, new DateTimeZone('Asia/Colombo'));
        $now = new DateTime('now', new DateTimeZone('Asia/Colombo'));
        $interval = $now->diff($created);

        if ($interval->days > 0) {
            return $interval->days . ' day' . ($interval->days > 1 ? 's' : '') . ' ago';
        } elseif ($interval->h > 0) {
            return $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
        } elseif ($interval->i > 0) {
            return $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
        } else {
            return 'Just now';
        }
    }

    function renderOrder($order, $orders, $customer, $meal) {
        $customer_id = htmlspecialchars($order['customer_id'] ?? '');
        $customer_data = $customer->getById($customer_id);
        $customer_name = htmlspecialchars($customer_data['data'][0]['first_name']) . ' ' . htmlspecialchars($customer_data['data'][0]['last_name']);
        $order_id = htmlspecialchars($order['id'] ?? '');
        $order_items_data = $orders->getOrderItemsByOrderId($order_id);
        $sub_quantity = 0;
        $sub_total = 0;

        $order_data = json_encode([
            'order_id' => $order_id,
            'customer_name' => $customer_name,
            'status' => htmlspecialchars($order['order_status'] ?? ''),
            'items' => array_map(function($item) use ($meal) {
                $meal_data = $meal->getMealById(htmlspecialchars($item['meal_id']));
                return [
                    'name' => htmlspecialchars($meal_data['data'][0]['name']),
                    'quantity' => htmlspecialchars($item['quantity']),
                    'unit_price' => htmlspecialchars($item['unit_price'])
                ];
            }, $order_items_data['data']),
            'total_quantity' => $sub_quantity,
            'total' => $sub_total
        ]);

        ?>
        <div class="order" data-order = '<?php echo $order_data; ?>' onclick="showOrderPopup(this)">
            <div class="order-request">
                <div class="profile-image">
                    <img src="../uploads/meal_images/profile-image.jpg" alt="Profile Image" class="profile-image">
                </div>
                <div class="customer-name-order">
                    <div class="customer-name"><?php echo $customer_name ?></div>
                    <div class="order-details">
                        <?php
                            foreach($order_items_data['data'] as $order_item){
                                $meal_id = htmlspecialchars($order_item['meal_id']);
                                $meal_data = $meal->getMealById($meal_id);
                                $meal_name = htmlspecialchars($meal_data['data'][0]['name']);
                                $quantity = htmlspecialchars($order_item['quantity']);
                                $unit_price = htmlspecialchars($order_item['unit_price']);

                                ?>

                                <p class="order-item"><?php echo $meal_name?> x <?php echo $quantity . ', '?> </p>

                                <?php $sub_quantity += $quantity; $sub_total += $unit_price;?>
                                <?php            
                            }
                        ?>
                    </div>
                </div>
            </div>
            <div class="time"><?php echo getTimeElapsed($order['created_at']); ?></div>
            <div class="order-item-quantity">Qty: <?php echo  $sub_quantity;?></div>
            <div class="order-total">Rs. <?php echo $sub_total;?></div>
        </div>
        <?php
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    <link rel="stylesheet" href="../assets/css/chef/orders/order_management2.css">
</head>
<body>
    <div class="main-container">
        <?php include '../includes/components/navbar.php' ?>
        <div class="side-bar">
            <?php include '../includes/components/chef_sidebar.php' ?>
        </div>
        <div class="container">
            <div class="page-title">
                <span class="page-title">Order Mangement</span>
            </div>
            <div class="page-description">
                <span class="page-description">Manage all customer orders in one place. View order details,
                     track preparation and delivery status, and update orders easily to ensure timely and accurate homemade food delivery.
                </span>
            </div>
    
            <!-- Status tabs -->
    
            <div class="tab-box">
                <div class="tab">
                    <button class="tab-button active">Pending</button> 
                    <div class="order-count-notify"><?php  echo $pendingCount; ?></div>
                </div>
                <div class="tab">
                    <button class="tab-button">Confirmed</button>
                    <div class="order-count-notify"><?php  echo $confirmedCount; ?></div>
                </div>
                <div class="tab">
                    <button class="tab-button">Preparing</button>
                    <div class="order-count-notify"><?php  echo $preparingCount; ?></div>
                </div>
                <div class="tab">
                    <button class="tab-button">Finished</button>
                    <div class="order-count-notify"><?php  echo $finishedCount; ?></div>
                </div>
                <div class="tab">
                    <button class="tab-button">Delivered</button>
                    <div class="order-count-notify"><?php  echo $deliveredCount; ?></div>
                </div>
                <div class="tab">
                    <button class="tab-button">Rejected</button>
                </div>
            </div>
    
            <div class="content-box">
                <!--Pending orders-->
                <div class="content active">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                if ($order['order_status'] == 'pending') {
                                    renderOrder($order, $orders, $customer, $meal);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<span class="no-pending-orders"> No pending orders</span>';
                        }
                    ?>
                </div>

                <!--Confirmed orders-->
                <div class="content">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                if ($order['order_status'] == 'confirmed') {
                                    renderOrder($order, $orders, $customer, $meal);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<span class="no-pending-orders"> No confirmed orders</span>';
                        }
                    ?>
                </div>

                <!--Preparing-->
                <div class="content">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                if ($order['order_status'] == 'preparing') {
                                    renderOrder($order, $orders, $customer, $meal);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<span class="no-pending-orders"> No preparing meals</span>';
                        }
                    ?>
                </div>

                <!--Finished-->
                <div class="content">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                if ($order['order_status'] == 'ready') {
                                    renderOrder($order, $orders, $customer, $meal);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<span class="no-pending-orders"> No finished orders</span>';
                        }
                    ?>
                </div>

                <!--Delivered-->
                <div class="content">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                if ($order['order_status'] == 'delivered') {
                                    renderOrder($order, $orders, $customer, $meal);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<span class="no-pending-orders"> No delivered orders</span>';
                        }
                    ?>
                </div>

                <!--Rejected-->
                <div class="content">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                if ($order['order_status'] == 'cancelled') {
                                    renderOrder($order, $orders, $customer, $meal);
                                    $hasOrders = true;
                                } 
                            }
                        }
                        if (!$hasOrders) {
                            echo '<span class="no-pending-orders"> No cancelled orders</span>';
                        }
                    ?>
                </div>

            </div>
        </div>        
    </div>
    <div id="order-popup" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeOrderPopup()">&times;</span>
            <div id="popup-content"></div>
        </div>
    </div>
    <?php include '../includes/components/footer.php'; ?>
    <script src="../assets/js/chef/handle-orders.js"></script>
</body>
</html>