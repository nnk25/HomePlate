<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar Navigation</title>
    <?php require_once __DIR__ . '/../../config.php'; ?>
    <link rel="stylesheet" href="<?= asset_url('css/chef/chef_sidebar.css') ?>">
    <script>window.APP_CONFIG = <?= app_js_config() ?>;</script>
</head>
<body>
    <?php
    require_once __DIR__ . '/../Database.php';
    require_once __DIR__ . '/../Order.php';

    $current_page = basename($_SERVER['PHP_SELF']);
    $orderCount = 0;

    if (!empty($_SESSION['user_id'])) {
        try {
            $orderObj = new Order();
            $ordersData = $orderObj->getOrdersByChefId((int) $_SESSION['user_id']);
            $statusList = ['pending', 'preparing', 'ready', 'picked_up', 'delivered'];
            $today = (new DateTime('now', new DateTimeZone('Asia/Colombo')))->format('Y-m-d');
            $currentTime = (new DateTime('now', new DateTimeZone('Asia/Colombo')))->format('H:i:s');

            if (!empty($ordersData['data']) && is_array($ordersData['data'])) {
                foreach ($ordersData['data'] as $order) {
                    $orderType = $order['order_type'] ?? 'one_time';

                    if ($orderType === 'scheduled') {
                        $orderId = (int) ($order['id'] ?? 0);
                        $scheduledItems = $orderObj->getScheduledOrderItemsByOrderId($orderId, $today, $currentTime);

                        if (!empty($scheduledItems['data']) && is_array($scheduledItems['data'])) {
                            $groupedSlots = [];

                            foreach ($scheduledItems['data'] as $item) {
                                $itemStatus = $item['order_item_status'] ?? 'pending';
                                $deliverDate = $item['deliver_date'] ?? null;
                                $deliverTime = $item['deliver_time'] ?? null;

                                if (!in_array($itemStatus, $statusList, true) || empty($deliverDate) || empty($deliverTime)) {
                                    continue;
                                }

                                $slotKey = $itemStatus . '|' . $deliverDate . ' ' . $deliverTime;
                                $groupedSlots[$slotKey] = true;
                            }

                            $orderCount += count($groupedSlots);
                        }
                    } else {
                        $status = $order['order_status'] ?? '';
                        if (in_array($status, $statusList, true)) {
                            $orderCount++;
                        }
                    }
                }
            }
        } catch (Throwable $e) {
            $orderCount = 0;
        }
    }
    ?>
    <aside id="sidebar" class="sidebar">
        <nav>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="order_management.php" class="<?php echo ($current_page == 'order_management.php') ? 'active' : ''; ?>">
                        Orders
                        <span class="order-count-badge"><?php echo $orderCount > 0 ? (int) $orderCount : ''; ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="meal_management.php" class="<?php echo ($current_page == 'meal_management.php') ? 'active' : ''; ?>">
                        Meals
                    </a>
                </li>
                <li class="nav-item">
                    <a href="profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
                        Profile
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
                        Complaints
                    </a>
                </li> -->
    
            </ul>
        </nav>
    </aside>

    <script>
        const orderCountBadge = document.querySelector('.order-count-badge');
        if (orderCountBadge) {
            const count = parseInt(orderCountBadge.textContent);
            if (isNaN(count) || count <= 0) {
                orderCountBadge.style.display = 'none';
            }
        }
    </script>

</body>
</html>