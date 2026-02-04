<?php 
    require_once '../includes/Auth.php';
    if(!Auth::isLoggedIn()) {
        header("Location: ../login/index.php");
        exit;
    }
    $clientId = $_SESSION["user_id"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/vars.css">
    <link rel="stylesheet" href="../assets/css/message-box.css">
</head>

<body>
    <?php include '../includes/components/searchnav.php'; ?>
    <div class="main">
        <div class="message-sidebar">

            <?php 
                require_once '../includes/Order.php'; 
                $orderObj = new Order();
                $filter = [];
                switch($_SESSION['role']) {
                    case 'customer':
                        $filter['customer_id'] = $clientId;
                        break;
                    case 'chef':
                        $filter['cook_id'] = $clientId;
                        break;
                    case 'driver':
                        $filter['delivery_agent_id'] = $clientId;
                        break;
                }
                $filter['sortBy'] = 'newest';
                $orders = $orderObj->getOrdersByFilter($filter);

                if(empty($orders["data"])) {
                    echo "<p>No orders found.</p>";
                } else {
                    $orders = $orders["data"];
                    foreach($orders as $order) {
                        $otherPartyId = null;//us
                        $otherPartyRole = null;//us
                        if($_SESSION['role'] === 'customer') {
                            $otherPartyId = $order['cook_id'];
                            $otherPartyRole = 'cook';
                        } elseif($_SESSION['role'] === 'cook') {
                            $otherPartyId = $order['customer_id'];
                            $otherPartyRole = 'customer';
                        } elseif($_SESSION['role'] === 'delivery') {
                            $otherPartyId = $order['customer_id'];
                            $otherPartyRole = 'customer';
                        }
                        echo '<div class="message-item" onclick="loadOrderRoles(\''.$order['order_number'].'\', this)" data-order-number="'.$order['order_number'].'">
                                <div class="message-item-pic"><img src="../assets/img/icons/user.png" alt=""></div>
                                <div class="message-item-text">Order - '.$order['order_number'].'
                                <br/><span style="opacity: 0.4; font-size:14px;">'.$order['created_at'].'</span></div>
                              </div>';
                    }
                }
            ?>

        </div>
        <div class="container">
            <div class="message-area" data-client-id=<?= $clientId ?> data-client-type="<?= $_SESSION["role"] ?>">
                <p class="error-message">Select the order</p>
            </div>

        </div>

        .
    </div>
    </div>
    <script src="../assets/js/message.js"></script>
</body>

</html>