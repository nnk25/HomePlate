<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <link rel="stylesheet" href="../assets/css/chef/orders/order2.css">
</head>
<body>
    <div class="order-card-main-container">

        <div class="order-card-content">
            <div class="card-title-close-card">
                <span class="card-title">Order Summary</span>
                <button class="close-order-card">x</button>
            </div>
            <div class="order-type-placed-time">
                <span class="order-type">Scheduled Order</span>
                <span class="placed-time">Deliver at 12:30 PM</span>
            </div>
            <div class="order-id-customer-address">
                <div class="order-id-customer">
                    <div class="customer-name-container">Customer
                        <div class="customer-name">Kalmith</div>
                    </div>
                    <div class="order-id-container">Order ID
                        <div class="order-id">#ORD34</div>
                    </div>
                </div>
                <div class="delivery-address-container">Delivery Address
                    <div class="delivery-address">134/A, 2nd lane, Kurunegala</div>
                </div>
            </div>
    
            <div class="order-items-container">
                <span class="order-items">Order items</span>
                <div class="order-item-quantity-price">
                    <img class="order-item-image" src="../uploads/meals/mashed-potatoes.jpg" alt="">
                    <div class="order-item">Smashed potatoes</div>
                    <div class="quantity">x 2</div>
                    <div class="price">Rs. 800</div>
                </div>
                <div class="order-item-quantity-price">
                    <img src="../uploads/meals/Grilled-Chicken.jpg" alt="" class="order-item-image">
                    <div class="order-item">Grilled chicken</div>
                    <div class="quantity">x 2</div>
                    <div class="price">Rs. 800</div>
                </div>
            </div>
    
            <div class="order-total-values">
                <div class="subquantity">
                    <div class="total-items">Total items</div>
                    <div class="total-items-value">2</div>
                </div>
                <div class="order-subtotal">
                    <div class="subtotal">Subtotal</div>
                    <div class="subtotal-value">Rs. 800 </div>
                </div>
            </div>
            <button type="button" class="order-btn accept-btn">Accept Order</button>
            <button type="button" class="order-btn reject-btn">Reject Order</button>
        </div>
    </div>
</body>
</html>