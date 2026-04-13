<?php
ob_start();
require_once '../../includes/Auth.php';
if (!isset($_SESSION)) {
    session_start();
}
require_once '../../includes/Order.php';
require_once '../../includes/Users/Chef.php';
require_once '../../includes/Meal.php';

$orderObj = new Order();
$chefObj = new Chef();
$mealObj = new Meal();

$raw = $_GET['orderNumbers'] ?? '';
$orderNumbers = array_values(array_unique(array_filter(array_map('trim', explode(',', $raw)))));
if (empty($orderNumbers) && !empty($_GET['orderNumber'])) {
    $orderNumbers = [trim((string) $_GET['orderNumber'])];
}

$ordersPayload = [];
$customerId = $_SESSION['user_id'] ?? null;
if (!$customerId) {
    header('Location: ../explore/index.php');
    exit;
}

foreach ($orderNumbers as $num) {
    if ($num === '') {
        continue;
    }
    $orderInfo = $orderObj->getOrdersByFilter([
        'order_number' => $num,
        'customer_id'  => $customerId,
        'limit'        => 1,
    ]);
    if (!$orderInfo['success'] || empty($orderInfo['data'])) {
        continue;
    }
    $row = $orderInfo['data'][0];
    $chefName = '';
    $chefRes = $chefObj->getChefById($row['cook_id']);
    if (!empty($chefRes['data'][0])) {
        $c = $chefRes['data'][0];
        $chefName = trim($c['business_name'] ?? '') ?: trim(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? ''));
    }
    $ordersPayload[] = [
        'order'     => $row,
        'chef_name' => $chefName,
    ];
}

if (empty($ordersPayload)) {
    header('Location: ../explore/index.php');
    exit;
}

$orderCountComplete = count($ordersPayload);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Pending - HomeMade Eats</title>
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
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px 20px 40px;
        }

        @media (min-width: 768px) {
            .container {
                padding: 40px 60px 60px;
            }
        }

        /* Success Section */
        .success-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .checkmark {
            width: 80px;
            height: 80px;
            background-color: #3BB44A;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            animation: checkmarkPop 0.6s ease-out;
        }

        @keyframes checkmarkPop {
            0% { transform: scale(0); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .checkmark svg {
            width: 40px;
            height: 40px;
            stroke: white;
            stroke-width: 3;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .success-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .success-subtitle {
            font-size: 18px;
            color: #666;
        }

        @media (max-width: 767px) {
            .success-title {
                font-size: 28px;
            }
            .success-subtitle {
                font-size: 16px;
            }
        }

        /* Receipt Card */
        .orders-complete-list {
            display: flex;
            flex-direction: column;
            gap: 28px;
            margin-bottom: 8px;
        }

        .receipt-card-index {
            font-size: 13px;
            font-weight: 600;
            color: #3BB44A;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 12px;
        }

        .receipt-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        @media (max-width: 767px) {
            .receipt-card {
                padding: 24px 20px;
            }
        }

        .receipt-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }

        .order-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        @media (max-width: 767px) {
            .order-info {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        /* Order Items */
        .order-items {
            margin-bottom: 24px;
        }

        .items-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #333;
        }

        .item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 16px;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .item-quantity {
            font-size: 14px;
            color: #666;
        }

        .item-schedule {
            font-size: 13px;
            color: #666;
            margin-top: 4px;
        }

        .item-price {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        /* Order Summary */
        .order-summary {
            border-top: 2px solid #f0f0f0;
            padding-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .summary-row:last-child {
            margin-bottom: 0;
        }

        .summary-label {
            font-size: 16px;
            color: #666;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .total-row {
            border-top: 1px solid #f0f0f0;
            padding-top: 16px;
            margin-top: 16px;
        }

        .total-row .summary-label,
        .total-row .summary-value {
            font-size: 20px;
            font-weight: 700;
            color: #3BB44A;
        }

        .payment-method {
            background: #f8f9fa;
            padding: 16px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }

        /* Feedback Section */
        .feedback-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 32px;
        }

        @media (max-width: 767px) {
            .feedback-section {
                grid-template-columns: 1fr;
            }
        }

        .feedback-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .feedback-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .feedback-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .star-rating {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }

        .star {
            width: 32px;
            height: 32px;
            cursor: pointer;
            fill: #e0e0e0;
            transition: fill 0.2s ease;
        }

        .star:hover,
        .star.active {
            fill: #ffc107;
        }

        .comment-box {
            width: 100%;
            min-height: 80px;
            padding: 12px;
            border: 2px solid #f0f0f0;
            border-radius: 8px;
            font-size: 14px;
            resize: vertical;
            font-family: inherit;
        }

        .comment-box:focus {
            outline: none;
            border-color: #3BB44A;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
        }

        @media (max-width: 767px) {
            .action-buttons {
                flex-direction: column;
            }
        }

        .btn {
            flex: 1;
            padding: 16px 24px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-primary {
            background-color: #3BB44A;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2a8f37;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: white;
            color: #3BB44A;
            border: 2px solid #3BB44A;
        }

        .btn-secondary:hover {
            background-color: #3BB44A;
            color: white;
            transform: translateY(-2px);
        }

        /* Extras */
        .extras {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-top: 1px solid #f0f0f0;
        }

        @media (max-width: 767px) {
            .extras {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
        }

        .loyalty-points {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #3BB44A;
            font-weight: 600;
        }

        .share-btn {
            background: none;
            border: 2px solid #e0e0e0;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            color: #666;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .share-btn:hover {
            border-color: #3BB44A;
            color: #3BB44A;
        }
    </style>
</head>
<body>
    <?php include '../../includes/components/searchnav.php'; ?>
    <div class="container">
        <!-- Success Section -->
        <div class="success-section">
            <div class="checkmark">
                <svg viewBox="0 0 24 24">
                    <polyline points="20,6 9,17 4,12"></polyline>
                </svg>
            </div>
            <h1 class="success-title"><?= $orderCountComplete > 1 ? 'Orders Placed' : 'Order Placed' ?></h1>
            <p class="success-subtitle"><?= $orderCountComplete > 1
                ? 'You have ' . (int) $orderCountComplete . ' separate orders (one per chef). Details for each are below.'
                : 'Wait till the chef accepts your order.' ?></p>
        </div>

        <div class="orders-complete-list">
        <?php foreach ($ordersPayload as $idx => $pack):
            $orderData = $pack['order'];
            $chefName = $pack['chef_name'];
            $on = htmlspecialchars($orderData['order_number'], ENT_QUOTES, 'UTF-8');
        ?>
        <div class="receipt-card">
            <?php if ($orderCountComplete > 1): ?>
            <p class="receipt-card-index">Order <?= (int) ($idx + 1) ?> of <?= (int) $orderCountComplete ?></p>
            <?php endif; ?>
            <div class="receipt-header">
                <div class="order-info">
                    <div class="info-item">
                        <span class="info-label">Order ID</span>
                        <span class="info-value"><?= $on ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Placed On</span>
                        <span class="info-value"><?= htmlspecialchars((string) $orderData['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <?php if ($chefName !== ''): ?>
                    <div class="info-item">
                        <span class="info-label">Chef / Kitchen</span>
                        <span class="info-value"><?= htmlspecialchars($chefName, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="order-items">
                <h3 class="items-title">Items</h3>
                <?php
                    $orderItems = $orderObj->getOrderItemsByOrderId($orderData['id']);
                    if (!empty($orderItems['data'])) {
                        foreach ($orderItems['data'] as $item) {
                            $mealInfo = $mealObj->getMealById($item['meal_id']);
                            if ($mealInfo['success'] && !empty($mealInfo['data'][0])) {
                                $mealRow = $mealInfo['data'][0];
                                $schedule = '';
                                if (!empty($item['deliver_date']) || !empty($item['deliver_time'])) {
                                    $parts = array_filter([$item['deliver_date'] ?? '', $item['deliver_time'] ?? '']);
                                    $schedule = '<div class="item-schedule">Scheduled: ' . htmlspecialchars(implode(' · ', $parts), ENT_QUOTES, 'UTF-8') . '</div>';
                                }
                                echo '
                                <div class="item">
                                    <div style="height:50px; width: 50px; background: #dddddd; margin: 10px; border-radius: 100%;"></div>
                                    <div class="item-details">
                                        <div class="item-name">' . htmlspecialchars($mealRow['name'], ENT_QUOTES, 'UTF-8') . '</div>
                                        <div class="item-quantity">Quantity: ' . (int) $item['quantity'] . '</div>
                                        ' . $schedule . '
                                    </div>
                                    <div class="item-price">Rs. ' . htmlspecialchars((string) $item['subtotal'], ENT_QUOTES, 'UTF-8') . '</div>
                                </div>';
                            }
                        }
                    }
                ?>
            </div>

            <div class="order-summary">
                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-value">Rs. <?= htmlspecialchars((string) $orderData['subtotal'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Delivery Fee</span>
                    <span class="summary-value">Rs. <?= htmlspecialchars((string) $orderData['delivery_fee'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="summary-row total-row">
                    <span class="summary-label">Total</span>
                    <span class="summary-value">Rs. <?= htmlspecialchars((string) $orderData['total_amount'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>

            <div style="margin-top: 24px; text-align: center;">
                <a href="status/?orderNumber=<?= urlencode($orderData['order_number']) ?>" class="btn btn-primary" style="display: inline-block;">Track this order</a>
            </div>
        </div>
        <?php endforeach; ?>
        </div>

        <div class="action-buttons" style="justify-content:center; width:100%;">
            <a href="../explore/index.php">
                <button class="btn btn-secondary">Browse More Meals</button>
            </a>
        </div>

    </div> 

    <script>
        // Star rating functionality
        document.querySelectorAll('.star-rating').forEach(rating => {
            const stars = rating.querySelectorAll('.star');
            
            stars.forEach((star, index) => {
                star.addEventListener('click', () => {
                    stars.forEach((s, i) => {
                        s.classList.toggle('active', i <= index);
                    });
                });
                
                star.addEventListener('mouseenter', () => {
                    stars.forEach((s, i) => {
                        s.style.fill = i <= index ? '#ffc107' : '#e0e0e0';
                    });
                });
            });
            
            rating.addEventListener('mouseleave', () => {
                stars.forEach(star => {
                    if (!star.classList.contains('active')) {
                        star.style.fill = '#e0e0e0';
                    }
                });
            });
        });

        // Button interactions
        // document.querySelector('.btn-primary').addEventListener('click', () => {
        //     alert('Redirecting to reorder...');
        // });

        // document.querySelector('.btn-secondary').addEventListener('click', () => {
        //     alert('Browsing more meals...');
        // });

        const shareBtn = document.querySelector('.share-btn');
        if (shareBtn) {
            shareBtn.addEventListener('click', () => {
                if (navigator.share) {
                    navigator.share({
                        title: 'My HomeMade Eats Receipt',
                        text: 'Check out my delicious order from HomeMade Eats!',
                        url: window.location.href
                    });
                } else {
                    alert('Receipt link copied to clipboard!');
                }
            });
        }
    </script>
</body>
</html>
<?php
ob_end_flush();
?>