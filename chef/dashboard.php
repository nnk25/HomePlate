<?php
    session_start();
    require_once '../includes/Auth.php';
    require_once '../includes/Database.php';
    require_once '../includes/Order.php';
    require_once '../includes/Meal.php';
    require_once '../includes/Users/Chef.php';
    require_once '../includes/Review.php';
    require_once '../includes/Users/Customer.php';

    $user = Auth::isLoggedIn('chef');
    if(!$user){
        header("Location: ../login/index.php");
        exit();
    }

    $cook_id = $_SESSION['user_id'];
    $db = new Database();
    $chef = new Chef();
    $reviews = new Review();

    //get chef Id
    $chefData= $chef->getChefById($cook_id);
    // $chefId = $chefData['data'][0]['id'];
    $reviewsData = $reviews->getReviewsByRevieweeId($cook_id);
    $startDate = date('Y-m-d', strtotime('-1 month'));
    $endDate = date('Y-m-d');
    $startDateTime = new DateTime($startDate . ' 00:00:00');
    $endDateTime = new DateTime($endDate . ' 23:59:59');

    $acceptedOrderCount;
    $cancelledOrderCount;
    $acceptenceRate;

    if(isset($_POST['submit'])) {
        if(!empty($_POST['startDate']) && !empty($_POST['endDate'])){
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            $startDateTime = new DateTime($_POST['startDate'] . ' 00:00:00');
            $endDateTime = new DateTime($_POST['endDate'] . ' 23:59:59');

            header("Location: dashboard.php?startDate=$startDate&endDate=$endDate");
            exit();
        }
    }

    if(isset($_GET['startDate']) && isset($_GET['endDate'])) {
        $startDate = $_GET['startDate'];
        $endDate = $_GET['endDate'];
        $startDateTime = new DateTime($_GET['startDate'] . ' 00:00:00');
        $endDateTime = new DateTime($_GET['endDate'] . ' 23:59:59');
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/chef/new_dashboard.css">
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
                <div class="account-balance">
                    <div class="balance-label">Account Balance</div>
                    <div class="balance-amount">Rs. <?php echo $chefData['data'][0]['account_balance']; ?></div>
                    <button class="withdraw-btn" type="button">Withdraw</button>
                </div>
            </div>

            <div class="section-two">
                <div class="date-filter">
                    <span class="monitor-by-date">Monitor By Date</span>
                    <form action="" method="POST">
                        <div class="dates">
                            <input type="date" class="start-date" name="startDate" placeholder="Start Date" value="<?php echo $startDate; ?>">
                            <span class="to-label" >to</span>
                            <input type="date" class="end-date" name="endDate" placeholder="End Date" value="<?php echo $endDate; ?>">
                            <button type="submit" name="submit" class="search-by-date">Show</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="section-three">
                <span class="section-title">Orders And Earnings</span>
                <div class="stat-cards">
                    <div class="stat-card accepted-orders">
                        <?php 
                            $accpetedOrdersEarnings = $chef->getChefNetEarnings($cook_id, $startDate ?? null, $endDate ?? null);
                            $acceptedOrderCount = $chef->getSoldOrdersCount($cook_id, $startDate ?? null, $endDate ?? null);
                         ?>
                        <span class="accepted-icon">Accepted</span>
                        <span class="stat-number accepted-earnings">Rs. <?php echo $accpetedOrdersEarnings['data'][0]['total_earnings'] ?? 0; ?></span>
                        <span class="stat-number accepted-orders-number">Orders <?php echo $acceptedOrderCount['data'][0]['sold_orders'] ?? 0; ?></span>
                    </div>
                    <div class="stat-card rejected-orders">
                        <?php
                            $cancelledOrderLostEarnings = $chef->getCancelledOrdersLostEarnings($cook_id, $startDate ?? null, $endDate ?? null);
                            $cancelledOrderCount = $chef->getCancelledOrdersCount($cook_id, $startDate ?? null, $endDate ?? null); ?>
                        <span class="rejected-icon">Rejected</span>
                        <span class="stat-number rejected-earnings">Rs.<?php echo $cancelledOrderLostEarnings['data'][0]['lost_earnings'] ?? 0; ?></span>
                        <span class="stat-number rejected-orders-number">Orders <?php echo $cancelledOrderCount['data'][0]['cancelled_orders'] ?? 0; ?></span>
                    </div>
                    <div class="stat-card acceptence-rate">
                        <?php
                            $acceptenceRate = $acceptedOrderCount['data'][0]['sold_orders'] * 100 / max(1, ($acceptedOrderCount['data'][0]['sold_orders'] + $cancelledOrderCount['data'][0]['cancelled_orders']));
                        ?>
                        <span class="acceptence-icon">Acceptance Rate</span>
                        <span class="stat-number acceptence-rate-number"><?php echo round($acceptenceRate, 2) ?? 0; ?>%</span>
                    </div>
                </div> 

                <div class="order-history">
                    
                </div>
            </div>

            <div class="section-four">
                <span class="section-title">Customer Feedback</span>
                <div>
                    <span class="rating-rating">Ratings</span>
                    <span class="rating"><?php echo $chefData['data'][0]['rating_average'] ?? 0; ?> ⭐</span>
                    <div class="rating-additional">
                        <span class="rating-star"></span>
                        <span class="total-ratings"><?php echo $chefData['data'][0]['total_ratings'] ?? 0; ?> ratings</span>
                    </div>
                </div>
                <div class="customer-reviews">
                    <?php 
                        foreach($reviewsData['data'] as $review) {
                            $customerUserId = $review['reviewer_id'];
                            $customer = new Customer();
                            $customerData = $customer->getById($customerUserId);
                            $customerName = $customerData['data'][0]['first_name'] . ' ' . $customerData['data'][0]['last_name'];
                            $reviewText = $review['review_text'];
                            $rating = $review['rating'];
                            $reviewDate = date('Y-m-d', strtotime($review['created_at']));
                            $reviewDateTime = new DateTime($review['created_at']);

                            if($startDateTime && $endDateTime) {
                                if ($reviewDateTime  < $startDateTime || $reviewDateTime > $endDateTime) {
                                    continue;
                                }
                            }

                            ?>

                            <div class="review-card">
                                <div class="review-info">
                                    <span class="customer-name"><?php echo $customerName ?></span>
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