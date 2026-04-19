<style>
.cart-popup {
    display: none;
    flex-direction: column;
    justify-content: center;
    /* gap:20px; */
    position: absolute;
    top: 80px;
    left: -100px;
    margin-right: 100px;
    z-index: 40;
    width: 340px;
    border-radius: 10px;
    background: #eee;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.cart-popup-container {
    max-height: 400px;
    overflow-y: auto;
    padding: 10px 0;
    text-align: center;
}

.cart-item {
    border-radius: 10px 10px;
    padding: 20px 20px;
}

.cart-item:hover {
    background-color: #ddd;
    cursor: pointer;
}

.cart-checkout-btn {
    width: 100%;
    padding: 25px;
    border: none;
    color: white;
    font-size: 16px;
    font-weight: bold;
    margin-top: 10px;
}

.active {
    display: flex;
}

.cart-checkout-btn:hover {
    cursor: pointer;
    opacity: 0.7;
}
</style>

<?php require_once __DIR__ . '/../../config.php'; ?>

<div class="cart-popup">
    <div class="cart-popup-container">
        <?php if(!isset($_SESSION)) session_start(); ?>
        <?php $role = $_SESSION['role'] ?? null; ?>
        <?php if($role === 'customer') {
                require_once __DIR__.'/../../includes/Users/Customer.php';
                require_once __DIR__.'/../../includes/Meal.php';
                $mealObj = new Meal();
                $customerCartObj = new CustomerCart();
                $customerId = $_SESSION["user_id"];
                $cartData = $customerCartObj->getCart($customerId);
                $subTotal = 0;
                if($cartData["success"] && count($cartData["data"]) > 0) {
                    foreach($cartData["data"] as $item) {
                        echo '<div style="display:flex; justify-content:space-between; align-items:center; width: 100%;" class="cart-item">';
                        $meal = $mealObj->getMealById($item["meal_id"]);
                        if($meal["success"] && count($meal["data"]) > 0) {
                            $mealInfo = $meal["data"][0];
                            $mealImg = $mealInfo["image"] ?? 'default-meal.png';
                            $subTotal += $mealInfo["price"] * $item["count"];
                            echo '<img src="'.base_path('uploads/meal_images/'.$mealImg).'" alt="'.$mealInfo["name"].'" style="width:50px; height:50px; object-fit:cover; border-radius:5px; margin-right:10px;">';
                            echo '<div style="text-align:left; width: 40%;">';
                            echo '<span style="font-weight:bold;">'.$mealInfo["name"].'</span><br>';
                            echo '<div style="text-align:left;">';
                            echo '<span>Rs. '.number_format($mealInfo["price"], 2).'</span>';
                            echo '<span style="color:grey;"> &nbsp; x'.$item["count"].'</span>';
                            echo '</div>';
                            echo '</div>';
                            echo '<div>';
                            echo '<button style="background:none; border:none; color:red; font-size:24px; cursor:pointer;" onclick="removeFromCart('.$item["meal_id"].')">&times;</button>';
                            echo '</div>';
                        }
                        echo      '</div>';
                    }
                } else {
                    echo '<span>Your cart is empty.</span>';
                }
            } else {
                
                $customerId = null;
            }
            ?>
    </div>

    <div style="text-align:center;padding: 10px 0;">Subtotal: Rs. <?php echo $subTotal; ?>/=</div>
    <?php
                echo '<a href="'.base_path('meals/orders/checkout.php?cartId='.$customerId).'">
                <button class="meal-modal__place-order-btn cart-checkout-btn" style="border-radius: 0 0 10px 10px; background: black;">Checkout</button></a>';
            ?>
</div>

<script>
function removeFromCart(cartItemId) {
    fetch((window.APP_CONFIG?.basePath || '/homeplate') + '/meals/explore/handleMealRequest.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                'remove_from_cart': '1',
                'cart_item_id': cartItemId
            })
        })
        .then(response => {
            response.text()
        })
        .then(data => {
            localStorage.setItem('showCartPopup', 'true');
            location.reload();

        })
        .catch(error => {
            console.error('Errord:', error);
        });
}
</script>