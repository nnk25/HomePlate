<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate-browse</title>
    <link rel="stylesheet" href="../../assets/css/vars.css">
    <!--<link rel="stylesheet" href="../assets/css/styles3.css">-->
    <link rel="stylesheet" href="../../assets/css/browse-meals.css">
    <link rel="stylesheet" href="../../assets/css/customer/filter-panel.css">

    <style>
      
        
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            min-width: 100%;
            min-height: 100%;
            background: black;
            opacity: 0.7;
            z-index: 1;
            display: none;
        }

    </style>
</head>
<body>

    <div class="cart-overlay" onclick="toggleCartPopup()"></div>
        <?php include '../../includes/components/searchnav.php' ?>

    <div class="meal-browse-body">
   
        <div class="meal-categories">
            <div class="navigate"><img src="../../assets/img/Customer/index page/arrow-back.png" alt="navigate-left" class="navigate-icon"></div>
            <div class="category">
                <?php
                    require_once '../../includes/Category.php';
                    $category = new Category();
                    $categories = $category->getAll();
                    if(!$categories["success"]) {
                        echo "<p class='error-message'>Failed to load categories.</p>";
                    }
                    else {
                    $categories = $categories["data"];
                        foreach ($categories as $cat) {
                            echo '<div class="meal-category">
                                    <div class="meal-icon">
                                        <img src="../../uploads/categories/'.$cat['image'].'" alt="" class="meal-icon-icon">
                                    </div>
                                    <div class="category-name">
                                        <p class="category-name--">'.$cat['name'].'</p>
                                    </div>
                                </div>';
                        }
                    }
                ?>
            </div>
            <div class="navigate"><img src="../../assets/img/Customer/index page/forward-arrow.png" alt="navigate-right" class="navigate-icon"></div>
        </div>
        
        <?php include '../../includes/components/filter-panel.php'; ?>
        <div class="meal-card-body">
        
        <div class="filters">
            <div class="delivery-filter">
                <button type="button" class="delivery">Delivery</button>
                <button type="button" class="pickup">Pick up</button>
                <button class="pickup filter-trigger" onclick="showFilterPanel(this)">
                    <img src="/homeplate/assets/img/filter-icon.png" alt="">
                    Filter
                </button>
            </div>
        </div>
        <div class="notice-board">
            <div class="note">
                <div class="note-title"><p class="note-title-title">Taste Home <br>Today</p></div>
                <div class="note-subnote"><p class="note-subnote-subnote">Bringing the flavors of your best neighborhood's best home cooks, fresh and full of love.</p></div>
            </div>
            <div class="offers">
                <div class="offer-1">
                    <h3 class="offer-1-note">Flat 10% off every Friday to Sunday</h3>
                    <img src="../../assets/img/Customer/index page/discount.png" alt="Discount-image">
                </div>
                <div class="offer-2">
                    <h3 class="offer-2-note">Get 40% offer for your first 2 orders above Rs.1000</h3>
                    <button type="button" class="offer-code">Use code #34jj53lls</button>
                    <img src="../../assets/img/Customer/index page/offer-giftbox.png" alt="gift-box">
                </div>
            </div>
        </div>

        <div class="meals-feed">
            <div class="feed">
                <div class="feed-titile">
                    <h4 class="feed-title-title">Today's pick</h4>
                </div>
                <div class="meal-cards">
                    <?php
                        require_once '../../includes/Meal.php';
                        require_once '../../includes/Users/Chef.php';   

                        $filters["is_active"] = 1;
                        $filters["min_price"] = $_GET["minPrice"] ?? null;
                        $filters["max_price"] = $_GET["maxPrice"] ?? null;
                        $filters["min_rating"] = $_GET["minRating"] ?? null;
                        $filters["max_prep_time"] = $_GET["maxPrepTime"] ?? null;
                        $filters["sortBy"] = "popularity";
                        $filters["search"] = $_GET["search"] ?? "";
                        // $filters["maxDeliveryTime"] = $_GET["maxDeliveryTime"] ?? PHP_INT_MAX;
                        $mealObj = new Meal();
                        $chefObj = new Chef();
                        $meals = $mealObj->getMealsByFilter($filters);
                        // print_r($filters);
                        if(!$meals["rowCount"]) {
                            echo "<p> No meals.</p>"; return;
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
                                        <img src="../../uploads/meals/'.$meal["image"].'" alt="Meal">
                                    </div>
                                    <div class="card-description">
                                        <div class="meal-title">
                                            <h5 class="meal-title-name">'.$meal["name"].'</h5>
                                            <div class="meal-title-rating"><h5 class="meal-title-rating-rating">(<img src="../../assets/img/Customer/index page/rating-star.png" alt="star">'.$meal["rating_average"].')</h5>
                                            </div>
                                            </div>
                                            <div class="meal-description">
                                            <p class="meal-description-descriptioin">'.$meal["description"].'</p>
                                            </div>
                                            <div class="meal-title-price">Rs. '.$meal["price"].'</div>
                                            <div class="chef-profile-addmeal">
                                            <a style="text-decoration: none;" href="../../kitchen/profile.php?chef_id='.$chef["user_id"].'">
                                            <div class="chef-profile">
                                            <div class="chef-profile-profilepicture"><img src="../../assets/img/Customer/index page/chef.jpg" alt="chefs profle image"></div>
                                            <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">'.$chef["business_name"].'</h6></div>
                                            </div>
                                            </a>
                                            <div class="add-meal">
                                                <button type="button" onclick="addToCartBtn('.$meal["id"].')" class="add-meal-button"><img src="../../assets/images/icons/cart.png" class="add-cart-img"/></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>';
                        }
                    ?>
                </div>

            </div>
            <script>
                    document.addEventListener('DOMContentLoaded', () => {
                    if (localStorage.getItem('showCartPopup') === 'true') {
                            toggleCartPopup(); 
                            console.log("localsto")
                            localStorage.removeItem('showCartPopup');
                        toggleCartPopup(); 
                        console.log("localsto")
                        localStorage.removeItem('showCartPopup');
                    } 
                    });

                   function addToCartBtn(mealId) {
                        event.stopPropagation();
                        fetch('handleMealRequest.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: new URLSearchParams({
                                'add_to_cart': '1',
                                'meal_id': mealId
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if(!data.success) {
                                console.error('Error: ' + data.message);
                            }
                            // localStorage.setItem('showCartPopup', 'true');
                            // window.scrollTo({ top: 0, behavior: 'smooth' });
                            location.reload()
                            toggleCartPopup()
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                    }


                    function toggleCartPopup() {
                    const popup = document.querySelector('.cart-popup');
                    const overlay = document.querySelector('.cart-overlay');
                    // console.log(overlay)
                    popup.classList.toggle('active');
                    overlay.classList.toggle('active');
                    }
                    </script>

            <div class="feed">
                <div class="feed-titile">
                    <h4 class="feed-title-title">Today's pick</h4>
                </div>

                <div class="meal-cards">
                </div>

            </div>
        </div>
        <div class="chefs-feed">
            <div class="chefs-profiles">
                <div class="profiles-title"><h3 class="profiles-title-title">Top Chefs Near Me</h3></div>
                <div class="profiles-feed">
                    <div class="nav-profiles"></div>
                    <div class="chefs-profiles-profiles">

                        <?php
                            $chefs = $chefObj->getChefs();
                            if(!$chefs["success"]) {
                                echo "<p>Error getting chefs.</p>"; return;
                            }
                            $chefs = $chefs["data"];
                            foreach($chefs as $chef) {
                                echo '
                                <div class="chef-profile">
                                    <div class="chef-profile-image"><img src="../../assets/img/Customer/index page/chef.jpg" alt="Chef profile image"></div>
                                    <div class="chef-profile-name"><h5 class="chef-profile-name-name">'.$chef["business_name"].'</h5></div>
                                    <div class="chef-profile-rating"><img src="../../assets/img/Customer/index page/rating-star.png" alt="Star"><h6 class="chef-profile-rating-rating">'.$chef["rating_average"].' ('.$chef["ratings_count"].')</h6></div>
                                    <div class="check-chef-profile">
                                    <a href="../../kitchen/profile.php?chef_id='.$chef["user_id"].'">
                                    <button type="button" class="check-chef-profile-check"><p>See Profile</p></button></a></div>
                                </div>
                                ';
                            }
                        ?>
                   
                    </div>
                    <div class="nav-profiles"></div>
                </div>
            </div>
        </div>

        
    </div>

  
        </div>
        <?php include '../../includes/components/meal-modal.php'; ?>
      
        <?php include '../../includes/components/footer.php' ?>
    </div>
</body>
</html>