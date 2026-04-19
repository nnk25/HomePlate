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
    $orderDetails = $orderDetails["data"][0];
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
                 ?>
                <div class="order-header">
                    <div class="order-id">Order #<?= htmlspecialchars(strtoupper($orderNumber)) ?></div>
                    <!-- <div class="eta"> <?= $orderDetails["estimated_delivery_time"] ?? "30 mins" ?></div> -->
                </div>

                <div class="progress-tracker">

                    <?php 
                     $statusList = ["pending"=> "Order pending", "preparing"=>"Being prepared", "ready"=>"Order is ready" ,"picked_up"=>"Out for delivery", "delivered"=>"Delivered"];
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
                            header("Location: ../index.php");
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
                <div style="display: flex; justify-content: center; gap: 0.5rem;">
                    <button onclick="window.location.href='../index.php#completed'" class="btn btn-outline">Back to
                        Orders</button>

                    <button class="btn btn-primary" onClick="reorder('<?= $_GET["orderNumber"] ?>')">Reorder</button>
                </div>
            </div>

            <div class="chef-summary">
                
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
        </div>


        <!-- Main Content -->
        <div class="main-content">


            <?php if ($orderDetails["order_status"] === "delivered"): ?>
            <div class="rating-card">
                <h2 class="section-title">Rate Your Experience</h2>
                <form id="ratingForm" class="rating-form">
                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($orderNumber ?? ''); ?>">
                    <input type="hidden" name="customer_id"
                        value="<?php echo htmlspecialchars($orderDetails['customer_id'] ?? ''); ?>">
                    <input type="hidden" name="delivery_agent_id"
                        value="<?php echo htmlspecialchars($orderDetails['delivery_agent_id'] ?? ''); ?>">

                    <!-- Star Rating -->
                    <div class="form-group">
                        <label class="form-label">How was your delivery experience?</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" required>
                            <label for="star5" title="5 stars"><i class="fas fa-star"></i></label>

                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4" title="4 stars"><i class="fas fa-star"></i></label>

                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3" title="3 stars"><i class="fas fa-star"></i></label>

                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2" title="2 stars"><i class="fas fa-star"></i></label>

                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1" title="1 star"><i class="fas fa-star"></i></label>
                        </div>
                        <div class="rating-description"></div>
                    </div>

                    <!-- Quick Rating Options -->
                    <!-- <div class="form-group">
                        <label class="form-label">Quick Feedback (Optional)</label>
                        <div class="quick-tags">
                            <button type="button" class="tag-btn" data-tag="Friendly">Friendly</button>
                            <button type="button" class="tag-btn" data-tag="On Time">On Time</button>
                            <button type="button" class="tag-btn" data-tag="Clear Instructions">Clear
                                Instructions</button>
                            <button type="button" class="tag-btn" data-tag="Respectful">Respectful</button>
                            <button type="button" class="tag-btn" data-tag="Good Communication">Good
                                Communication</button>
                            <button type="button" class="tag-btn" data-tag="Safe Location">Safe Location</button>
                        </div>
                    </div> -->

                    <!-- Review Text -->
                    <!-- <div class="form-group">
                        <label class="form-label" for="review">Additional Comments (Optional)</label>
                        <textarea id="review" name="review" class="form-textarea" rows="4"
                            placeholder="Share more details about your delivery experience..."
                            maxlength="500"></textarea>
                        <div class="char-counter">
                            <span id="charCount">0</span>/500 characters
                        </div>
                    </div> -->

                    <!-- Submit Button -->
                    <div class="form-actions">

                        <button type="submit" class="btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Rating
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>


            <?php if($orderDetails["order_status"] != "delivered"): ?>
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
                                        <h3>'.htmlspecialchars($agentInfo["first_name"]).' '.htmlspecialchars($agentInfo["last_name"]).'</h3><div><i class="fa-solid fa-star" style="color: rgb(255, 212, 59);"></i> '.htmlspecialchars($agentInfo["rating_average"]).'</div><p>'.htmlspecialchars(strtoupper($agentInfo["vehicle_plate"])).'</p>
                                        ';
                                        
                                    } 
                                }
                            ?>
                    </div>
                </div>
                <div class="driver-actions">
                    <a href="tel:<?= htmlspecialchars($agentInfo['phone'] ?? '') ?>">
                        <button class="btn btn-outline">Call</button>
                    </a>
                    <a
                        href="../../../messages?orderNumber=<?= $_GET["orderNumber"]?>&role=driver&userId=<?=$deliveryAgentId?>">
                        <button class="btn btn-outline">Message</button>
                    </a>
                </div>
            </div>
            <?php endif; ?>




        </div>
    </div>

    </div>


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

    // Star rating functionality
    const starRating = document.querySelector('.star-rating');
    const ratingDescription = document.querySelector('.rating-description');
    const descriptions = {
        1: 'Poor - Very unsatisfied',
        2: 'Fair - Below expectations',
        3: 'Good - Met expectations',
        4: 'Very Good - Exceeded expectations',
        5: 'Excellent - Outstanding experience!'
    };

    if (starRating) {
        const stars = starRating.querySelectorAll('label');
        const inputs = starRating.querySelectorAll('input');

        stars.forEach((star, index) => {
            star.addEventListener('mouseenter', () => {
                const rating = 5 - index;
                highlightStars(rating);
                ratingDescription.textContent = descriptions[rating];
                ratingDescription.style.display = 'block';
            });
        });

        starRating.addEventListener('mouseleave', () => {
            const checkedInput = starRating.querySelector('input:checked');
            if (checkedInput) {
                highlightStars(parseInt(checkedInput.value));
                ratingDescription.textContent = descriptions[checkedInput.value];
            } else {
                highlightStars(0);
                ratingDescription.style.display = 'none';
            }
        });

        inputs.forEach(input => {
            input.addEventListener('change', () => {
                highlightStars(parseInt(input.value));
                ratingDescription.textContent = descriptions[input.value];
                ratingDescription.style.display = 'block';
            });
        });
    }

    function highlightStars(rating) {
        const labels = starRating.querySelectorAll('label');
        labels.forEach((label, index) => {
            if (5 - index <= rating) {
                label.classList.add('active');
            } else {
                label.classList.remove('active');
            }
        });
    }

    // Quick tags functionality
    const tagButtons = document.querySelectorAll('.tag-btn');
    const selectedTags = new Set();

    tagButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            btn.classList.toggle('active');
            const tag = btn.dataset.tag;

            if (selectedTags.has(tag)) {
                selectedTags.delete(tag);
            } else {
                selectedTags.add(tag);
            }
        });
    });

    // Character counter
    const textarea = document.getElementById('review');
    const charCount = document.getElementById('charCount');

    if (textarea) {
        textarea.addEventListener('input', () => {
            charCount.textContent = textarea.value.length;
        });
    }

    // Form submission
    const ratingForm = document.getElementById('ratingForm');
    if (ratingForm) {
        ratingForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(ratingForm);
            const rating = formData.get('rating');

            if (!rating) {
                alert('Please select a star rating');
                return;
            }

            // // Add selected tags to review
            // let review = formData.get('review') || '';
            // if (selectedTags.size > 0) {
            //     const tagsText = '\n\nTags: ' + Array.from(selectedTags).join(', ');
            //     review += tagsText;
            // }

            const data = {
                order_id: formData.get('order_id'),
                customer_id: formData.get('customer_id'),
                delivery_agent_id: formData.get('delivery_agent_id'),
                rating: parseInt(rating),
                // review: review.trim()
            };

            try {
                const response = await fetch('../../../api/customer/submit-driver-rating.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    alert('Thank you for your rating!');
                    window.location.href = '../index.php#completed';
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Error submitting rating. Please try again.');
                console.error(error);
            }
        });
    }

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