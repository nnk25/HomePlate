<?php
require_once '../../includes/Auth.php';
require_once '../../includes/Meal.php';
require_once '../../includes/Users/Customer.php';

// Initialize classes
$auth = new Auth();
$customer = new Customer(); // Instantiate the Customer class
$meal = new Meal();

// Check if the user is logged in
if (!$auth::isLoggedIn('customer')) {
    die("You must be logged in to access this page.");
}

// Fetch customer ID from session
$customerId = $_SESSION['user_id']; 

// Fetch saved addresses for the logged-in customer
$customerAddress = new CustomerAddress(new Database());
$savedAddresses = $customerAddress->getAddresses($customerId);

// Fetch order summary from GET parameters
$orderSummary = [];
if (isset($_GET['mealId']) && isset($_GET['quantity'])) {
    $mealIds = explode(',', $_GET['mealId']);
    $quantities = explode(',', $_GET['quantity']);

    if (count($mealIds) === count($quantities)) {
        foreach ($mealIds as $index => $mealId) {
            $mealDetails = $meal->getMealById($mealId);
            if ($mealDetails["success"]) {
                print_r($mealDetails);
                $mealDetails = $mealDetails["data"];
                $orderSummary[] = [
                    'name' => $mealDetails[0]['name'],
                    'price' => $mealDetails[0]['price'],
                    'quantity' => $quantities[$index],
                    'total' => $mealDetails[0]['price'] * $quantities[$index],
                ];
            }
        }
    } else {
        die("Invalid order data.");
    }
} else {
    die("No order data provided.");
}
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
    <?php include '../../includes/components/searchnav.php'; ?>
    <div class="checkout-container">
        <div class="checkout-header">
            <h1>Order Checkout</h1>
            <p>Complete your order and enjoy delicious homemade meals</p>
        </div>

        <div class="checkout-content">
            <!-- Left Column: Delivery & Payment -->
            <div class="checkout-left">
                <!-- Delivery Address Section -->
                <div class="checkout-section">
                    <div class="section-header">
                        <h2>Delivery Address</h2>
                    </div>

                    <!-- Saved Addresses Section -->
                    <div class="saved-addresses-section">
                        <h3>Saved Addresses</h3>
                        <div class="saved-addresses-list">
                            <?php if (!empty($savedAddresses)): ?>
                                <?php foreach ($savedAddresses as $address): ?>
                                    <label class="saved-address-card">
                                        <input type="radio" name="saved-address" value="<?= htmlspecialchars($address['id']) ?>"
                                            data-address='<?= json_encode($address) ?>'>
                                        <div class="address-card-content">
                                            <span class="address-label"><?= htmlspecialchars($address['address_line1']) ?></span>
                                            <span class="address-text"><?= htmlspecialchars($address['city']) ?>, <?= htmlspecialchars($address['postal_code']) ?></span>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No saved addresses found. Please add a new address.</p>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="use-different-address-btn">Use Different Address</button>
                    </div>

                    <!-- Address Form (hidden by default) -->
                    <form class="address-form" style="display: none;">
                        <button type="button" class="back-to-saved-btn">← Back to Saved Addresses</button>
                        <div class="form-group">
                            <label for="full-name">Full Name</label>
                            <input type="text" id="full-name" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" placeholder="Enter your phone number" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Street Address</label>
                            <input type="text" id="address" placeholder="Enter your street address" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" placeholder="Enter city" required>
                            </div>
                            <div class="form-group">
                                <label for="postal">Postal Code</label>
                                <input type="text" id="postal" placeholder="Enter postal code" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="instructions">Delivery Instructions (Optional)</label>
                            <textarea id="instructions" placeholder="e.g., Ring doorbell twice, leave at door"
                                rows="3"></textarea>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="checkout-right">
                <div class="order-summary">
                    <div class="summary-header">
                        <h2>Order Summary</h2>
                    </div>

                    <!-- Cart Items -->
                    <div class="summary-items">
                        <?php foreach ($orderSummary as $item): ?>
                            <div class="summary-item">
                                <div class="item-info">
                                    <span class="item-name"><?= htmlspecialchars($item['name']) ?></span>
                                    <span class="item-qty">x <?= htmlspecialchars($item['quantity']) ?></span>
                                </div>
                                <span class="item-price">$<?= number_format($item['total'], 2) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="summary-breakdown">
                        <div class="breakdown-row">
                            <span>Subtotal</span>
                            <span>$<?= number_format(array_sum(array_column($orderSummary, 'total')), 2) ?></span>
                        </div>
                        <div class="breakdown-row">
                            <span>Delivery Fee</span>
                            <span id="delivery-fee">Free</span>
                        </div>
                        <div class="breakdown-row">
                            <span>Tax (10%)</span>
                            <span>$<?= number_format(array_sum(array_column($orderSummary, 'total')) * 0.1, 2) ?></span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="total-amount">$<?= number_format(array_sum(array_column($orderSummary, 'total')) * 1.1, 2) ?></span>
                    </div>

                    <!-- Place Order Button -->
                    <a href="status/complete.php">
                        <button class="place-order-btn">Place Order</button>
                    </a>
                    
                    <!-- Continue Shopping -->
                    <a href="../explore/index.php">
                        <button class="continue-shopping-btn">Continue Shopping</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>