<?php ob_start(); ?>
<?php if(!isset($_SESSION)) { session_start(); } ?>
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
    <div class="checkout-container">
        <div class="checkout-header">
            <h1>Order Checkout</h1>
            <p>Complete your order and enjoy delicious homemade meals</p>
        </div>
        
        <form action="status/complete.php" method="post">
        <div class="checkout-content">
            <!-- Left Column: Delivery & Payment -->
            <div class="checkout-left">
                <!-- Delivery Address Section -->
                <div class="checkout-section">
                    <div class="section-header">
                        <h2>Delivery Address</h2>
                    </div>

                    <!-- Added saved addresses section -->
                    <div class="saved-addresses-section">
                        <h3>Saved Addresses</h3>
                        <div class="saved-addresses-list">
                            <?php
                                require_once '../../includes/Users/Customer.php';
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
                        <button type="button" class="use-different-address-btn">Use Different Address</button>
                    </div>

                    <!-- Address Form (hidden by default)
                    <div class="address-form" style="display: none;">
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
                    </div> -->
                </div>

                <!-- Delivery Option Section -->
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
                        <label class="delivery-option">
                            <input type="radio" name="delivery" value="delivery">
                            <div class="option-content">
                                <span class="option-title">Delivery</span>
                                <span class="option-time">15-20 minutes</span>
                            </div>
                            <span class="option-price">+$2.99</span>
                        </label>
                    </div>
                </div>

                <!-- Payment Method Section -->
                <div class="checkout-section">
                    <div class="section-header">
                        <h2>Payment Method</h2>
                    </div>
                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment" value="card" checked>
                            <span>Credit/Debit Card</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment" value="wallet">
                            <span>Digital Wallet</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment" value="cash">
                            <span>Cash on Delivery</span>
                        </label>
                    </div>

                    <!-- Card Details (shown when card is selected) -->
                    <div id="card-details" class="card-details active">
                        <div class="form-group">
                            <label for="card-name">Cardholder Name</label>
                            <input type="text" id="card-name" placeholder="Enter cardholder name">
                        </div>
                        <div class="form-group">
                            <label for="card-number">Card Number</label>
                            <input type="text" id="card-number" placeholder="1234 5678 9012 3456" maxlength="19">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry">Expiry Date</label>
                                <input type="text" id="expiry" placeholder="MM/YY" maxlength="5">
                            </div>
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" placeholder="123" maxlength="3">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="checkout-right">
                <div class="order-summary">
                    <div class="summary-header">
                        <h2>Order Summary</h2>
                    </div>

                    <!-- Cart Items -->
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
                        if(isset($_GET['cartId'])) {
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
                        else if($_GET['mealId']) {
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
                                   </div>
                                   <span class="item-price">Rs. '.$meal['price'].'</span>
                               </div>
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

                    <!-- Promo Code -->
                    <!-- <div class="promo-section">
                        <input type="text" id="promo-code" placeholder="Enter promo code" class="promo-input">
                        <button class="promo-btn">Apply</button>
                    </div> -->

                    <!-- Place Order Button -->
                    <!-- <a href="status/complete.php"> -->
                        <input type="submit" class="place-order-btn" name="place_order" value="Place Order">
                    <!-- </a> -->
                    
                    <!-- Continue Shopping -->
                    <a href="../explore/index.php">
                        <button class="continue-shopping-btn">Continue Shopping</button>
                    </a>
                </div>
            </div>
                    </form>
        </div>
    </div>

    <script>
        // Payment method toggle
        const paymentRadios = document.querySelectorAll('input[name="payment"]')
        const cardDetails = document.getElementById("card-details")

        paymentRadios.forEach((radio) => {
            radio.addEventListener("change", function () {
                if (this.value === "card") {
                    cardDetails.classList.add("active")
                } else {
                    cardDetails.classList.remove("active")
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