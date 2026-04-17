<?php
    require_once '../../../includes/Auth.php';
    if(empty($_SESSION)) session_start();
    if(empty($_GET['orderNumber'])) {
        header("Location: ../history.php");
        exit();
    }
    $orderNumber = $_GET['orderNumber'];
    require_once '../../../includes/Order.php';
    $orderObj = new Order();
    $orderDetails = $orderObj->getOrderByOrderId($orderNumber);
    if(empty($orderDetails["rowCount"])) {
        $error = "Order not found.";
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - HomePlate</title>
    <link rel="stylesheet" href="../../../assets/css/customer/order-status.css">

</head>

<body>
    <?php include '../../../includes/components/searchnav.php' ?>

    <div class="container">
        <!-- Order Info Section -->
        <div class="error">
            <?php
            if(isset($error)) {
                echo '<div class="error-message">'.htmlspecialchars($error).'</div>';
                exit;
            }
            $orderDetails = $orderDetails["data"][0];
            ?>
        </div>
        <div class="order-info">
            <div class="order-header">
                <div class="order-id">Order #<?= htmlspecialchars(strtoupper($orderNumber)) ?></div>
                <!-- <div class="eta"> <?= $orderDetails["estimated_delivery_time"] ?? "30 mins" ?></div> -->
            </div>

            <div class="progress-tracker">

                <?php 
                $statusList = ["pending"=> "Order pending", "confirmed"=>"Order confirmed", "preparing"=>"Being prepared", "ready"=>"Order is ready" ,"picked_up"=>"Out for delivery", "delivered"=>"Delivered"];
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


        <!-- Main Content -->
        <div class="main-content">
            <!-- Map Section -->
            <!-- <div class="map-section">
                <div class="map-placeholder">
                    <div class="pickup-pin" title="Chef's Kitchen">🏠</div>
                    <div class="driver-pin" title="Driver Location">🚗</div>
                    <div class="dropoff-pin" title="Your Location">📍</div>
                    <div class="map-content">
                        <h3>Live Tracking Map</h3>
                        <p>Your driver is on the way!</p>
                    </div>
                </div> -->
                <!-- <iframe width="100%" height="100%" src="https://www.openstreetmap.org/export/embed.html?bbox=79.91431474685669%2C7.399281050376314%2C79.9419093132019%2C7.413665412519378&amp;layer=mapnik&amp;marker=7.406473290127292%2C79.9281120300293" style="border: 1px solid black"></iframe><br/><small><a href="https://www.openstreetmap.org/?mlat=7.40647&amp;mlon=79.92811#map=16/7.40647/79.92811">View Larger Map</a></small>
                </div> -->


            <!-- Sidebar -->
                <!-- Driver Card -->
                <div class="driver-card">
                    <h3>Delivery Agent</h3>
                    <div class="driver-info">
                        <div class="driver-avatar">
                            <?php
                                $deliveryAgentId = $orderDetails["delivery_agent_id"] ?? null;
                                require_once __DIR__ . '/../../../includes/Users/Driver.php';
                                $deliveryAgentObj = new Driver();
                                $agentInfo = $deliveryAgentObj->getDriverById($deliveryAgentId);
                                if($deliveryAgentId) {
                                    echo $agentInfo["data"][0]["first_name"][0].$agentInfo["data"][0]["last_name"][0];
                                }
                            ?>
                        </div>
                        <div class="driver-details">
                            <?php
                                if(empty($deliveryAgentId)) {
                                    echo "<p>No delivery agent assigned yet.</p>";
                                }  else {
                                    if($agentInfo["success"] && count($agentInfo["data"]) > 0) {
                                        $agentInfo = $agentInfo["data"][0];
                                        echo '
                                        <h3>'.htmlspecialchars($agentInfo["first_name"]).' '.htmlspecialchars($agentInfo["last_name"]).'</h3>
                                        <p>'.htmlspecialchars(strtoupper($agentInfo["vehicle_plate"])).'</p>
                                        ';
                                    } 
                                }
                            ?>
                        </div>
                    </div>
                    <div class="driver-actions">
                        <a href="tel:<?= htmlspecialchars($agentInfo['phone'] ?? '') ?>">
                            <button class="btn btn-primary">Call</button>
                        </a>
                        <a href="../../../messages?orderNumber=<?= $_GET["orderNumber"]?>&role=driver&userId=<?=$deliveryAgentId?>">
                        <button class="btn btn-outline">Message</button>
                            </a>
                    </div>
                </div>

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
                            header("Location: ../../explore/");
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

                    <button class="btn btn-primary" style="width: 100%;" onClick="reorder('<?= $_GET["orderNumber"] ?>')">Reorder</button>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-sticky">
        <div class="mobile-actions">
            <button class="btn btn-primary">Contact Driver</button>
            <button class="btn btn-outline">Help</button>
        </div>
    </div>
    <script>
        setInterval(() => window.location.reload(), 10000);
        function reorder(orderNumber) {
            fetch('../../../api/customer/handleReOrder.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ order_number: orderNumber })
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.success) {
                    window.location.href = '../checkout.php?cartId=' + data.cartId;
                } else {
                    alert('Failed to reorder: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while trying to reorder. Please try again later.');
            });
        }
    </script>
</body>
</html>