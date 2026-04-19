<?php ob_start(); ?>
<?php require_once '../../includes/Auth.php'; ?>
<?php if(!isset($_SESSION)) { session_start(); } ?>
<?php
require_once '../../includes/Users/Customer.php';
require_once '../../includes/Meal.php';
require_once '../../includes/Order.php';
require_once '../../includes/Database.php';
$db = new Database();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/customer/checkout.css">
</head>

<body>
    <?php include '../../includes/components/searchnav.php' ?>

    <?php

    // FIX 1: $mealObj is now passed as a parameter instead of relying on outer scope
    function groupMealsByCook($cartId, $mealObj) {
        $customerCartObj = new CustomerCart();
        $cart = $customerCartObj->getCart($cartId);
        $mealGroups = [];

        if ($cart['success']) {
            foreach ($cart['data'] as $item) {
                $mealData = $mealObj->getMealById($item['meal_id']);
                if (!$mealData['rowCount']) {
                    continue;
                }

                $meal = $mealData['data'][0];
                $meal['quantity'] = $item['count'];
                $mealGroups[$meal['cook_id']][] = $meal;
            }
        }
        return $mealGroups;
    }

    // FIX 3: Removed unreachable `return false` after `throw`
    function createOrder(Order $orderObj, array $orderData, array $meals) {
        try {
            $orderId = $orderObj->createOrder($orderData);
            $orderObj->logOrderStatus($orderId, 'pending');
            foreach ($meals as $meal) {
                $orderObj->createOrderItem([
                    'order_id'               => $orderId,
                    'meal_id'                => $meal['id'],
                    'customization_requests' => $_POST['custom-request-' . $meal['id']] ?? '',
                    'quantity'               => $meal['quantity'],
                    'unit_price'             => $meal['price'],
                    'subtotal'               => $meal['price'] * $meal['quantity'],
                    'deliver_date'           => $meal['deliver_date'] ?? null,
                    'deliver_time'           => $meal['deliver_time'] ?? null,
                ]);
            }
            return true;
        } catch (Exception $e) {
            throw new Exception("Error placing order: " . $e->getMessage());
        }
    }

    if($_SERVER["REQUEST_METHOD"] == "GET") {
        if(!empty($_GET['cartId'])) {
            //group meals and calculat delivery fee
            $mealObj = new Meal();
            $mealGroups = groupMealsByCook($_GET['cartId'], $mealObj);
            $settings = $db->runQuery("SELECT setting_value FROM system_settings WHERE setting_key='default_delivery_fee'", []);
            $deliveryFee = floatval($settings["data"][0]["setting_value"]);
            $totalDeliveryFee = count($mealGroups) * $deliveryFee;
            $mealGroupCount = count($mealGroups);
        }
    }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $error = [];
    $customerAddressId = $_POST['saved-address'] ?? null;

    if (!empty($_POST['use_different_address'])) {

        $requiredFields = ['full_name', 'street_address_line1', 'city', 'postal_code'];

        foreach ($requiredFields as $field) {
            if (empty(trim($_POST[$field] ?? ''))) {
                $error['address_error'] = 'Please fill in all required delivery information.';
                break;
            }
        }

        if (empty($error)) {
            try {
                $customerAddressObj = new CustomerAddress();
                $customerAddressId = $customerAddressObj->addAddress(
                    $_SESSION['user_id'],
                    [
                        'address_line1' => $_POST['street_address_line1'],
                        'address_line2' => $_POST['street_address_line2'] ?? '',
                        'city'          => $_POST['city'],
                        'state'         => $_POST['state'] ?? '',
                        'postal_code'   => $_POST['postal_code'],
                        'country'       => $_POST['country'] ?? 'LK',
                        'is_default'    => 0
                    ]
                );
            } catch (Exception $e) {
                $error['address_error'] = 'Error saving address.';
            }
        }
    }

    if (!empty($_POST['card_payment'])) {
        foreach (['card_name', 'card_number', 'expiry_date', 'cvv'] as $field) {
            if (empty(trim($_POST[$field] ?? ''))) {
                $error['card_error'] = 'Please fill in all card details.';
                break;
            }
        }
    }

    // FIX 6: Validate delivery address BEFORE any order creation logic
    if (isset($_POST['delivery_method']) && $_POST['delivery_method'] === 'delivery') {
        if (empty($customerAddressId)) {
            $error['address_error'] = 'Please select or provide a delivery address for delivery.';
        }
    }

    // Ensure cash on delivery is only used for self pickup
    if (isset($_POST['payment']) && $_POST['payment'] === 'cash' && isset($_POST['delivery_method']) && $_POST['delivery_method'] === 'delivery') {
        $error['payment_error'] = 'Cash on Delivery is only available for self pickup. Please choose a card payment or select pickup.';
    }

    if (empty($error)) {

        $orderObj = new Order();
        $mealObj  = new Meal();
        $settings = $db->runQuery("SELECT setting_value FROM system_settings WHERE setting_key='default_delivery_fee'", []);
        $deliveryFee = floatval($settings["data"][0]["setting_value"]);

        // FIX 4: Only apply the delivery fee when the delivery method is 'delivery'
        $isDelivery      = isset($_POST['delivery_method']) && $_POST['delivery_method'] === 'delivery';
        $appliedDelivFee = $isDelivery ? $deliveryFee : 0.0;

        if (isset($_POST['cartId']) && $_POST['cartId'] > -1) {

            // FIX 1: Pass $mealObj to groupMealsByCook
            $mealGroups = groupMealsByCook($_POST['cartId'], $mealObj);

            // FIX 2: Instantiate $customerCartObj here, in the same scope where clearCart() is called
            $customerCartObj = new CustomerCart();

            // Enforce daily limits for cart items (cart orders are treated as one_time)
            $limitErrors = [];
            foreach ($mealGroups as $chefId => $meals) {
                foreach ($meals as $m) {
                    $check = checkMealDailyLimit($db, $m['id'], $m['quantity']);
                    if (!($check['ok'] ?? false)) {
                        $mealName = $check['name'] ?: ($m['name'] ?? 'Meal');
                        $limitErrors[] = $mealName . ': only ' . intval($check['available']) . ' left today';
                    }
                }
            }

            if (!empty($limitErrors)) {
                $error['order_error'] = 'Some items exceed daily limits: ' . implode('; ', $limitErrors);
            } else {
                $createdOrderNumbers = [];
                foreach ($mealGroups as $chefId => $meals) {

                    $subtotal = array_reduce($meals, function ($sum, $m) {
                        return $sum + ($m['price'] * $m['quantity']);
                    }, 0);

                    $orderData = [
                        'customer_id'           => $_SESSION['user_id'],
                        'cook_id'               => $chefId,
                        'order_number'          => "ORD-" . strtoupper(substr(uniqid(""), -4)),
                        'subtotal'              => $subtotal,
                        'delivery_fee'          => $appliedDelivFee,          // FIX 4
                        'total_amount'          => $subtotal + $appliedDelivFee, // FIX 4
                        'delivery_instructions' => $_POST['delivery_request'] ?? '',
                        'delivery_address_id'   => $customerAddressId,
                        'deliver_date'           => null,
                        'deliver_time'           => null,
                        'order_type'            => 'one_time',
                        'delivery_method'       => $_POST['delivery_method'],
                        'payment_method'        => $_POST['payment'] ?? (!empty($_POST['card_payment']) ? 'card' : 'cash')
                    ];

                    try {
                        createOrder($orderObj, $orderData, $meals);
                        $createdOrderNumbers[] = $orderData['order_number'];
                    } catch (Exception $e) {
                        $error['order_error'] = 'Error placing order: ' . $e->getMessage();
                    }
                }

                if (empty($error['order_error']) && count($createdOrderNumbers) === count($mealGroups) && count($mealGroups) > 0) {
                    $customerCartObj->clearCart($_SESSION['user_id']); // FIX 2: now in scope
                    header('Location: complete.php?orderNumbers=' . rawurlencode(implode(',', $createdOrderNumbers)));
                    exit;
                } else {
                    $error['order_error'] = 'Error placing order: ' . ($error['order_error'] ?? 'Unknown error.');
                }
            }
        }

        elseif (!empty($_POST['mealId']) && $_POST['mealCount'] > 0) {

            $mealInfo = $mealObj->getMealById($_POST['mealId']);

            if ($mealInfo['success']) {
                $meal = $mealInfo['data'][0];
                $meal['quantity'] = (int) $_POST['mealCount'];
                $meal['deliver_date'] = isset($_POST['deliverDate']) && trim((string) $_POST['deliverDate']) !== '' ? trim($_POST['deliverDate']) : null;
                $meal['deliver_time'] = isset($_POST['deliverTime']) && trim((string) $_POST['deliverTime']) !== '' ? trim($_POST['deliverTime']) : null;
                $orderType = !empty($_POST['deliverDate']) && !empty($_POST['deliverTime']) ? 'scheduled' : 'one_time';
                $orderData = [
                    'customer_id'           => $_SESSION['user_id'],
                    'cook_id'               => $meal['cook_id'],
                    'order_number'          => "ORD-" . strtoupper(substr(uniqid(""), -4)),
                    'subtotal'              => $meal['price'] * $meal['quantity'],
                    'delivery_fee'          => $appliedDelivFee,                                        // FIX 4
                    'total_amount'          => ($meal['price'] * $meal['quantity']) + $appliedDelivFee, // FIX 4
                    'delivery_instructions' => $_POST['delivery_request'] ?? '',
                    'delivery_address_id'   => $customerAddressId,
                    'deliver_date'           => $meal['deliver_date'] ?? null,
                    'deliver_time'           => $meal['deliver_time'] ?? null,
                    'order_type'            => $orderType,
                    'delivery_method'       => $_POST['delivery_method'],
                    'payment_method'        => $_POST['payment'] ?? (!empty($_POST['card_payment']) ? 'card' : 'cash')
                ];

                // Enforce daily limit for single-meal one_time orders (skip scheduled)
                if ($orderType !== 'scheduled') {
                    $check = checkMealDailyLimit($db, $meal['id'], $meal['quantity']);
                    if (!($check['ok'] ?? false)) {
                        $mealName = $check['name'] ?: ($meal['name'] ?? 'Meal');
                        $error['order_error'] = $mealName . ': only ' . intval($check['available']) . ' left today';
                    }
                }

                if (empty($error['order_error'])) {
                    try {
                        createOrder($orderObj, $orderData, [$meal]);
                        header('Location: complete.php?orderNumbers=' . rawurlencode($orderData['order_number']));
                        exit;
                    } catch (Exception $e) {
                        $error['order_error'] = 'Error placing order: ' . $e->getMessage();
                    }
                }
            }
        }
    }
}

/**
 * Returns total quantity ordered for a meal today (by created_at date)
 */
function getTodaysOrderedQuantity($db, $mealId) {
    $r = $db->runQuery("SELECT COALESCE(SUM(quantity),0) AS q FROM order_items WHERE meal_id = ? AND DATE(created_at) = CURDATE()", [$mealId]);
    if (!($r['success'] ?? false) || empty($r['data'])) return 0;
    return (int) ($r['data'][0]['q'] ?? 0);
}

/**
 * Check whether requested quantity can be fulfilled considering meal.daily_limit and today's orders.
 * Returns array [ok=>bool, available=>int, daily_limit=>int]
 */
function checkMealDailyLimit($db, $mealId, $requestedQty) {
    $r = $db->runQuery("SELECT daily_limit, name FROM meals WHERE id = ?", [$mealId]);
    if (!($r['success'] ?? false) || empty($r['data'])) {
        return ['ok' => true, 'available' => PHP_INT_MAX, 'daily_limit' => null, 'name' => ''];
    }
    $dailyLimit = isset($r['data'][0]['daily_limit']) ? (int)$r['data'][0]['daily_limit'] : 0;
    $name = $r['data'][0]['name'] ?? '';
    if ($dailyLimit <= 0) {
        return ['ok' => true, 'available' => PHP_INT_MAX, 'daily_limit' => $dailyLimit, 'name' => $name];
    }
    $todays = getTodaysOrderedQuantity($db, $mealId);
    $available = max(0, $dailyLimit - $todays);
    return ['ok' => ($requestedQty <= $available), 'available' => $available, 'daily_limit' => $dailyLimit, 'name' => $name];
}

?>
    <div class="checkout-container">
        <div class="checkout-header">
            <h1>Order Checkout</h1>
            <?php
                // FIX 5: Changed $_error to $error
                if (!isset($error["order_error"])) {
                    echo "<p>Complete your order and enjoy delicious homemade meals</p>";
                } else {
                    echo "<p style='color:red;'>" . $error["order_error"] . "</p>";
                }
            ?>
        </div>

        <form action="" method="post">
            <input type="hidden" name="mealId" value="<?php echo isset($_GET['mealId']) ? $_GET['mealId'] : '-1'; ?>">
            <input type="hidden" name="mealCount"
                value="<?php echo isset($_GET['quantity']) ? $_GET['quantity'] : '-1'; ?>">
            <input type="hidden" name="cartId" value="<?php echo isset($_GET['cartId']) ? $_GET['cartId'] : '-1'; ?>">
            <input type="hidden" name="deliverDate" value="<?php echo isset($_GET['deliverDate']) ? htmlspecialchars($_GET['deliverDate'], ENT_QUOTES, 'UTF-8') : ''; ?>">
            <input type="hidden" name="deliverTime" value="<?php echo isset($_GET['deliverTime']) ? htmlspecialchars($_GET['deliverTime'], ENT_QUOTES, 'UTF-8') : ''; ?>">
            <div class="checkout-content">
                <!-- Left Column: Delivery & Payment -->
                <div class="checkout-left">
                    <!-- Delivery Address Section -->
                    <div class="checkout-section">
                        <div class="section-header">
                            <h2>Delivery Address</h2>
                            <p style="color:red;">
                                <?php echo (isset($error["address_error"])) ? $error["address_error"] : ""; ?></p>
                        </div>

                        <!-- Added saved addresses section -->
                        <div class="saved-addresses-section">
                            <h3>Saved Addresses</h3>
                            <div class="saved-addresses-list">
                                <?php
                                $customerAddressObj = new CustomerAddress();
                                $addresses = $customerAddressObj->getAddresses($_SESSION['user_id']);
                                if (isset($addresses["success"])) {
                                    foreach ($addresses["data"] as $index => $address) {
                                        // FIX 9: Wrap ($index + 1) in parentheses to avoid string-concat + int precedence bug
                                        $addressData = array(
                                            "address" => $address['address_line1'] . ' ' . $address['address_line2'],
                                            "city"    => $address['city'],
                                            "postal"  => $address['postal_code'],
                                            "country" => $address['country'],
                                            "label"   => "Address " . ($index + 1),
                                        );
                                        $dataAttr = htmlspecialchars(json_encode($addressData), ENT_QUOTES, 'UTF-8');
                                        echo '
                                        <label class="saved-address-card">
                                            <input type="radio" name="saved-address" value="' . $address['id'] . '"
                                                data-address=\'' . $dataAttr . '\' ' . (($index === 0) ? 'checked' : '') . '>
                                            <div class="address-card-content">
                                                <span class="address-label">' . $addressData['label'] . '</span>
                                                <span class="address-text">' . $addressData['address'] . ', ' . $addressData['city'] . ' ' . $addressData['postal'] . ', ' . $addressData['country'] . '</span>
                                            </div>
                                        </label>
                                        ';
                                    }
                                }
                                ?>
                            </div>
                            <button type="button" class="use-different-address-btn">Use different Address</button>
                        </div>

                        <div class="address-form" style="display: none;">
                            <button type="button" class="back-to-saved-btn">← Back to Saved Addresses</button>
                            <input type="hidden" name="use_different_address" value="0">

                            <div class="form-group">
                                <label for="full-name">Name</label>
                                <input type="text" id="full-name" name="full_name" placeholder="Enter your full name">
                            </div>
                            <div class="form-group">
                                <label for="address-line1">Street Address Line 1</label>
                                <input type="text" id="address-line1" name="street_address_line1"
                                    placeholder="Enter your street address line 1">
                            </div>
                            <div class="form-group">
                                <label for="address-line2">Street Address Line 2</label>
                                <input type="text" id="address-line2" name="street_address_line2"
                                    placeholder="Enter your street address line 2">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" id="city" name="city" placeholder="Enter city">
                                </div>
                                <div class="form-group">
                                    <label for="postal">Postal Code</label>
                                    <input type="text" id="postal" name="postal_code" placeholder="Enter postal code">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="state">Province</label>
                                <input type="text" id="state" name="state" placeholder="Enter your province">
                            </div>
                            <div class="form-group">
                                <label for="instructions">Delivery Instructions (Optional)</label>
                                <textarea id="instructions" name="delivery_instructions"
                                    placeholder="e.g. leave at door" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="checkout-section">
                            <div class="section-header">
                                <h2>Delivery Option</h2>
                            </div>
                            <div class="delivery-options">
                                <label class="delivery-option">
                                    <input type="radio" name="delivery_method" value="pickup" checked>
                                    <div class="option-content">
                                        <span class="option-title">Self Pickup</span>
                                    </div>
                                    <span class="option-price">Free</span>
                                </label>
                                <label class="delivery-option">
                                    <input type="radio" name="delivery_method" value="delivery">
                                    <div class="option-content">
                                        <span class="option-title">Delivery</span>
                                        <span class="option-time">Fee per chef</span>
                                    </div>
                                    <span class="option-price" id="option-delivery-fee">
                                        <?php
                                        $settings = $db->runQuery("SELECT setting_value FROM system_settings WHERE setting_key='default_delivery_fee'", []);
                                        echo $settings["data"][0]["setting_value"] . " LKR";
                                        ?>
                                    </span>
                                </label>
                            </div>
                            <div class="customization-request">
                                <textarea id="custom_request" name="delivery_request" rows="4"
                                    placeholder="Enter your delivery request here..."></textarea>
                            </div>
                        </div>

                        <!-- Payment Method Section -->
                        <div class="checkout-section">
                            <div class="section-header">
                                <h2>Payment Method</h2>
                                <p style="color:red;">
                                    <?php if(!empty($error["card_error"])) {
                                        echo $error["card_error"];
                                    } ?></p>
                            </div>
                            <div class="payment-methods">
                                <label class="payment-option">
                                    <input type="radio" name="payment" value="card">
                                    <span>Credit/Debit Card</span>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment" value="cash" checked>
                                    <span>Cash on Delivery</span>
                                </label>
                            </div>
                            <?php if(!empty($error["card_error"])) {
                                        echo "<script>document.querySelector('.payment-methods').scrollIntoView({ behavior: 'smooth', block: 'end' });</script>";
                            }
                            ?>
                            <!-- Card Details (shown when card is selected) -->
                            <div id="card-details" class="card-details">
                                <input type="hidden" name="card_payment" value="0">
                                <div class="form-group">
                                    <label for="card-name">Cardholder Name</label>
                                    <input type="text" id="card-name" name="card_name"
                                        placeholder="Enter cardholder name">
                                </div>
                                <div class="form-group">
                                    <label for="card-number">Card Number</label>
                                    <input type="text" id="card-number" name="card_number"
                                        placeholder="1234 5678 9012 3456" minlength="16" maxlength="19">
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="expiry">Expiry Date</label>
                                        <input type="text" id="expiry" name="expiry_date" placeholder="MM/YY"
                                            maxlength="5">
                                    </div>
                                    <div class="form-group">
                                        <label for="cvv">CVV</label>
                                        <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="checkout-right">
                    <div class="order-summary">
                        <div class="summary-header">
                            <h2>Order Summary</h2>
                        </div>

                        <?php
                        require_once '../../includes/Meal.php';
                        $mealObj = new Meal();
                        $price = 0.0;
                        $customerCartObj = new CustomerCart();
                        if (!isset($_GET['mealId']) && !isset($_GET['cartId'])) {
                            header("Location: ../explore/index.php");
                            exit();
                        }
                        $quantity = (isset($_GET['quantity'])) ? intval($_GET['quantity']) : 1;
                        if (!empty($_GET['cartId'])) {
                            $cart = $customerCartObj->getCart($_GET['cartId']);
                            if (!$cart['success'] || count($cart['data']) == 0) {
                                echo "<p>Your cart is empty.</p>";
                                exit();
                            }
                            $meals = array_map(function ($meal) {
                                $mealObj = new Meal();
                                $tempMeal = $mealObj->getMealById($meal['meal_id']);
                                if ($tempMeal['success']) {
                                    $row = $tempMeal['data'][0];
                                    $row['quantity'] = $meal['count'];
                                    return $row;
                                }
                            }, $cart['data']);
                            foreach ($meals as $meal) {
                                $price += $meal['price'] * $meal['quantity'];
                            }
                        } else if (!empty($_GET['mealId'])) {
                            $meals = $mealObj->getMealById($_GET['mealId']);
                            if (!$meals['success']) {
                                echo "<p>Error getting meal info.</p>";
                                exit();
                            }
                            $meals = $meals['data'];
                            $price = $meals[0]['price'] * $quantity;
                            $meals[0]['quantity'] = $quantity;
                            $meals[0]['deliver_date'] = isset($_GET['deliverDate']) && trim((string) $_GET['deliverDate']) !== '' ? trim($_GET['deliverDate']) : null;
                            $meals[0]['deliver_time'] = isset($_GET['deliverTime']) && trim((string) $_GET['deliverTime']) !== '' ? trim($_GET['deliverTime']) : null;
                        }

                        foreach ($meals as $meal) {
                            $dd = htmlspecialchars((string) ($meal['deliver_date'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $dt = htmlspecialchars((string) ($meal['deliver_time'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $scheduleNote = '';
                            if (!empty($meal['deliver_date']) || !empty($meal['deliver_time'])) {
                                $parts = array_filter([$meal['deliver_date'] ?? '', $meal['deliver_time'] ?? '']);
                                $scheduleNote = '<p class="item-schedule" style="font-size:12px;color:#666;margin:4px 0 0;">Preferred: ' . htmlspecialchars(implode(' · ', $parts), ENT_QUOTES, 'UTF-8') . '</p>';
                            }
                            echo '
                           <div class="summary-items">
                               <div class="summary-item">
                                   <div class="item-info">
                                       <span class="item-name">' . $meal['name'] . '</span>
                                       <span class="item-qty">x ' . $meal['quantity'] . '</span>
                                       <div class="item-edit" onclick="showRequestEditBox(' . $meal['id'] . ')">
                                            <img src="../../assets/img/icons/edit_pencil.png" class="item-edit-icon" title="Edit customization request"> <br/>
                                        </div>
                                    </div>
                                    <span class="item-price">Rs. ' . $meal['price'] * $meal['quantity'] . '</span>
                                </div>
                                ' . $scheduleNote . '
                                <textarea rows="6" class="item-customization" placeholder="Add customization request" name="custom-request-' . $meal['id'] . '" data-meal-id=' . $meal['id'] . ' value=""></textarea>
                           </div>
                               ';
                        }
                        ?>
                        <!-- Price Breakdown -->
                        <div class="summary-breakdown">
                            <div class="breakdown-row">
                                <span>Subtotal</span>
                                <input type="hidden" name="subtotal" value="<?php echo $price; ?>">
                                <span id="subtotal">Rs. <?php echo $price; ?></span>
                            </div>
                            <div class="breakdown-row">
                                <input type="hidden" name="delivery_fee" value="0.00">
                                <input type="hidden" name="meal_group_count" value="<?= $mealGroupCount ?? 1 ?>">
                                <span>Delivery Fee</span>
                                <span id="delivery-fee">Free</span>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="summary-total">
                            <span>Total</span>
                            <input type="hidden" name="total_amount" value="0.00">
                            <span id="total-amount">Rs. <?php echo $price; ?></span>
                        </div>

                        <input type="submit" class="place-order-btn" name="place_order" value="Place Order">

                    </div>
                </div>
        </form>
    </div>
    </div>

    <script src="../../assets/js/validation.js"></script>
    <script src="../../assets/js/customer/checkout.js"></script>
</body>

</html>
<?php ob_end_flush(); ?>