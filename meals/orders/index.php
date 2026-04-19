<?php 
                        require_once '../../includes/Auth.php'; 
                        $auth = new Auth();
                        $userSession = $auth->isLoggedIn("customer");
                        if(!$userSession) {
                            header("Location: ../../../login");
                            exit();
                        }
    
                        ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate - My Orders</title>
    <link rel="stylesheet" href="../../assets/css/customer/orders.css">
</head>

<body>
    <?php include '../../includes/components/searchnav.php'; ?>
    <div class="container">
        <div class="header">
            <h1>My Orders</h1>
            <p class="subtitle">Track and manage all your orders</p>
        </div>

        <!-- Tab Navigation -->
        <div class="tabs-container">
            <button class="tab-btn active" data-tab="pending">Pending</button>
            <button class="tab-btn" data-tab="active">Active</button>
            <button class="tab-btn" data-tab="completed">Delivered</button>
            <button class="tab-btn" data-tab="cancelled">Cancelled</button>
        </div>

        <!-- Orders List -->
        <div class="orders-wrapper">

            <?php
                                    require_once '../../includes/Order.php';;
                                    require_once '../../includes/Rate.php';
                                    $orderObj = new Order();
                                    $ratingObj = new Rating();
                                    $customerId = $userSession['user_id'];
                                    try {
                                        $pendingOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "pending")["data"];
                                        $confirmedOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "confirmed")["data"];
                                        $preparingOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "preparing")["data"];
                                        $readyOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "ready")["data"];
                                        $pickedupOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "picked_up")["data"];
                                        $activeOrders = array_merge($confirmedOrders, $preparingOrders, $readyOrders, $pickedupOrders);
                                        $deliveredOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "delivered")["data"];
                                        $cancelledOrders = $orderObj->getAllOrderDetailsByCustomerId($customerId, "cancelled")["data"];
                                    } catch(Exception $e) {
                                        echo "<p class='error-message'>Error fetching orders: " . $e->getMessage() . "</p>";
                                    }

                                ?>

            <!-- Pending Orders -->
            <div id="pending" class="tab-content active">
                <div class="orders-container">

                    <?php
                                        foreach($pendingOrders as $pendingOrder) {
                                            // display created date or scheduled delivery date/time for scheduled orders
                                            if (isset($pendingOrder['order_type']) && $pendingOrder['order_type'] === 'scheduled' && !empty($pendingOrder['deliver_date'])) {
                                                $dispDate = new DateTime($pendingOrder['deliver_date']);
                                                $displayDate = $dispDate->format("M j, Y");
                                                if (!empty($pendingOrder['deliver_time'])) {
                                                    $displayDate .= ' · ' . date('H:i', strtotime($pendingOrder['deliver_time']));
                                                }
                                            } else {
                                                $date = new DateTime($pendingOrder['created_at']);
                                                $displayDate = $date->format("M j, Y");
                                            }
                                            $orderItems = $orderObj->getOrderItemsByOrderId($pendingOrder['id'])["data"];
                                            $itemNames = [];
                                            $mealIds = [];
                                            foreach($orderItems as $orderItem) {
                                                $itemNames[] = $orderItem['meal_name'];
                                                $mealIds[] = $orderItem['meal_id'];
                                            }

                                            // fetch existing ratings by this customer for this order
                                            $ratingsData = [];
                                            try {
                                                $ratingRes = $ratingObj->getRatingsByFilter(['order_number' => $pendingOrder['order_number'], 'reviewer_id' => $customerId, 'reviewer_type' => 'customer']);
                                                $ratingRows = [];
                                                if (is_array($ratingRes) && isset($ratingRes['data'])) {
                                                    $ratingRows = $ratingRes['data'];
                                                } elseif (is_array($ratingRes)) {
                                                    $ratingRows = $ratingRes;
                                                }
                                                foreach($ratingRows as $r) {
                                                    $type = $r['reviewee_type'];
                                                    $id = $r['reviewee_id'];
                                                    $entry = ['rating' => (int)$r['rating'], 'review_text' => $r['review_text'], 'id' => $id];
                                                    if ($type === 'meal') {
                                                        if (!isset($ratingsData['meal'])) $ratingsData['meal'] = [];
                                                        $ratingsData['meal'][$id] = $entry;
                                                    } else {
                                                        $ratingsData[$type] = $entry;
                                                    }
                                                }
                                            } catch(Exception $e) {
                                                // ignore rating fetch errors here
                                            }

                                            $dataOrder = [
                                                'id' => $pendingOrder['order_number'],
                                                'items' => implode(", ", $itemNames),
                                                'mealIds' => implode(',', $mealIds),
                                                'chef' => $pendingOrder['cook_name'],
                                                'status' => 'Pending',
                                                'subtotal' =>$pendingOrder['subtotal'],
                                                'delivery' => $pendingOrder['delivery_fee'],
                                                'total' => $pendingOrder['total_amount'],
                                                'ratings' => $ratingsData,
                                                'order_type' => $pendingOrder['order_type'],
                                                'deliver_date' => $pendingOrder['deliver_date'],
                                                'deliver_time' => $pendingOrder['deliver_time'],
                                                'delivery_method' => $pendingOrder['delivery_method']

                                            ];

                                            $dataOrderJson = htmlspecialchars(json_encode($dataOrder), ENT_QUOTES);

                                            // show scheduled badge if applicable
                                            $scheduledBadge = (isset($pendingOrder['order_type']) && $pendingOrder['order_type'] === 'scheduled') ? "<span class='order-status-badge status-pending'>Scheduled</span>" : '';
                                            echo "
                                            <div class='order-card' onclick='openModal(this)'>
                                            <img src='../../uploads/meal_images/default-meal.png' alt=''>
                                            <div class='order-info'>
                                                <span class='order-date'>{$displayDate}</span>
                                                <div class='order-header'>
                                                    <span class='order-number'>#{$pendingOrder["order_number"]}</span>
                                                    <div>
                                                        <span class='order-status-badge status-pending'>Pending</span>
                                                        $scheduledBadge
                                                    </div>
                                                </div>
                                                <p class='order-chef'>Chef {$pendingOrder["cook_name"]}</p>
                                                <p class='order-items'>".implode(", ", $itemNames)."</p>
                                                <div class='order-footer'>
                                                    <span class='order-price'>Rs.{$pendingOrder["total_amount"]}</span>
                                                    <div style='display: flex; gap:12px;'>
                                                        <button class='btn-action-small' onclick=\"trackOrder('{$pendingOrder["order_number"]}', event)\">Track</button>
                                                        <button class='btn-action-small danger' onclick=\"cancelOrder('{$pendingOrder["id"]}', event)\">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class='order-data' data-order-id='".$pendingOrder['order_number']. "' style='display:none;' data-order='$dataOrderJson'></div>
                                        </div>
                                            ";
                                        }

                                        if(empty($pendingOrders)) {
                                            echo "<p class='no-orders'>You have no pending orders.</p>";
                                        }
                                        ?>
                </div>
            </div>

            <!-- Active Orders -->
            <div id="active" class="tab-content">
                <div class="orders-container">


                    <?php
                                        foreach($activeOrders as $confirmedOrder) {
                                            $date = new DateTime($confirmedOrder['created_at']);
                                            $orderItems = $orderObj->getOrderItemsByOrderId($confirmedOrder['id'])["data"];
                                            $itemNames = [];
                                            $mealIds = [];
                                            foreach($orderItems as $orderItem) {
                                                $itemNames[] = $orderItem['meal_name'];
                                                $mealIds[] = $orderItem['meal_id'];
                                            }

                                            // fetch existing ratings by this customer for this order
                                            $ratingsData = [];
                                            try {
                                                $ratingRes = $ratingObj->getRatingsByFilter(['order_number' => $confirmedOrder['order_number'], 'reviewer_id' => $customerId, 'reviewer_type' => 'customer']);
                                                $ratingRows = [];
                                                if (is_array($ratingRes) && isset($ratingRes['data'])) {
                                                    $ratingRows = $ratingRes['data'];
                                                } elseif (is_array($ratingRes)) {
                                                    $ratingRows = $ratingRes;
                                                }
                                                foreach($ratingRows as $r) {
                                                    $type = $r['reviewee_type'];
                                                    $id = $r['reviewee_id'];
                                                    $entry = ['rating' => (int)$r['rating'], 'review_text' => $r['review_text'], 'id' => $id];
                                                    if ($type === 'meal') {
                                                        if (!isset($ratingsData['meal'])) $ratingsData['meal'] = [];
                                                        $ratingsData['meal'][$id] = $entry;
                                                    } else {
                                                        $ratingsData[$type] = $entry;
                                                    }
                                                }
                                            } catch(Exception $e) {
                                                // ignore rating fetch errors here
                                            }

                                            $dataOrder = [
                                                'id' => $confirmedOrder['order_number'],
                                                'items' => implode(", ", $itemNames),
                                                'mealIds' => implode(',', $mealIds),
                                                'chef' => $confirmedOrder['cook_name'],
                                                'chefId' => isset($confirmedOrder['cook_id']) ? $confirmedOrder['cook_id'] : null,
                                                'driver' => isset($confirmedOrder['delivery_agent_name']) ? $confirmedOrder['delivery_agent_name'] : null,
                                                'driverId' => isset($confirmedOrder['delivery_agent_id']) ? $confirmedOrder['delivery_agent_id'] : null,
                                                'status' => $confirmedOrder['order_status'],
                                                'subtotal' => $confirmedOrder['subtotal'],
                                                'delivery' => $confirmedOrder['delivery_fee'],
                                                'total' => $confirmedOrder['total_amount'],
                                                'ratings' => $ratingsData,
                                                'order_type' => $pendingOrder['order_type'],
                                                'deliver_date' => $pendingOrder['deliver_date'],
                                                'deliver_time' => $pendingOrder['deliver_time'],
                                                'delivery_method' => $pendingOrder['delivery_method']
                                            ];

                                            $dataOrderJson = htmlspecialchars(json_encode($dataOrder), ENT_QUOTES);

                                            echo "
                                            <div class='order-card' onclick='openModal(this)'>
                                            <img src='../../uploads/meal_images/default-meal.png' alt=''>
                                            <div class='order-info'>
                                                <span class='order-date'>{$date->format("M j, Y")}</span>
                                                <div class='order-header'>
                                                    <span class='order-number'>#{$confirmedOrder["order_number"]}</span>
                                                    <span class='order-status-badge status-{$confirmedOrder['order_status']}'>{$confirmedOrder['order_status']}</span>
                                                </div>
                                                <p class='order-chef'>Chef {$confirmedOrder["cook_name"]}</p>
                                                <p class='order-items'>".implode(", ", $itemNames)."</p>
                                                <div class='order-footer'>
                                                    <span class='order-price'>Rs.{$confirmedOrder["total_amount"]}</span>
                                                    <button class='btn-action-small' onclick=\"trackOrder('{$confirmedOrder["order_number"]}', event)\">Track</button>
                                                </div>
                                            </div>
                                            <div class='order-data' data-order-id='{$confirmedOrder['order_number']}' style='display:none;' data-order='{$dataOrderJson}'></div>
                                        </div>
                                            ";
                                        }

                                        if(empty($activeOrders)) {
                                            echo "<p class='no-orders'>You have no active orders.</p>";
                                        }
                                        ?>
                </div>

            </div>

            <!-- Completed Orders -->
            <div id="completed" class="tab-content">
                <div class="orders-container">
                    <?php
                                        foreach($deliveredOrders as $deliveredOrder) {
                                            // display created date or scheduled delivery date/time for scheduled orders
                                            if (isset($deliveredOrder['order_type']) && $deliveredOrder['order_type'] === 'scheduled' && !empty($deliveredOrder['deliver_date'])) {
                                                $dispDate = new DateTime($deliveredOrder['deliver_date']);
                                                $displayDate = $dispDate->format("M j, Y");
                                                if (!empty($deliveredOrder['deliver_time'])) {
                                                    $displayDate .= ' · ' . date('H:i', strtotime($deliveredOrder['deliver_time']));
                                                }
                                            } else {
                                                $date = new DateTime($deliveredOrder['created_at']);
                                                $displayDate = $date->format("M j, Y");
                                            }
                                            $orderItems = $orderObj->getOrderItemsByOrderId($deliveredOrder['id'])["data"];
                                            $itemNames = [];
                                            $mealIds = [];
                                            foreach($orderItems as $orderItem) {
                                                $itemNames[] = $orderItem['meal_name'];
                                                $mealIds[] = $orderItem['meal_id'];
                                            }

                                            // fetch existing ratings by this customer for this order
                                            $ratingsData = [];
                                            try {
                                                $ratingRes = $ratingObj->getRatingsByFilter(['order_number' => $deliveredOrder['order_number'], 'reviewer_id' => $customerId, 'reviewer_type' => 'customer']);
                                                $ratingRows = [];
                                                if (is_array($ratingRes) && isset($ratingRes['data'])) {
                                                    $ratingRows = $ratingRes['data'];
                                                } elseif (is_array($ratingRes)) {
                                                    $ratingRows = $ratingRes;
                                                }
                                                foreach($ratingRows as $r) {
                                                    $type = $r['reviewee_type'];
                                                    $id = $r['reviewee_id'];
                                                    $entry = ['rating' => (int)$r['rating'], 'review_text' => $r['review_text'], 'id' => $id];
                                                    if ($type === 'meal') {
                                                        if (!isset($ratingsData['meal'])) $ratingsData['meal'] = [];
                                                        $ratingsData['meal'][$id] = $entry;
                                                    } else {
                                                        $ratingsData[$type] = $entry;
                                                    }
                                                }
                                            } catch(Exception $e) {
                                                // ignore rating fetch errors here
                                            }

                                            $dataOrder = [
                                                'id' => $deliveredOrder['order_number'],
                                                'items' => implode(", ", $itemNames),
                                                'mealIds' => implode(',', $mealIds),
                                                'chef' => $deliveredOrder['cook_name'],
                                                'chefId' => $deliveredOrder['cook_id'],
                                                'driver' => $deliveredOrder['delivery_agent_name'],
                                                'driverId' => $deliveredOrder['delivery_agent_id'],
                                                'status' => 'Completed',
                                                'subtotal' => $deliveredOrder['subtotal'],
                                                'delivery' => $deliveredOrder['delivery_fee'],
                                                'total' => $deliveredOrder['total_amount'],
                                                'ratings' => $ratingsData,
                                                'order_type' => $deliveredOrder['order_type'] ?? null,
                                                'deliver_date' => $deliveredOrder['deliver_date'] ?? null,
                                                'deliver_time' => $deliveredOrder['deliver_time'] ?? null,
                                                'delivery_method' => $deliveredOrder['delivery_method'] ?? null
                                            ];

                                            $dataOrderJson = htmlspecialchars(json_encode($dataOrder), ENT_QUOTES);

                                            $scheduledBadge = (isset($deliveredOrder['order_type']) && $deliveredOrder['order_type'] === 'scheduled') ? "<span class='order-status-badge status-completed'>Scheduled</span>" : '';
                                            echo "
                                            <div class='order-card' onclick='openModal(this)'>
                                                <img src='../../uploads/meal_images/default-meal.png' alt=''>
                                                <div class='order-info'>
                                                <span class='order-date'>{$displayDate}</span>
                                                    <div class='order-header'>
                                                        <span class='order-number'>#{$deliveredOrder["order_number"]}</span>
                                                        <div>
                                                            <span class='order-status-badge status-completed'>Completed</span>
                                                            $scheduledBadge
                                                        </div>
                                                    </div>
                                                    <p class='order-chef'>Chef {$deliveredOrder["cook_name"]}</p>
                                                    <p class='order-items'>".implode(", ", $itemNames)."</p>
                                                    <div class='order-footer'>
                                                        <span class='order-price'>Rs.{$deliveredOrder["total_amount"]}</span>
                                                        <div style='display: flex; gap:12px;'>
                                                                <button class='btn-action-small' onclick=\"trackOrder('{$deliveredOrder["order_number"]}', event)\">Track</button>
                                                                <button class='btn-action-small' onclick=\"openRatingModal('{$deliveredOrder["order_number"]}', event)\">Rate</button>
                                                            </div>
                                                    </div>
                                                </div>
                                                <div class='order-data' data-order-id='{$deliveredOrder['order_number']}' style='display:none;' data-order='{$dataOrderJson}'></div>
                                            </div>
                                            ";
                                        }
                                        if(empty($deliveredOrders)) {
                                            echo "<p class='no-orders'>You have no completed orders.</p>";
                                        }
                                        ?>
                </div>

            </div>

            <!-- Cancelled Orders -->
            <div id="cancelled" class="tab-content">
                <div class="orders-container">
                    <?php
                                        foreach($cancelledOrders as $cancelledOrder) {
                                            $date = new DateTime($cancelledOrder['created_at']);
                                            $orderItems = $orderObj->getOrderItemsByOrderId($cancelledOrder['id'])["data"];
                                            $itemNames = [];
                                            $mealIds = [];
                                            foreach($orderItems as $orderItem) {
                                                $itemNames[] = $orderItem['meal_name'];
                                                $mealIds[] = $orderItem['meal_id'];
                                            }

                                            // fetch existing ratings by this customer for this order
                                            $ratingsData = [];
                                            try {
                                                $ratingRes = $ratingObj->getRatingsByFilter(['order_number' => $cancelledOrder['order_number'], 'reviewer_id' => $customerId, 'reviewer_type' => 'customer']);
                                                $ratingRows = [];
                                                if (is_array($ratingRes) && isset($ratingRes['data'])) {
                                                    $ratingRows = $ratingRes['data'];
                                                } elseif (is_array($ratingRes)) {
                                                    $ratingRows = $ratingRes;
                                                }
                                                foreach($ratingRows as $r) {
                                                    $type = $r['reviewee_type'];
                                                    $id = $r['reviewee_id'];
                                                    $entry = ['rating' => (int)$r['rating'], 'review_text' => $r['review_text'], 'id' => $id];
                                                    if ($type === 'meal') {
                                                        if (!isset($ratingsData['meal'])) $ratingsData['meal'] = [];
                                                        $ratingsData['meal'][$id] = $entry;
                                                    } else {
                                                        $ratingsData[$type] = $entry;
                                                    }
                                                }
                                            } catch(Exception $e) {
                                                // ignore rating fetch errors here
                                            }

                                            $dataOrder = [
                                                'id' => $cancelledOrder['order_number'],
                                                'items' => implode(", ", $itemNames),
                                                'mealIds' => implode(',', $mealIds),
                                                'chef' => $cancelledOrder['cook_name'],
                                                'chefId' => isset($cancelledOrder['cook_id']) ? $cancelledOrder['cook_id'] : null,
                                                'status' => 'Cancelled',
                                                'subtotal' => $cancelledOrder['subtotal'],
                                                'delivery' => $cancelledOrder['delivery_fee'],
                                                'total' => $cancelledOrder['total_amount'],
                                                'ratings' => $ratingsData
                                            ];

                                            $dataOrderJson = htmlspecialchars(json_encode($dataOrder), ENT_QUOTES);

                                            echo "
                                            <div class='order-card' onclick='openModal(this)'>
                                                <img src='../../uploads/meal_images/default-meal.png' alt=''>
                                                <div class='order-info'>
                                                <span class='order-date'>{$date->format("M j, Y")}</span>
                                                    <div class='order-header'>
                                                        <span class='order-number'>#{$cancelledOrder["order_number"]}</span>
                                                        <span class='order-status-badge status-cancelled'>Cancelled</span>
                                                    </div>
                                                    <p class='order-chef'>Chef {$cancelledOrder["cook_name"]}</p>
                                                    <p class='order-items'>".implode(", ", $itemNames)."</p>
                                                    <div class='order-footer'>
                                                        <span class='order-price'>Rs.{$cancelledOrder["total_amount"]}</span>
                                                    </div>
                                                </div>
                                                <div class='order-data' data-order-id='{$cancelledOrder['order_number']}' style='display:none;' data-order='{$dataOrderJson}'></div>
                                            </div>
                                            ";
                                        }
                                        if(empty($cancelledOrders)) {
                                            echo "<p class='no-orders'>You have no cancelled orders.</p>";
                                        }
                                        ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Complaint Modal -->
    <div class="modal" id="orderModal">
        <div class="modal-content">
            <button class="modal-close" id="closeModal">&times;</button>
            <div class="modal-header">
                <h2 id="modalTitle">Order Details</h2>
            </div>
            <div class="modal-body">
                <div class="detail-section">
                    <h3>Order Items</h3>
                    <div id="modalItems" class="item-list"></div>
                </div>
                <div class="detail-section">
                    <h3>Chef Information</h3>
                    <p id="modalChef" class="detail-text"></p>
                </div>
                <!-- <div class="detail-section">
                                        <h3>Delivery Address</h3>
                                        <p id="modalAddress" class="detail-text"></p>
                                    </div> -->
                <div class="detail-section">
                    <h3>Price</h3>
                    <div class="detail-item">
                        <span>Subtotal</span>
                        <span id="modalSubtotal">Rs. 0.00</span>
                    </div>
                    <div class="detail-item">
                        <span>Delivery Fee</span>
                        <span id="modalDelivery">Rs. 0.00</span>
                    </div>
                    <div class="detail-item total">
                        <span>Total</span>
                        <span id="modalTotal">Rs. 0.00</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" id="modalComplaintBtn">Make a Complaint</button>
                <button class="btn-secondary" id="modalReorderBtn" style="display:none;">Reorder</button>
                <button class="btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <div class="modal" id="ratingModal">
        <div class="modal-content">
            <button class="modal-close" id="closeRatingModal">&times;</button>
            <div class="modal-header">
                <h2>Rate Your Experience</h2>
                <p class="modal-order-id" id="ratingOrderId"></p>
            </div>
            <div class="modal-body">
                <div class="detail-section">
                    <div style="display:flex; justify-content: space-between; align-items:center;padding:0 0 8px 0;">
                        <p style="padding:0 3rem 0 0;">Chef</p>
                        <div class="star-rating" id="chefRating" data-rating="chef" data-chef-id="">
                            <span class="star" data-value="1">★</span>
                            <span class="star" data-value="2">★</span>
                            <span class="star" data-value="3">★</span>
                            <span class="star" data-value="4">★</span>
                            <span class="star" data-value="5">★</span>
                        </div>
                    </div>
                    <textarea id="chefReview" rows="3" placeholder="Share your experience with the chef..."></textarea>
                    <p style="text-align:center; color: #3BB44A; font-size: 12px;" id="chef-rating-notifier"></p>
                </div>
                <div class="detail-section" id="driverRatingSection">
                    <div style="display:grid; grid-template-columns: 1fr auto; align-items:center;padding:0 0 8px 0;">
                        <p style="padding:0 3rem 0 0;">Delivery&nbsp;</p>
                        <div class="star-rating" id="driverRating" data-rating="driver" data-driver-id="">
                            <span class="star" data-value="1">★</span>
                            <span class="star" data-value="2">★</span>
                            <span class="star" data-value="3">★</span>
                            <span class="star" data-value="4">★</span>
                            <span class="star" data-value="5">★</span>
                        </div>
                    </div>
                    <p style="text-align:center; color: #3BB44A; font-size: 12px;" id="driver-rating-notifier"></p>
                </div>
                <div class="detail-section">
                    <h3>Meals</h3>
                    <div id="mealRatingList" class="item-list"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeRatingModal()">Close</button>
            </div>
        </div>
    </div>

    <div class="modal" id="complaintModal">
        <div class="modal-content">
            <button class="modal-close" id="closeComplaintModal">&times;</button>
            <div class="modal-header">
                <h2 id="modalTitle">Make a complaint</h2>
                <h3 id="complaintOrderId"></h3>
            </div>
            <div class="modal-body">
                <div class="detail-section">
                    <h3>Complaint against</h3>
                    <select name="" id="complaintAgainst" onchange="handleComplaintSelectChange(event)">
                        <option value="cook">Chef</option>
                        <option value="driver">Delivery Driver</option>
                        <option value="meal">Meal</option>
                    </select>
                    <input type="hidden" id="complaintAgainstId" value="">
                </div>
                <div class="detail-section tab-content" id="complaintMealSection">
                    <h3>Meal</h3>
                    <select name="">

                    </select>
                </div>
                <div class="detail-section">
                    <h3>Complaint</h3>
                    <textarea id="complaintText" rows="4" placeholder="Describe your complaint here..."></textarea>
                </div>
                <p id="complaintError"></p>

                <div class="modal-footer">
                    <button class="btn-secondary" onclick="makeComplaint(this)">Make Complaint</button>
                </div>
            </div>
        </div>
</div>  

        <?php include '../../includes/components/footer.php'; ?>
        <script src="../../assets/js/customer/orders.js"></script>
</body>

</html>