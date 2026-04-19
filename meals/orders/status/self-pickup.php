<?php
    require_once '../../../includes/Auth.php';
    if(empty($_SESSION)) session_start();
    if(empty($_GET['orderNumber'])) {
        header("Location: ../index.php");
        exit();
    }
    $orderNumber = $_GET['orderNumber'];
    require_once '../../../includes/Order.php';
    $orderObj = new Order();
    $orderDetails = $orderObj->getOrderByOrderId($orderNumber);
    if(empty($orderDetails["rowCount"])) {
        $error = "Order not found.";
    }
    if($orderDetails["data"][0]["delivery_method"] !== "pickup") {
        header("Location: ../index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - HomePlate</title>
    <link rel="stylesheet" href="../../../assets/css/customer/rate-driver.css">
    <link rel="stylesheet" href="../../../assets/css/customer/order-status.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body>
    <?php include '../../../includes/components/searchnav.php' ?>

    <div class="container">
        <!-- Order Info Section -->
        <div class="">
            <div class="order-info">
                <?php
                if(isset($error)) {
                    echo '<div class="error-message">'.htmlspecialchars($error).'</div>';
                    exit;
                }
                $orderDetails = $orderDetails["data"][0];
                ?>
                <div class="order-header">
                    <div class="order-id">Order #<?= htmlspecialchars(strtoupper($orderNumber)) ?></div>
                   
                </div>
    
                <div class="progress-tracker">
    
                    <?php 
                    $statusList = ["pending"=> "Order pending", "preparing"=>"Being prepared", "ready"=>"Order is ready to be picked up" , "delivered"=>"Picked up"];
                    $statusLabels = array_keys($statusList);
                    $progressPercent = (array_search($orderDetails["order_status"], $statusLabels) / (count($statusLabels) - 1)) * 100;
                    $completed = "completed";
                    $icon = "✓";
                    foreach($statusList as $status=> $statusLabel) {
                        $active = "";
                        if($orderDetails["order_status"] === $status) {
                            $active = "active";
                        }
                        echo "
                        <div class='progress-step'>
                            <div class='step-icon {$completed}'>{$icon}</div>
                            <div class='step-label {$active}'>{$statusLabel}</div>
                        </div>
                            ";
                        if($orderDetails["order_status"] === $status) {
                            $completed = "pending";
                            $icon = "⏳";
                        }
                        }
                    
                ?>
    
                    <div class="progress-line">
                        <div class="progress-fill" style="width: <?php echo $progressPercent; ?>%"></div>
                    </div>
    
                </div>
            </div>

            <div class="chef-summary">
                 <?php 
                        require_once '../../../includes/Users/Chef.php';
                        $chefObj = new Chef();
                        $chefInfo = $chefObj->getChefById($orderDetails["cook_id"]);
                        $chefData = $chefInfo["data"][0] ?? null;
                        if ($chefData) {
                            $orderNumberForCard = $orderNumber;
                            include __DIR__ . '/chef-card.php';
                        }
                            
                    ?>
            </div>
        </div>


        <!-- Main Content -->
        <div class="single-col">

            <!-- Order Summary -->
            <div class="order-summary">
                <div class="summary-header">
                    <h3>Order Summary</h3>
                </div>

                <div class="order-items">
                    <?php
                    $orderId = $orderObj->getOrderIdByOrderNumber($orderNumber)["data"][0]["id"];
                    $orderItems = $orderObj->getOrderItemsByOrderId($orderId);
                    if(count($orderItems["data"]) < 1) $error["message"] = "Invalid order";
                    else {
                        require_once '../../../includes/Meal.php';
                        $mealObj = new Meal();
                        foreach($orderItems["data"] as $item) {
                            $mealInfo = $mealObj->getMealById($item["meal_id"]);
                            if($mealInfo["success"] && count($mealInfo["data"]) > 0) {
                                $mealInfo = $mealInfo["data"][0];
                                echo '
                                <div class="order-item">
                                    <img src="../../../assets/img/icons/default-meal.png" alt="Meal Image" height="50" width="50">
                                    <div class="item-info">
                                        <div class="item-name">'.$mealInfo['name'].'</div>
                                        <div class="item-quantity">Quantity: '.$item["quantity"].'</div>
                                    </div>
                                    <div class="item-price">Rs. '.$item["subtotal"].'</div>
                                </div>';
                            }
                        }
                    }
                ?>
                </div>
                <?php
                        require_once '../../../includes/Order.php';
                        $orderObj = new Order();
                        $filters = [
                            "order_number" => $_GET["orderNumber"],
                            "limit" => 1
                        ]; 
                        $orderInfo = $orderObj->getOrdersByFilter($filters);
                        if(!$orderInfo["success"] && count($orderInfo["data"]) !== 1) {
                            header("Location: index.php");
                        } else {
                            $orderData = $orderInfo["data"][0];
                        }
                    ?>
                <div class="summary-totals">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span> Rs. <?= $orderData["subtotal"] ?></span>
                    </div>
                    <div class="total-row">
                        <span>Delivery Fee</span>
                        <span>Rs. <?= $orderData["delivery_fee"] ?></span>
                    </div>

                    <div class="total-row final">
                        <span>Total</span>
                        <span>Rs. <?= $orderData["total_amount"] ?></span>
                    </div>
                </div>
                <div style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 1rem;">
                    <button onclick="window.location.href='index.php#completed'" class="btn btn-outline">Back to
                        Orders</button>
                    <?php if($orderDetails["order_status"] === "ready"): ?>
                    <button id="pickupBtn" class="btn btn-primary"
                        onclick="pickupOrder(this, '<?= $orderNumber ?>')">Pick up</button>
                    <?php endif; ?>
                </div>
            </div>


        </div>
    </div>

    </div>
    <?php include '../../../includes/components/footer.php' ?>

    <div class="mobile-sticky">
        <div class="mobile-actions">
            <button class="btn btn-primary">Contact Driver</button>
            <button class="btn btn-outline">Help</button>
        </div>
    </div>

    <?php if($orderDetails["order_status"] !== "delivered"): ?>
        <script>
        setInterval(() => window.location.reload(), 10000);
        </script>
    <?php endif; ?>

    <script>

    function reorder(orderNumber) {
        fetch('../../../api/customer/handleReOrder.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    order_number: orderNumber
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.success) {
                    window.location.href = 'checkout.php?cartId=' + data.cartId;
                } else {
                    alert('Failed to reorder: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while trying to reorder. Please try again later.');
            });
    }

    // Pickup action for self pickup orders
    function pickupOrder(btn, orderNumber) {

        btn.disabled = true
        btn.textContent = 'Processing...'
        fetch('../../../api/customer/markdelivery-customer.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                orderNumber: orderNumber
            })
        }).then(r => r.json()).then(data => {
            if (data && data.success) {
                window.location.href = '../index.php#completed';
            } else {
                btn.disabled = false
                btn.textContent = 'Pick up'
                alert('Failed to mark as picked up: ' + (data.message || 'Unknown error'))
            }
        }).catch(err => {
            btn.disabled = false
            btn.textContent = 'Pick up'
            alert('An error occurred. Please try again.')
            console.error(err)
        })
    }
    </script>
</body>

</html>