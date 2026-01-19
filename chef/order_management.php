<?php
    session_start();

    require_once '../includes/Auth.php';
    require_once '../includes/Database.php';
    require_once '../includes/Order.php';
    require_once '../includes/Users/Chef.php';
    require_once '../includes/Users/Customer.php';
    require_once '../includes/Meal.php';

    $user_id = $_SESSION['user_id'];

    $db = new Database();
    $chef = new Chef($db);
    $chefData = $chef->getChefById($user_id);
    $chef_id = $chefData['data'][0]['id'];
    $orders = new Order($db);
    $customer = new Customer($db);
    $meal = new Meal($db);

    $ordersData = $orders->getOrdersByChefId($chef_id);

    function renderOrder($order, $orders, $customer, $meal) {
        $customer_id = htmlspecialchars($order['customer_id'] ?? '');
        $customer_data = $customer->getByCustomerId($customer_id);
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
    <?php include '../includes/components/navbar.php' ?>
    <div class="main-container">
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
                <button class="tab-button active">Pending</button>
                <button class="tab-button">Preparing</button>
                <button class="tab-button">Finished</button>
                <button class="tab-button">Delivered</button>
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
                                if ($order['order_status'] == 'finished') {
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

            </div>
        </div>        
    </div>
</body>
</html>

<script>
    const tabs = document.querySelectorAll('.tab-button');
    const all_content = document.querySelectorAll('.content');    

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => {
            tabs.forEach(tab=>{tab.classList.remove('active')});
            tab.classList.add('active');

            all_content.forEach(content=>{content.classList.remove('active')});
            all_content[index].classList.add('active');
        })
        
    })


</script>