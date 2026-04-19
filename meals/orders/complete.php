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
    header('Location: index.php');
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
    header('Location: index.php');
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
    <link rel="stylesheet" href="../../assets/css/customer/order-complete.css">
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
            $isSelfPickup = ($orderData['delivery_method'] ?? '') === 'pickup';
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
                            <span
                                class="info-value"><?= htmlspecialchars((string) $orderData['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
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
                        <span class="summary-value">Rs.
                            <?= htmlspecialchars((string) $orderData['subtotal'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Delivery Fee</span>
                        <span class="summary-value">Rs.
                            <?= htmlspecialchars((string) $orderData['delivery_fee'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="summary-row total-row">
                        <span class="summary-label">Total</span>
                        <span class="summary-value">Rs.
                            <?= htmlspecialchars((string) $orderData['total_amount'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>

                <div style="margin-top: 24px; text-align: center;">
                    <a href="status/<?= $isSelfPickup ? 'self-pickup.php' : 'index.php' ?>?orderNumber=<?= urlencode($orderData['order_number']) ?>" class="btn btn-primary"
                        style="display: inline-block;">Track this order</a>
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