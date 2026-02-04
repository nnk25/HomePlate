<?php session_start(); 
    if (!isset($_SESSION['user_id'])) {
        header('Location: /login.php');
        exit();
    }
    if(empty($_GET['chef_id'])) {
        header('Location: ../index.php');
        exit();
    }

    $chefId = intval($_GET['chef_id']);
    require_once '../includes/Users/Chef.php';
    $chefObj = new Chef();
    $chefData = $chefObj->getChefById($chefId);
    if (empty($chefData["data"])) {
        header('Location: ../index.php');
        exit();
    }
    $chefData = $chefData["data"][0];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef <?= $chefData["first_name"]." ".$chefData["last_name"] ?> - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/browse-meals.css" />
    <link rel="stylesheet" href="../assets/css/customer/kitchen.css" />
</head>

<body>
    <?php include '../includes/components/searchnav.php'; ?>
    <div class="chef-header">
        <div class="container">
            <div class="chef-info">
                <img src="../assets/img/avatar.png" alt="" class="chef-avatar">
                <div class="chef-details">
                    <h1><?= $chefData["business_name"]; ?></h1>
                    <p class="chef-tagline"><?= $chefData["bio"]; ?></p>
                    <div class="chef-location">
                        <span>📍</span>
                        <span><?= $chefData["kitchen_address"]; ?></span>
                    </div>
                    <a href="#reviews-header">
                        <div class="rating-section">
                            <div class="stars">
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                                <span class="star">★</span>
                            </div>
                            <span
                                class="rating-text"><?= $chefData["rating_average"]; ?>(<?= $chefData["ratings_count"]; ?>
                                reviews)</span>
                        </div>
                    </a>
                </div>
            </div>
            <!-- <div class="action-buttons">
                <button class="btn btn-primary">Message Chef</button>
            </div> -->
        </div>
    </div>

    <div class="container">
        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-number"><?= $chefData["total_orders"]; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <a href="#reviews-header">
                    <div class="stat-number"><?= $chefData["rating_average"]; ?></div>
                    <div class="stat-label">Average Rating</div>
                </a>
            </div>

            <div class="stat-card">
                <div class="stat-number"><?php
                    $since = new DateTime($chefData["created_at"]);
                    echo $since->format('M Y');
                ?></div>
                <div class="stat-label">Since</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Left Column -->
            <!-- Meals Gallery -->
            <div class="content-section">
                <h2 class="section-title">Meals Gallery</h2>

                <div class="filter-tabs">
                    <div class="filter-tab active">All</div>
                    <div class="filter-tab">Popular</div>
                    <div class="filter-tab">New</div>
                    <div class="filter-tab">Vegetarian</div>
                    <div class="filter-tab">Spicy</div>
                </div>

                <div class="meals-grid">
                    <?php
                        require_once '../includes/Meal.php';
                        require_once '../includes/Users/Chef.php';   

                        $filters["is_active"] = 1;
                        $filters["min_price"] = $_GET["minPrice"] ?? 0;
                        $filters["max_price"] = $_GET["maxPrice"] ?? 10000000000;
                        $filters["min_rating"] = $_GET["minRating"] ?? 0;
                        $filters["sortBy"] = "popularity";
                        $filters["search"] = $_GET["search"] ?? "";
                        // $filters["maxDeliveryTime"] = $_GET["maxDeliveryTime"] ?? PHP_INT_MAX;
                        $mealObj = new Meal();
                        $chefObj = new Chef();
                        $meals = $mealObj->getMealsByFilter($filters);
                        // print_r($filters);
                        if(!$meals["success"]) {
                            echo "<p> Error getting meals.</p>"; return;
                        }
                        $meals = $meals["data"];
                        foreach($meals as $meal) {
                            $mealPImg =  $mealObj->getPrimaryImage($meal["id"]);
                            $chef = $chefObj->getChefById($meal["cook_id"]);
                            $chef = $chef["success"] ? $chef["data"][0] : null;
                            $meal["image"] = isset($mealPImg["rowCount"]) && $mealPImg["rowCount"] > 0 ? $mealPImg["data"][0]["image_url"] : "default-meal.png";
                            echo '
                                <div class="meal-cards-card" data-id="'.$meal["id"].'" onclick="showModal(this.getAttribute(\'data-id\'), event.target)">
                                    <div class="meal-cards-card-img">
                                        <img src="../uploads/meals/'.$meal["image"].'" alt="Meal">
                                    </div>
                                    <div class="card-description">
                                        <div class="meal-title">
                                            <h5 class="meal-title-name">'.$meal["name"].'</h5>
                                            <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../assets/img/Customer/index page/rating-star.png" alt="star">'.$meal["rating_average"].')</h5>
                                            </div>
                                            </div>
                                            <div class="meal-description">
                                            <p class="meal-description-descriptioin">'.$meal["description"].'</p>
                                            </div>
                                            <div class="meal-title-price">Rs. '.$meal["price"].'</div>
                                            <div class="chef-profile-addmeal">
                                            <a style="text-decoration: none;" href="../kitchen/profile.php?chef_id='.$chef["user_id"].'">
                                            <div class="chef-profile">
                                            <div class="chef-profile-profilepicture"><img src="../assets/img/Customer/index page/chef.jpg" alt="chefs profle image"></div>
                                            <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">'.$chef["business_name"].'</h6></div>
                                            </div>
                                            </a>
                                            <div class="add-meal">
                                                <button type="button" onclick="addToCartBtn('.$meal["id"].')" class="add-meal-button"><img src="../assets/img/icons/cart.png" class="add-cart-img"/></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>';
                        }
                    ?>
                </div>
            </div>

            <!-- Ratings & Reviews -->
            <div class="content-section">
                <div class="reviews-header" id="reviews-header">
                    <h2 class="section-title"> Ratings & Reviews</h2>
                    <select class="sort-dropdown" onchange="handleRateFilterChange(this)">
                        <?php
                            $currentSort = $_GET["sortBy"] ?? "newest";
                            $optionList = [
                                "newest" => "Newest First",
                                "rating_desc" => "Highest Rated",
                                "rating_asc" => "Lowest Rated"
                            ];
                            foreach($optionList as $value => $label) {
                                $selected = $currentSort === $value ? "selected" : "";
                                echo "<option value='{$value}' {$selected}>{$label}</option>";
                            }
                        ?>
             
                    </select>
                </div>

                <?php
                        require_once '../includes/Rate.php';
                        $rateObj = new Rating();
                        $filters = [];
                        $filters["reviewee_id"] = $chefId;
                        $filters["reviewee_type"] = "cook";
                        $filters["with_text"] = true;
                        $filters["sort_by"] = $_GET["sortBy"] ?? "newest";
                        $results = $rateObj->getRatingsByFilter($filters);
                        require_once '../includes/Users/User.php';
                        $userObj = new User();
                        if(!$results["rowCount"]) {
                            echo "<p style='text-align:center;'>No reviews yet.</p>";
                        } else {
                            forEach($results["data"] as $rating) {
                                $userData = $userObj->getById($rating["reviewer_id"]);
                                if(!$userData["success"] || !$userData["rowCount"]) {
                                    continue;
                                }
                                $userData = $userData["data"][0];
                                $dateObj = new DateTime($rating["created_at"]);
                                $now = new DateTime();
                                $interval = $now->diff($dateObj);
                                $weeksElapsed = floor($interval->d/7);
                                $interval->d -= $weeksElapsed * 7;
                                $keyList = array("y" => "year", "m" => "month", "d" => "day", "h" => "hour", "i" => "minute", "s" => "second");
                                foreach($keyList as $key=>$val) {
                                    if($interval->$key > 0) {
                                        $timeAgo = $interval->$key . " " . ($interval->$key > 1 ? $keyList[$key]."s" : $keyList[$key]) . " ago";
                                        break;
                                    }
                                }
                                echo "             
                    <div class='review-item'>
                        <div class='review-header'>
                            <div>
                                <div class='reviewer-name'>{$userData['username']}</div>
                                <div class='stars'>";
                                for($i = 0; $i < intval($rating["rating"]); $i++) {
                                    echo "<span class='star'>★</span>";
                                }
                                echo "
                                </div>
                            </div>
                            <div class='review-date'>{$timeAgo}</div>
                        </div>
                        <p class='review-text'>{$rating["review_text"]}</p>
                    </div>
                                ";
                            }
                        }
                    ?>


            </div>
        </div>

        <a href="#top" class="scroll-to-top"><img height="30" width="30"
                src="../assets/img/icons/up-arrow.png" /></a>

    </div>
    <?php include '../includes/components/meal-modal.php'; ?>

    <script>
    // Filter tabs functionality
    document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            this.textContent = 'Added!';
            this.style.background = '#2a8f37';
            setTimeout(() => {
                this.textContent = 'Add to Cart';
                this.style.background = '#3BB44A';
            }, 2000);
        });
    });

    // Message Chef functionality
    document.querySelector('.btn-primary').addEventListener('click', function() {
        alert('Opening chat with Chef Maria Rodriguez...');
    });

    // Follow functionality
    document.querySelector('.btn-secondary').addEventListener('click', function() {
        if (this.textContent.includes('Follow')) {
            this.innerHTML = '✓ Following';
            this.style.background = '#3BB44A';
            this.style.color = 'white';
        } else {
            this.innerHTML = '❤️ Follow';
            this.style.background = 'white';
            this.style.color = '#3BB44A';
        }
    });


    function handleRateFilterChange(selectElement) {
        const selectedValue = selectElement.value;
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('sortBy', selectedValue);
        window.location.search = urlParams.toString();
    }
    </script>
</body>

</html>