<?php ob_start(); ?>
<?php if(!isset($_SESSION)) { session_start(); } ?>
<?php
// Include all required files at the top
require_once '../../includes/Users/Customer.php';
require_once '../../includes/Meal.php';
require_once '../../includes/Order.php';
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
    require_once '../../includes/Order.php';
    require_once '../../includes/Meal.php';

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

    if (empty($error)) {

        function createOrder(Order $orderObj, array $orderData, array $meals) {
            try {
                $orderId = $orderObj->createOrder($orderData);
                $orderObj->logOrderStatus($orderId, 'pending');
                // print_r($meals);
                foreach ($meals as $meal) {
                    $orderObj->createOrderItem([
                        'order_id'   => $orderId,
                        'meal_id'    => $meal['id'],
                        'customization_requests' => $_POST['custom-request-'.$meal['id']] ?? '',
                        'quantity'   => $meal['quantity'],
                        'unit_price' => $meal['price'],
                        'subtotal' => $meal['price'] * $meal['quantity']
                    ]);
                }

                return true;
        } catch (Exception $e) {
            throw new Exception("Error placing order: ".$e->getMessage());
            return false;
        }
        }

        $orderObj = new Order();
        $mealObj  = new Meal();

        if (isset($_POST['cartId']) && $_POST['cartId'] > -1) {

            $customerCartObj = new CustomerCart();
            $cart = $customerCartObj->getCart($_POST['cartId']);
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
            foreach ($mealGroups as $chefId => $meals) {

                $subtotal = array_reduce($meals, function ($sum, $m) {
                    return $sum + ($m['price'] * $m['quantity']);
                }, 0);

                $orderData = [
                    'customer_id'          => $_SESSION['user_id'],
                    'cook_id'              => $chefId,
                    'order_number'         => "ORD-".strtoupper(substr(uniqid(""),-4)),
                    'subtotal'             => $subtotal,
                    'total_amount'         => $subtotal,
                    'delivery_instructions' => $_POST['delivery_request'] ?? '',
                    'delivery_address_id'  => $customerAddressId,
                    'order_type'           => 'one_time',
                    'delivery_method'      => $_POST['delivery'] ?? 'pickup',
                    'payment_method'       => !empty($_POST['card_payment']) ? 'card' : 'cash'
                ];

                try {
                    createOrder($orderObj, $orderData, $meals);
                    
                } catch (Exception $e) {
                    $error['order_error'] = 'Error placing order: ' . $e->getMessage();
                }
            }
            $customerCartObj->clearCart($orderData["customer_id"]);
            header("Location: complete.php?orderNumber=".$orderData["order_number"]);
            exit;
        }


        elseif (!empty($_POST['mealId']) && $_POST['mealCount'] > 0) {

            $mealInfo = $mealObj->getMealById($_POST['mealId']);

            if ($mealInfo['success']) {
                $meal = $mealInfo['data'][0];
                $meal['quantity'] = (int) $_POST['mealCount'];

                $orderData = [
                    'customer_id'          => $_SESSION['user_id'],
                    'cook_id'              => $meal['cook_id'],
                    'order_number'         => "ORD-".strtoupper(substr(uniqid(""),-4)),
                    'subtotal'             => $meal['price'] * $meal['quantity'],
                    'total_amount'         => $meal['price'] * $meal['quantity'],
                    'delivery_instructions' => $_POST['delivery_request'] ?? '',
                    'delivery_address_id'  => $customerAddressId,
                    'order_type'           => 'one_time',
                    'delivery_method'      => $_POST['delivery'] ?? 'pickup',
                    'payment_method'       => !empty($_POST['card_payment']) ? 'card' : 'cash'
                ];

                try {
                    createOrder($orderObj, $orderData, [$meal]);
                } catch (Exception $e) {
                    $error['order_error'] = 'Error placing order: ' . $e->getMessage();
                    echo "Error". $e->getMessage();
                }            
            }
        }
        header("Location: complete.php?orderNumber=".$orderData["order_number"]);
        exit;
    }
}

?>
    <div class="checkout-container">
        <div class="checkout-header">
            <h1>Order Checkout</h1>
            <?php
                if(!isset($_error["order_error"])) {
                    echo "<p>Complete your order and enjoy delicious homemade meals</p>";
                } else {
                    echo "<p style='color:red;'>".$error["order_error"]."</p>";
                }
            ?>
        </div>
        
        <form action="" method="post">
            <input type="hidden" name="mealId" value="<?php echo isset($_GET['mealId']) ? $_GET['mealId'] : '-1'; ?>">
            <input type="hidden" name="mealCount" value="<?php echo isset($_GET['quantity']) ? $_GET['quantity'] : '-1'; ?>">
            <input type="hidden" name="cartId" value="<?php echo isset($_GET['cartId']) ? $_GET['cartId'] : '-1'; ?>">
        <div class="checkout-content">
            <!-- Left Column: Delivery & Payment -->
            <div class="checkout-left">
                <!-- Delivery Address Section -->
                <div class="checkout-section">
                    <div class="section-header">
                        <h2>Delivery Address</h2>
                        <p style="color:red;"><?php echo (isset($error["address_error"])) ? $error["address_error"]: ""; ?></p>
                    </div>

                    <!-- Added saved addresses section -->
                    <div class="saved-addresses-section">
                        <h3>Saved Addresses</h3>
                        <div class="saved-addresses-list">
                            <?php
                                $customerAddressObj = new CustomerAddress();
                                $addresses = $customerAddressObj->getAddresses($_SESSION['user_id']);
                                if(isset($addresses["success"])) {
                                    foreach($addresses["data"] as $index=>$address) {
                                        $addressData = array(
                                            "address" => $address['address_line1'].' '.$address['address_line2'],
                                            "city" => $address['city'],
                                            "postal" => $address['postal_code'],
                                            "country" => $address['country'],
                                            "label" => "Address ".$index+1,
                                        );
                                        $dataAttr = htmlspecialchars(json_encode($addressData), ENT_QUOTES, 'UTF-8');
                                        echo '
                                        <label class="saved-address-card">
                                            <input type="radio" name="saved-address" value="'.$address['id'].'"
                                                data-address=\''.$dataAttr.'\' '.(($index === 0 ) ? 'checked': '').'>
                                            <div class="address-card-content">
                                                <span class="address-label">'.$addressData['label'].'</span>
                                                <span class="address-text">'.$addressData['address'].', '.$addressData['city'].' '.$addressData['postal'].', '.$addressData['country'].'</span>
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
                            <label for="address-line2">Street Address Line 1</label>
                            <input type="text" id="address-line2" name="street_address_line1" placeholder="Enter your street address line 1" >
                        </div>
                        <div class="form-group">
                            <label for="address-line2">Street Address Line 2</label>
                            <input type="text" id="address-line2" name="street_address_line2" placeholder="Enter your street address line 2" >
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" placeholder="Enter city" >
                            </div>
                            <div class="form-group">
                                <label for="postal">Postal Code</label>
                                <input type="text" id="postal" name="postal_code" placeholder="Enter postal code" >
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="state">Province</label>
                            <input type="text" id="state" name="state" placeholder="Enter your province" >
                        </div>
                        <div class="form-group">
                            <label for="instructions">Delivery Instructions (Optional)</label>
                            <textarea id="instructions" name="delivery_instructions" placeholder="e.g. leave at door"
                                rows="3"></textarea>
                        </div>
                    </div> 

                <div class="checkout-section">
                    <div class="section-header">
                        <h2>Delivery Option</h2>
                    </div>
                    <div class="delivery-options">
                        <label class="delivery-option">
                            <input type="radio" name="delivery" value="pickup" checked>
                            <div class="option-content">
                                <span class="option-title">Pickup</span>
                                <span class="option-time">30-45 minutes</span>
                            </div>
                            <span class="option-price">Free</span>
                        </label>
                        <!-- <label class="delivery-option">
                            <input type="radio" name="delivery" value="delivery">
                            <div class="option-content">
                                <span class="option-title">Delivery</span>
                                <span class="option-time">15-20 minutes</span>
                            </div>
                            <span class="option-price">+$2.99</span>
                        </label> -->
                    </div>
                    <div class="customization-request">
                        <textarea id="custom_request" name="delivery_request" rows="4" placeholder="Enter your delivery request here..."></textarea>
                    </div>
                </div>

                <!-- Payment Method Section -->
                <div class="checkout-section">
                    <div class="section-header">
                        <h2>Payment Method</h2>
                        <p style="color:red;"><?php echo (isset($error["card_error"])) ? $error["card_error"]: ""; ?></p>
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

                    <!-- Card Details (shown when card is selected) -->
                    <div id="card-details" class="card-details active">
                        <input type="hidden" name="card_payment" value="0">
                        <div class="form-group">
                            <label for="card-name">Cardholder Name</label>
                            <input type="text" id="card-name" name="card_name" placeholder="Enter cardholder name">
                        </div>
                        <div class="form-group">
                            <label for="card-number">Card Number</label>
                            <input type="text" id="card-number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry">Expiry Date</label>
                                <input type="text" id="expiry" name="expiry_date" placeholder="MM/YY" maxlength="5">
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
                        if(!isset($_GET['mealId']) && !isset($_GET['cartId'])) {
                            header("Location: ../explore/index.php");
                            exit();
                        }
                        $quantity = (isset($_GET['quantity'])) ? intval($_GET['quantity']) : 1;
                        if(!empty($_GET['cartId'])) {
                            $cart = $customerCartObj->getCart($_GET['cartId']);
                            if(!$cart['success'] || count($cart['data']) == 0) {
                                echo "<p>Your cart is empty.</p>";
                                exit();
                            }
                            $meals = array_map(function($meal) {
                                $mealObj = new Meal();
                                $tempMeal = $mealObj->getMealById($meal['meal_id'] );
                                if($tempMeal['success']) {
                                    $tempMeal['data'][0]['quantity'] = $meal['count'];
                                    return $tempMeal['data'][0];
                                }
                            }, $cart['data']);
                            foreach($meals as $meal) {
                                $price += $meal['price'] * $meal['quantity'];
                            } 
                        }
                        else if(!empty($_GET['mealId'])) {
                            $meals = $mealObj->getMealById($_GET['mealId']);
                            if(!$meals['success']) {
                                echo "<p>Error getting meal info.</p>";
                                exit();
                            }
                            $meals = $meals['data'];
                            $price = $meals[0]['price'] * $quantity;
                            $meals[0]['quantity'] = $quantity;
                        }
                        
                        foreach($meals as $meal) {
                            echo '
                           <div class="summary-items">
                               <div class="summary-item">
                                   <div class="item-info">
                                       <span class="item-name">'.$meal['name'].'</span>
                                       <span class="item-qty">x '.$meal['quantity'].'</span>
                                       <div class="item-edit" onclick="showRequestEditBox('.$meal['id'].')">
                                            <img src="../../assets/images/icons/pencil.png" class="item-edit-icon" title="Edit customization request"> <br/>
                                        </div>
                                    </div>
                                    <span class="item-price">Rs. '.$meal['price'] * $meal['quantity'].'</span>
                                </div>
                                <textarea rows="6" class="item-customization" placeholder="Add customization request" name="custom-request-'.$meal['id'].'" data-meal-id='.$meal['id'].' value=""></textarea>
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
                            <span>Delivery Fee</span>
                            <span id="delivery-fee">Free</span>
                        </div>
                        
                        <!-- <div class="breakdown-row discount">
                            <span>Discount</span>
                            <span>0.00</span>
                        </div> -->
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

    <script>
        
        function showRequestEditBox(mealId) {
            const editBox = document.querySelector(`.item-customization[data-meal-id='${mealId}']`);
            if (editBox.style.display !== "block") {
                editBox.style.display = 'block';       
            } else {
                editBox.style.display = 'none';
            }
        }

        const paymentRadios = document.querySelectorAll('input[name="payment"]')
        const cardDetails = document.getElementById("card-details")

        paymentRadios.forEach((radio) => {
            radio.addEventListener("change", function () {
                if (this.value === "card") {
                    cardDetails.classList.add("active")
                    document.querySelector('input[name="card_payment"]').value = "1"
                } else {
                    cardDetails.classList.remove("active")
                    document.querySelector('input[name="card_payment"]').value = "0"

                }
            })
        })

        // Delivery fee update
        const deliveryRadios = document.querySelectorAll('input[name="delivery"]')
        const deliveryFeeElement = document.getElementById("delivery-fee")
        const totalAmountElement = document.getElementById("total-amount")

        deliveryRadios.forEach((radio) => {
            radio.addEventListener("change", function () {
                const subtotal = parseFloat(document.getElementById("subtotal").textContent.replace("Rs. ", ""))
                console.log(subtotal)
                let deliveryFee = 0

                if (this.value === "delivery") {
                    deliveryFee = 199
                    deliveryFeeElement.textContent = "+Rs. 199"
                } else {
                    deliveryFeeElement.textContent = "Free"
                }

                const total = subtotal + deliveryFee
                totalAmountElement.textContent = "Rs. " + total.toFixed(2)
            })
        })

        // Card number formatting
        const cardNumberInput = document.getElementById("card-number")
        if (cardNumberInput) {
            cardNumberInput.addEventListener("input", (e) => {
                const value = e.target.value.replace(/\s/g, "")
                const formattedValue = value.replace(/(\d{4})/g, "$1 ").trim()
                e.target.value = formattedValue
            })
        }

        // Expiry date formatting
        const expiryInput = document.getElementById("expiry")
        if (expiryInput) {
            expiryInput.addEventListener("input", (e) => {
                let value = e.target.value.replace(/\D/g, "")
                if (value.length >= 2) {
                    value = value.slice(0, 2) + "/" + value.slice(2, 4)
                }
                e.target.value = value
            })
        }

        // CVV only numbers
        const cvvInput = document.getElementById("cvv")
        if (cvvInput) {
            cvvInput.addEventListener("input", (e) => {
                e.target.value = e.target.value.replace(/\D/g, "")
            })
        }

        // Saved address selection functionality
        const savedAddressRadios = document.querySelectorAll('input[name="saved-address"]')
        const addressForm = document.querySelector(".address-form")
        const savedAddressesSection = document.querySelector(".saved-addresses-section")
        const useDifferentAddressBtn = document.querySelector(".use-different-address-btn")
        const backToSavedBtn = document.querySelector(".back-to-saved-btn")

        // Handle saved address selection
        savedAddressRadios.forEach((radio) => {
            radio.addEventListener("change", function () {
                const addressData = JSON.parse(this.dataset.address)
                document.getElementById("full-name").value = addressData.name
                document.getElementById("phone").value = addressData.phone
                document.getElementById("address").value = addressData.address
                document.getElementById("city").value = addressData.city
                document.getElementById("postal").value = addressData.postal
            })
        })

        // Show address form when "Use Different Address" is clicked
        useDifferentAddressBtn.addEventListener("click", () => {
            savedAddressesSection.style.display = "none"
            addressForm.style.display = "block"
            //change hidden input value
            document.querySelector('input[name="use_different_address"]').value = "1"
            // Clear form fields
            document.getElementById("full-name").value = ""
            document.getElementById("phone").value = ""
            document.getElementById("address").value = ""
            document.getElementById("city").value = ""
            document.getElementById("postal").value = ""
            document.getElementById("instructions").value = ""
            // Uncheck saved address radios
            savedAddressRadios.forEach((radio) => (radio.checked = false))
        })

        // Go back to saved addresses
        backToSavedBtn.addEventListener("click", (e) => {
            e.preventDefault()
            savedAddressesSection.style.display = "block"
            addressForm.style.display = "none"
            document.querySelector('input[name="use_different_address"]').value = "0"
        })

        // Place order button
        /*const placeOrderBtn = document.querySelector(".place-order-btn")
        placeOrderBtn.addEventListener("click", () => {
            const fullName = document.getElementById("full-name").value
            const phone = document.getElementById("phone").value
            const address = document.getElementById("address").value
            const city = document.getElementById("city").value
            const postal = document.getElementById("postal").value

            if (!fullName || !phone || !address || !city || !postal) {
                alert("Please fill in all required delivery information")
                return
            }

            const paymentMethod = document.querySelector('input[name="payment"]:checked').value

            if (paymentMethod === "card") {
                const cardName = document.getElementById("card-name").value
                const cardNumber = document.getElementById("card-number").value
                const expiry = document.getElementById("expiry").value
                const cvv = document.getElementById("cvv").value

                if (!cardName || !cardNumber || !expiry || !cvv) {
                    alert("Please fill in all card details")
                    return
                }
            }

            alert("Order placed successfully! Your order will be delivered soon.")
            // Here you would typically send the order data to your backend
        })*/

        // // Continue shopping button
        // const continueShoppingBtn = document.querySelector(".continue-shopping-btn")
        // continueShoppingBtn.addEventListener("click", () => {
        //     window.history.back()
        // })

        // Promo code apply
        // const promoBtn = document.querySelector(".promo-btn")
        // promoBtn.addEventListener("click", () => {
        //     const promoCode = document.getElementById("promo-code").value
        //     if (promoCode.trim()) {
        //         alert('Promo code "' + promoCode + '" applied successfully!')
        //         document.getElementById("promo-code").value = ""
        //     } else {
        //         alert("Please enter a promo code")
        //     }
        // })

    </script>
</body>

</html>
<?php ob_end_flush(); ?>