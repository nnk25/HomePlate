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
    <link rel="stylesheet" href="../assets/css/browse-meals.css"/>
    <link rel="stylesheet" href="../assets/css/customer/kitchen.css"/>
    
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
                            <span class="rating-text"><?= $chefData["rating_average"]; ?>(<?= $chefData["ratings_count"]; ?> reviews)</span>
                        </div>
                    </a>
                </div>
            </div>
            <div class="action-buttons">
                <button class="btn btn-primary">Message Chef</button>
            </div>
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
                                                <button type="button" onclick="addToCartBtn('.$meal["id"].')" class="add-meal-button"><img src="../assets/images/icons/cart.png" class="add-cart-img"/></button>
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
                        <select class="sort-dropdown">
                            <option>Newest First</option>
                            <option>Highest Rated</option>
                            <option>Lowest Rated</option>
                        </select>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <div>
                                <div class="reviewer-name">Sarah Johnson</div>
                                <div class="stars">
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                </div>
                            </div>
                            <div class="review-date">2 days ago</div>
                        </div>
                        <p class="review-text">Absolutely incredible! The tacos al pastor were authentic and flavorful. Maria's attention to detail and traditional cooking methods really shine through. Will definitely order again!</p>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <div>
                                <div class="reviewer-name">Mike Chen</div>
                                <div class="stars">
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                </div>
                            </div>
                            <div class="review-date">1 week ago</div>
                        </div>
                        <p class="review-text">The mole poblano was outstanding - complex flavors and perfectly balanced. You can taste the love and tradition in every bite. Highly recommend!</p>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <div>
                                <div class="reviewer-name">Lisa Rodriguez</div>
                                <div class="stars">
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                </div>
                            </div>
                            <div class="review-date">2 weeks ago</div>
                        </div>
                        <p class="review-text">Fresh, authentic, and delicious! The ceviche was perfectly prepared and the enchiladas verdes reminded me of my grandmother's cooking. Five stars!</p>
                    </div>
                </div>
            </div>
            
            <a href="#top"  class="scroll-to-top"><img height="30" width="30" src="../assets/images/icons/up-arrow.png"/></a>
         
    </div>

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
    </script>
</body>
</html>
