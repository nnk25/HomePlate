<?php
    session_start();

    require_once '../includes/Auth.php';
    require_once '../includes/Database.php';
    require_once '../includes/Order.php';
    require_once '../includes/Users/Chef.php';
    require_once '../includes/Users/Customer.php';
    require_once '../includes/Meal.php';

    $user = Auth::isLoggedIn('chef');
    // $auth = new Auth();

    // $isSetupComplete = $auth->isChefSetupComplete($_SESSION['user_id'] ?? 0);
    // if(!$isSetupComplete) {
    //     header("Location: setup.php");
    //     exit();
    // }

    if(!$user) {
        header("Location: ../login/index.php");
    }

    $chef_id = $_SESSION['user_id'];

    $db = new Database();
    $chef = new Chef($db);
    $chefData = $chef->getChefById($chef_id);
    $orders = new Order($db);
    $customer = new Customer($db);
    $customer_address_object = new CustomerAddress($db);
    $meal = new Meal($db);
    $pendingCount = 0;
    $preparingCount = 0;
    $finishedCount = 0;
    $pickedUpCount = 0;
    $deliveredCount = 0;

    $ordersData = $orders->getOrdersByChefId($chef_id);
    $today = (new DateTime('now', new DateTimeZone('Asia/Colombo')))->format('Y-m-d');
    $currentTime = (new DateTime('now', new DateTimeZone('Asia/Colombo')))->format('H:i:s');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $orderId = $_POST['orderId'] ?? null;
        $action = $_POST['action'] ?? null;

        if(!$orderId || !$action) {
            echo json_encode(['success' => false, 'message' => 'Missing parameters']);
            exit();
        }

        $statusMap = [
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

        if($result || (is_array($result) && !isset($result['success']))) {
            echo json_encode(['success' => true, 'message' => 'Order updated successfully', 'status' => $newStatus]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update order status']);
        }

        exit();
    }

    if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
        foreach($ordersData['data'] as $order) {
            $pendingCount += count(getOrderRenderGroups($order, $orders, $today, $currentTime, 'pending'));
            $preparingCount += count(getOrderRenderGroups($order, $orders, $today, $currentTime, 'preparing'));
            $finishedCount += count(getOrderRenderGroups($order, $orders, $today, $currentTime, 'ready'));
            $pickedUpCount += count(getOrderRenderGroups($order, $orders, $today, $currentTime, 'picked_up'));
            $deliveredCount += count(getOrderRenderGroups($order, $orders, $today, $currentTime, 'delivered'));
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
        }

        return 'Just now';
    }

    function getScheduledTimeLabel($deliverDate, $deliverTime) {
        if (empty($deliverDate) || empty($deliverTime)) {
            return 'Scheduled';
        }

        $timeWithSeconds = strlen($deliverTime) === 5 ? $deliverTime . ':00' : $deliverTime;
        $scheduledAt = DateTime::createFromFormat('Y-m-d H:i:s', $deliverDate . ' ' . $timeWithSeconds, new DateTimeZone('Asia/Colombo'));

        if (!$scheduledAt) {
            return 'Scheduled';
        }

        $today = (new DateTime('now', new DateTimeZone('Asia/Colombo')))->format('Y-m-d');

        if ($deliverDate === $today) {
            return 'At ' . $scheduledAt->format('h:i A');
        }

        return 'Scheduled for ' . $scheduledAt->format('M d, Y h:i A');
    }

    function isOrderCreatedToday($order, $today) {
        if (empty($order['created_at'])) {
            return false;
        }

        $createdAt = new DateTime($order['created_at'], new DateTimeZone('Asia/Colombo'));
        return $createdAt->format('Y-m-d') === $today;
    }

    function getOrderRenderGroups($order, $orders, $today, $currentTime, $targetStatus) {
        $orderType = $order['order_type'] ?? 'one_time';
        $orderId = (int) ($order['id'] ?? 0);
        $orderStatus = $order['order_status'] ?? '';

        if (!isOrderCreatedToday($order, $today)) {
            return [];
        }

        if ($orderStatus !== $targetStatus) {
            return [];
        }

        $items = $orders->getOrderItemsByOrderId($orderId);
        $deliverDate = $order['deliver_date'] ?? null;
        $deliverTime = $order['deliver_time'] ?? null;
        $timeLabel = ($orderType === 'scheduled' && !empty($deliverDate) && !empty($deliverTime))
            ? getScheduledTimeLabel($deliverDate, $deliverTime)
            : getTimeElapsed($order['created_at']);

        return [[
            'items' => (!empty($items['data']) && is_array($items['data'])) ? $items['data'] : [],
            'time_label' => $timeLabel,
            'display_status' => $targetStatus,
            'group_meta' => [
                'order_type' => $orderType,
                'deliver_date' => $deliverDate,
                'deliver_time' => $deliverTime
            ]
        ]];
    }

    function renderOrder($order, $orders, $customer, $customer_address_object, $meal, $orderItemsData = null, $timeLabel = null, $displayStatus = null, $groupMeta = null) {
        $customer_id = htmlspecialchars($order['customer_id'] ?? '');
        $customer_data = $customer->getById($customer_id);
        $customer_profile_image = htmlspecialchars($customer_data['data'][0]['profile_image'] ?? '');
        $customer_profile_image_url = $customer_profile_image ? '../uploads/chef/profile_images/' . basename($customer_profile_image) : '../assets/img/Customer/customer-default-profile-image.png';
        $customer_name = htmlspecialchars($customer_data['data'][0]['first_name']) . ' ' . htmlspecialchars($customer_data['data'][0]['last_name']);
        $customer_address_data = $customer_address_object->getAddresses($customer_id);
        $customer_address = !empty($customer_address_data['data']) && is_array($customer_address_data['data']) ? htmlspecialchars($customer_address_data['data'][0]['address_line1']) . ', ' . htmlspecialchars($customer_address_data['data'][0]['address_line2']) . ', ' . htmlspecialchars($customer_address_data['data'][0]['city']) : 'No address';
        $order_id = (int) ($order['id'] ?? 0);
        $order_type = htmlspecialchars($order['order_type'] ?? '');
        $resolvedStatus = $displayStatus ?? ($order['order_status'] ?? 'pending');
        $resolvedGroupMeta = is_array($groupMeta) ? $groupMeta : ['order_type' => $order_type, 'deliver_date' => null, 'deliver_time' => null];

        if ($orderItemsData === null) {
            $orderItemsData = $orders->getOrderItemsByOrderId($order_id);
        }

        if ($timeLabel === null) {
            $timeLabel = getTimeElapsed($order['created_at']);
        }

        $renderableItems = !empty($orderItemsData['data']) && is_array($orderItemsData['data']) ? $orderItemsData['data'] : [];
        $popupItems = [];
        $sub_quantity = 0;
        $sub_total = 0;

        foreach ($renderableItems as $item) {
            $meal_id = htmlspecialchars($item['meal_id']);
            $meal_data = $meal->getMealById($meal_id);
            $meal_image = $meal->getMealImageByMealId($meal_id);
            $meal_image_url = $meal_image ? '../uploads/meal_images/' . htmlspecialchars(basename($meal_image)) : '../assets/img/icons/meal-default-image.png';
            $quantity = (int) ($item['quantity'] ?? 0);
            $unit_price = (float) ($item['unit_price'] ?? 0);

            $popupItems[] = [
                'name' => htmlspecialchars($meal_data['data'][0]['name']),
                'image' => $meal_image_url,
                'quantity' => $quantity,
                'unit_price' => $unit_price
            ];

            $sub_quantity += $quantity;
            $sub_total += $unit_price;
        }

        $previewOrderText = 'No items';
        $remainingItemsQuantity = 0;
        if (!empty($popupItems)) {
            $firstPreviewItem = $popupItems[0];
            $previewOrderText = $firstPreviewItem['name'] . ' x ' . (int) $firstPreviewItem['quantity'];

            for ($i = 1; $i < count($popupItems); $i++) {
                $remainingItemsQuantity += (int) ($popupItems[$i]['quantity'] ?? 0);
            }
        }

        $order_data = json_encode([
            'order_id' => $order_id,
            'customer_name' => $customer_name,
            'customer_address' => $customer_address,
            'status' => $resolvedStatus,
            'type' => $order_type,
            'time_label' => $timeLabel,
            'order_type' => $resolvedGroupMeta['order_type'] ?? $order_type,
            'deliver_date' => $resolvedGroupMeta['deliver_date'] ?? null,
            'deliver_time' => $resolvedGroupMeta['deliver_time'] ?? null,
            'items' => $popupItems,
            'total_quantity' => $sub_quantity,
            'total' => $sub_total
        ]);

        ?>
        <div class="order" data-order='<?php echo $order_data; ?>' onclick="showOrderPopup(this)">
            <div class="order-request">
                <div class="profile-image">
                    <img src="<?php echo $customer_profile_image_url; ?>" alt="Profile Image" class="profile-image">
                </div>
                <div class="customer-name-order">
                    <div class="customer-name"><?php echo $customer_name; ?></div>
                    <div class="order-details">
                        <p class="order-item"><?php echo $previewOrderText; ?></p>
                        <?php if ($remainingItemsQuantity > 0): ?>
                            <span class="order-item-extra">+<?php echo $remainingItemsQuantity; ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="time"><?php echo htmlspecialchars($timeLabel); ?></div>
            <div class="order-item-quantity">Qty: <?php echo $sub_quantity; ?></div>
            <div class="order-type <?php echo str_replace('_', '-', strtolower($order_type)); ?>"><?php echo htmlspecialchars(ucfirst($order_type)); ?></div>
            <div class="order-total">Rs. <?php echo number_format($sub_total, 2); ?></div>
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
    <link rel="stylesheet" href="../assets/css/chef/order_management.css">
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
                    track preparation and delivery status, and update orders easily to ensure timely and accurate
                    homemade food delivery.
                </span>
            </div>
            <div class="page-actions">
                <button type="button" id="refreshOrdersBtn" style="float:right;margin-right:60px;">Refresh Orders</button>
            </div>

            <!-- Status tabs -->

            <div class="tab-box">
                <div class="tab" id="pendingTab">
                    <button class="tab-button active">Pending</button>
                    <div class="order-count-notify"><?php echo $pendingCount; ?></div>
                </div>
                <div class="tab" id="preparingTab">
                    <button class="tab-button">Preparing</button>
                    <div class="order-count-notify"><?php echo $preparingCount; ?></div>
                </div>
                <div class="tab" id="readyTab">
                    <button class="tab-button">Ready</button>
                    <div class="order-count-notify"><?php echo $finishedCount; ?></div>
                </div>
                <div class="tab" id="pickedUpTab">
                    <button class="tab-button">Picked Up</button>
                    <div class="order-count-notify"><?php echo $pickedUpCount; ?></div>
                </div>
                <div class="tab" id="deliveredTab">
                    <button class="tab-button">Delivered</button>
                    <div class="order-count-notify"><?php echo $deliveredCount; ?></div>
                </div>
            </div>

            <div class="content-box">
                <!--Pending orders-->
                <div class="content active" id="pendingContent">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            $pendingOrders = $ordersData['data'];
                            usort($pendingOrders, function ($a, $b) {
                                $aTime = isset($a['created_at']) ? strtotime($a['created_at']) : 0;
                                $bTime = isset($b['created_at']) ? strtotime($b['created_at']) : 0;
                                return $bTime <=> $aTime;
                            });

                            foreach ($pendingOrders as $order) {
                                if (($order['order_status'] ?? '') !== 'pending') {
                                    continue;
                                }

                                $renderGroups = getOrderRenderGroups($order, $orders, $today, $currentTime, 'pending');
                                foreach ($renderGroups as $group) {
                                    if (empty($group['items'])) {
                                        continue;
                                    }

                                    renderOrder($order, $orders, $customer, $customer_address_object, $meal, ['data' => $group['items']], $group['time_label'], $group['display_status'], $group['group_meta']);
                                    $hasOrders = true;
                                }
                            }
                        }

                        if (!$hasOrders) {
                            echo '<div class="no-orders"> No pending orders today</div>';
                        }
                    ?>
                </div>

                <!--Preparing-->
                <div class="content" id="preparingContent">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                $renderGroups = getOrderRenderGroups($order, $orders, $today, $currentTime, 'preparing');
                                foreach ($renderGroups as $group) {
                                    if (empty($group['items'])) {
                                        continue;
                                    }

                                    renderOrder($order, $orders, $customer, $customer_address_object, $meal, ['data' => $group['items']], $group['time_label'], $group['display_status'], $group['group_meta']);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<div class="no-orders"> No preparing meals today</div>';
                        }
                    ?>
                </div>

                <!--Ready-->
                <div class="content" id="readyContent">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                $renderGroups = getOrderRenderGroups($order, $orders, $today, $currentTime, 'ready');
                                foreach ($renderGroups as $group) {
                                    if (empty($group['items'])) {
                                        continue;
                                    }

                                    renderOrder($order, $orders, $customer, $customer_address_object, $meal, ['data' => $group['items']], $group['time_label'], $group['display_status'], $group['group_meta']);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<div class="no-orders"> No ready orders today</div>';
                        }
                    ?>
                </div>

                <!--Picked Up-->
                <div class="content" id="pickedupContent">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                $renderGroups = getOrderRenderGroups($order, $orders, $today, $currentTime, 'picked_up');
                                foreach ($renderGroups as $group) {
                                    if (empty($group['items'])) {
                                        continue;
                                    }

                                    renderOrder($order, $orders, $customer, $customer_address_object, $meal, ['data' => $group['items']], $group['time_label'], $group['display_status'], $group['group_meta']);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<div class="no-orders"> No picked up orders today</div>';
                        }
                    ?>
                </div>

                <!--Delivered-->
                <div class="content" id="deliveredContent">
                    <?php
                        $hasOrders = false;
                        if(!empty($ordersData) && isset($ordersData['data']) && !empty($ordersData['data'])) {
                            foreach ($ordersData['data'] as $order) {
                                $renderGroups = getOrderRenderGroups($order, $orders, $today, $currentTime, 'delivered');
                                foreach ($renderGroups as $group) {
                                    if (empty($group['items'])) {
                                        continue;
                                    }

                                    renderOrder($order, $orders, $customer, $customer_address_object, $meal, ['data' => $group['items']], $group['time_label'], $group['display_status'], $group['group_meta']);
                                    $hasOrders = true;
                                }
                            }
                        }
                        if (!$hasOrders) {
                            echo '<div class="no-orders"> No delivered orders today</div>';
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
    <script>
    const refreshOrdersBtn = document.getElementById('refreshOrdersBtn');
    if (refreshOrdersBtn) {
        refreshOrdersBtn.addEventListener('click', function() {
            window.location.reload();
        });
    }
    </script>
</body>

</html>