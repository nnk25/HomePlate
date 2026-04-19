<?php
    session_start();
    require_once '../includes/Auth.php';
    require_once '../includes/Database.php';
    require_once '../includes/Order.php';
    require_once '../includes/Meal.php';
    require_once '../includes/Users/Chef.php';
    require_once '../includes/Review.php';
    require_once '../includes/Users/Customer.php';
    require_once '../includes/Users/Driver.php';

   

    $user = Auth::isLoggedIn('chef');
    if(!$user){
        header("Location: ../login/index.php");
        exit();
    }

    // $auth = new Auth();
    // $isSetupComplete = $auth->isChefSetupComplete($_SESSION['user_id'] ?? 0);
    // if(!$isSetupComplete) {
    //     header("Location: setup.php");
    //     exit();
    // }

    $cook_id = $_SESSION['user_id'];
    $db = new Database();
    $chef = new Chef();
    $reviews = new Review();
    $orders = new Order($db);
    $ordersData = $orders->getOrdersByChefId($cook_id);

    //get chef Id
    $chefData= $chef->getChefById($cook_id);
    // $chefId = $chefData['data'][0]['id'];
    $reviewsData = $reviews->getCookReviewsByCookId($cook_id);
    $startDate = date('Y-m-d', strtotime('-1 month'));
    $endDate = date('Y-m-d');
    $startDateTime = new DateTime($startDate . ' 00:00:00');
    $endDateTime = new DateTime($endDate . ' 23:59:59');

    $acceptedOrderCount;
    $cancelledOrderCount;
    $acceptenceRate;

    if(!isset($_SESSION['chef_start_date'])) {
        $_SESSION['chef_start_date'] = date('Y-m-d', strtotime('-1 month'));
        $_SESSION['chef_end_date'] = date('Y-m-d');
    }

    $startDate = $_SESSION['chef_start_date'];
    $endDate = $_SESSION['chef_end_date'];

    if(isset($_POST['submit'])) {
        if(!empty($_POST['startDate']) && !empty($_POST['endDate'])){
            $_SESSION['chef_start_date'] = $_POST['startDate'];
            $_SESSION['chef_end_date'] = $_POST['endDate'];

            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
        }
    }

    if(isset($_GET['startDate']) && isset($_GET['endDate'])) {
        $_SESSION['chef_start_date'] = $_GET['startDate'];
        $_SESSION['chef_end_date'] = $_GET['endDate'];
        $startDate = $_GET['startDate'];
        $endDate = $_GET['endDate'];
    }
        
    $startDateTime = new DateTime($startDate . ' 00:00:00');
    $endDateTime = new DateTime($endDate . ' 23:59:59');

    $filteredReviewCount = 0;
    $reviewRatingSum = 0;

    if (!empty($reviewsData) && isset($reviewsData['data']) && !empty($reviewsData['data'])) {
        foreach ($reviewsData['data'] as $review) {
            if (empty($review['created_at']) || !isset($review['rating'])) {
                continue;
            }

            $reviewDateTime = new DateTime($review['created_at']);
            if ($reviewDateTime < $startDateTime || $reviewDateTime > $endDateTime) {
                continue;
            }

            $reviewRatingSum += (float) $review['rating'];
            $filteredReviewCount++;
        }
    }

    $averageReviewRating = $filteredReviewCount > 0
        ? round($reviewRatingSum / $filteredReviewCount, 1)
        : 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/chef/dashboard.css">
    <title>Dashboard</title>
</head>
<body>
    <div class="main-container">
        <?php include '../includes/components/navbar.php'; ?>
        <?php include '../includes/components/chef_sidebar.php'; ?>

        <div class="container">
            <div class="section-one">
                <div class="page-intro">
                    <div class="page-title">Chef Dashboard</div>
                    <div class="page-description">Welcome to your dashboard. Here you can monitor your orders and meals.</div>
                </div>
            </div>
            
            <div class="section-two">
                <div class="date-filter">
                    <span class="monitor-by-date">Monitor By Date</span>
                    <form action="" method="POST">
                        <div class="dates">
                            <input type="date" class="start-date" name="startDate" placeholder="Start Date" value="<?php echo $startDate; ?>" max="<?php echo date('Y-m-d'); ?>">
                            <span class="to-label" >to</span>
                            <input type="date" class="end-date" name="endDate" placeholder="End Date" value="<?php echo $endDate; ?>" max="<?php echo date('Y-m-d'); ?>">
                            <button type="submit" name="submit" class="search-by-date">Show</button>
                        </div>
                    </form>
                </div>
                <!-- <div class="account-balance">
                    <div class="balance-label">Account Balance</div>
                    <div class="balance-amount">Rs. <?php echo $chefData['data'][0]['account_balance']; ?></div>
                </div> -->
            </div>

            <div class="section-three">
                <span class="section-title">Dashboard Overview</span>
                <div class="stat-cards">
                    <div class="stat-card accepted-orders">
                        <?php 
                            $ordersRevenue = $orders->getOrdersRevenueByChefId($cook_id, $startDate ?? null, $endDate ?? null);
                        ?>
                        <span class="accepted-icon">Revenue</span>
                        <span class="stat-number accepted-earnings">Rs. <?php echo $ordersRevenue['data'][0]['total_earnings'] ?? 0; ?></span>
                        <!-- <span class="stat-number accepted-orders-number">Orders <?php echo $acceptedOrderCount['data'][0]['sold_orders'] ?? 0; ?></span> -->
                    </div>
                    <div class="stat-card rejected-orders">
                        <?php
                            $totalOrders = $orders->getOrdersCountByChefId($cook_id, $startDate ?? null, $endDate ?? null);
                        ?>                            
                        <span class="rejected-icon">Orders</span>
                        <span class="stat-number rejected-earnings"><?php echo $totalOrders['data'][0]['total_orders'] ?? 0; ?></span>
                    </div>
                    <div class="stat-card acceptence-rate">
                        <?php
                            $totalReviews = $reviews->getReviewsCountByRevieweeId($cook_id, $startDate ?? null, $endDate ?? null);
                        ?>
                        <span class="acceptence-icon">Reviews</span>
                        <span class="stat-number acceptence-rate-number"><?php echo $totalReviews['data'][0]['review_count'] ?? 0; ?></span>
                    </div>
                </div> 

                <div class="order-history-title">Order History</div>
                <div class="order-history">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order Reference ID</th>
                                <th>Order Items</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $orders = new Order($db);
                                $ordersData = $orders->getOrdersByChefId($cook_id);
                                
                                if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                                    foreach($ordersData['data'] as $order) {
                                        $orderDateTime = new DateTime($order['created_at']);
                                        
                                        // Filter by date range
                                        if ($orderDateTime < $startDateTime || $orderDateTime > $endDateTime) {
                                            continue;
                                        }
                                        
                                        $customer_id = $order['customer_id'];
                                        $customer = new Customer($db);
                                        $customerData = $customer->getById($customer_id);
                                        $customerName = htmlspecialchars($customerData['data'][0]['first_name'] ?? 'Unknown') . ' ' . htmlspecialchars($customerData['data'][0]['last_name'] ?? '');
                                        $orderId = htmlspecialchars($order['id'] ?? '');
                                        $orderReferenceId = htmlspecialchars($order['order_number'] ?? '');
                                        $orderItems = $orders->getOrderItemsByOrderId($orderId);
                                        $totalPrice = htmlspecialchars($order['subtotal'] ?? '0');
                                        $orderStatus = htmlspecialchars($order['order_status'] ?? '');
                                        $orderStatusClass = 'status-' . strtolower(trim(str_replace([' ', '-'], '_', $orderStatus)));
                                        $orderDate = date('Y-m-d', strtotime($order['created_at']));
                                        
                                        ?>
                                        <tr>
                                            <td><?php echo $orderReferenceId; ?></td>
                                            <td>
                                                <?php
                                                    if(!empty($orderItems) && isset($orderItems['data']) && !empty($orderItems['data'])) {
                                                        foreach($orderItems['data'] as $item) {
                                                            $mealId = $item['meal_id'];
                                                            $meal = new Meal($db);
                                                            $mealData = $meal->getMealById($mealId);
                                                            $mealName = htmlspecialchars($mealData['data'][0]['name'] ?? 'Unknow Meal');
                                                            echo '<div class="order-item">' . $mealName . ' x ' . $item['quantity'] . '</div>';
                                                        }
                                                    }
                                                ?>
                                            </td>
                                            <td>Rs. <?php echo number_format($totalPrice, 2); ?></td>
                                            <td><span class="status-badge <?php echo $orderStatusClass; ?>"><?php echo ucfirst(str_replace('_', ' ', $orderStatus)); ?></span></td>
                                            <td><?php echo $orderDate; ?></td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 20px; color: #999;">No orders found</td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section-four">
                <span class="section-title">Customer Feedback</span>
                <div>
                    <span class="rating-rating">Ratings</span>
                    <span class="rating"><?php echo $averageReviewRating; ?> ⭐</span>
                    <div class="rating-additional">
                        <span class="rating-star"></span>
                        <span class="total-ratings"><?php echo $filteredReviewCount; ?> ratings</span>
                    </div>
                </div>
                <div class="customer-reviews">
                    <?php 
                        foreach($reviewsData['data'] as $review) {
                            if($review['reviewer_type'] === 'customer') {
                                $reviewerId = $review['reviewer_id'];
                                $reviewerType = $review['reviewer_type'];
                                $customer = new Customer();
                                $customerData = $customer->getById($reviewerId);
                                $reviewerName = $customerData['data'][0]['first_name'] . ' ' . $customerData['data'][0]['last_name'];
                                $reviewText = $review['review_text'];
                                $rating = $review['rating'];
                                $reviewDate = date('Y-m-d', strtotime($review['created_at']));
                                $reviewDateTime = new DateTime($review['created_at']);
                            } else if($review['reviewer_type'] === 'driver') {
                                $reviewerId = $review['reviewer_id'];
                                $reviewerType = $review['reviewer_type'];
                                $driver = new Driver();
                                $driverData = $driver->getDriverById($reviewerId);
                                $reviewerName = $driverData['data'][0]['first_name'] . ' ' . $driverData['data'][0]['last_name'];
                                $reviewText = $review['review_text'];
                                $rating = $review['rating'];
                                $reviewDate = date('Y-m-d', strtotime($review['created_at']));
                                $reviewDateTime = new DateTime($review['created_at']);

                            }

                            if($startDateTime && $endDateTime) {
                                if ($reviewDateTime  < $startDateTime || $reviewDateTime > $endDateTime) {
                                    continue;
                                }
                            }

                            ?>

                                <div class="review-card">
                                    <div class="review-info">
                                        <div class="reviewer-name-type">
                                            <span class="customer-name"><?php echo $reviewerName ?></span>
                                            <span class="reviewer-type"><?php echo '(' . ucfirst($reviewerType) . ')'; ?></span>
                                        </div>
                                        <div class="review-date">
                                            <span class="review-date-date"><?php echo $reviewDate ?></span>
                                        </div>
                                    </div>
                                    <span class="rate"><?php echo $rating ?> ⭐</span>
                                    <div class="review-text"><?php echo $reviewText ?></div>
                                </div>

                            <?php
                        }

                    ?>

                </div>
            </div>            
        </div>        
    </div>
    <div id="footer">        
        <?php include '../includes/components/footer.php' ?>
    </div>
    
</body>
</html>