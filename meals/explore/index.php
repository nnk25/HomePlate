<!DOCTYPE html>
<?php require_once '../../includes/Auth.php'; ?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Meals - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/vars.css">
    <!--<link rel="stylesheet" href="../assets/css/styles3.css">-->
    <link rel="stylesheet" href="../../assets/css/browse-meals.css">
    <link rel="stylesheet" href="../../assets/css/customer/filter-panel.css">
    <link rel="stylesheet" href="../../assets/css/customer/meal-modal.css">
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
            <div class="navigate"><img src="../../assets/img/Customer/index page/arrow-back.png" alt="navigate-left"
                    class="navigate-icon"></div>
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
                                <a href="index.php?category='.$cat['id'].'" style="text-decoration: none; color: inherit;">
                                    <div class="meal-icon">
                                        <img src="../../uploads/categories/'.$cat['image'].'" alt="" class="meal-icon-icon">
                                    </div>
                                    <div class="category-name">
                                        <p class="category-name--">'.$cat['name'].'</p>
                                    </div>
                                </a>
                                </div>';
                        }
                    }
                ?>
            </div>
            <div class="navigate"><img src="../../assets/img/Customer/index page/forward-arrow.png" alt="navigate-right"
                    class="navigate-icon"></div>
        </div>
        <?php if(!empty($_GET["category"])): ?>
        <div style="text-align:center; width: 100vw;cursor: pointer; color: gray; font-weight: semibold"
            onclick="window.location.href=window.location.href.split('?')[0]">
            Reset filter
        </div>
        <?php endif; ?>

        <?php include '../../includes/components/filter-panel.php'; ?>
        <div class="meal-card-body">

            <div class="filters">
                <div class="delivery-filter" style="display: flex; align-items: center; gap: 10px;">
                    <!-- <button type="button" class="delivery">Delivery</button> -->
                    <!-- <button type="button" class="pickup">Pick up</button> -->
                    <button class="pickup filter-trigger" onclick="showFilterPanel(this)">
                        <img src="<?= asset_url('img/icons/filter-icon.png') ?>" alt="">
                        Filter
                    </button>
                    <?php if(!empty($_GET["minRating"]) || !empty($_GET["maxPrice"]) || !empty($_GET["minPrice"]) || !empty($_GET["sortBy"]) || !empty($_GET["search"]) || !empty($_GET["category"])): ?>
                    <a href="#" id="resetFiltersLink" class="reset-filters-link" onclick="resetFiltersKeepSearch(event)" style="margin-left:8px; font-size:14px; color:black; text-decoration:underline;">Reset Filters</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="notice-board">
                <div class="note">
                    <div class="note-title">
                        <p class="note-title-title">Taste Home <br>Today</p>
                    </div>
                    <div class="note-subnote">
                        <p class="note-subnote-subnote">Bringing the flavors of your neighborhood's best home
                            cooks, fresh and full of love.</p>
                    </div>
                    <!-- <button style="background:black;color:white;padding: 10px; border-radius: 5px;border:none; margin: 20px 4px;width: 200px; height: 60px; font-weight:semibold;font-size:16px;" onclick="window.location.href='../../kitchen/index.php'">View Chefs</button> -->
                </div>
                <div class="offers">
                    <!-- <div class="offer-1">
                        <h3 class="offer-1-note">Flat 10% off every Friday to Sunday</h3>
                        <img src="../../assets/img/Customer/index page/discount.png" alt="Discount-image">
                    </div> -->
                    <!-- <h3 class="offer-2-note">Get 40% offer for your first 2 orders above Rs.1000</h3>
                        <button type="button" class="offer-code">Use code #34jj53lls</button> -->
                    <img src="../../assets/img/icons/no-meals-default.png" alt="gift-box">
                </div>
            </div>

            <div class="meals-feed">
                <div class="feed">
                 

                    <?php
                        require_once '../../includes/Meal.php';
                        require_once '../../includes/Users/Chef.php';   
                        require_once '../../includes/Search.php';
                       
                        $filters["is_active"] = 1;
                        $filters["min_price"] = $_GET["minPrice"] ?? null;
                        $filters["category_id"] = $_GET["category"] ?? null;
                        $filters["max_price"] = $_GET["maxPrice"] ?? null;
                        $filters["min_rating"] = $_GET["minRating"] ?? null;
                        $filters["max_prep_time"] = $_GET["maxPrepTime"] ?? null;
                        $filters["sortBy"] = $_GET["sortBy"] ?? "newest";
                        $filters["search"] = $_GET["search"] ?? null;
                        $mealObj = new Meal();
                        $chefObj = new Chef();
                        $searchObj = new Search();
                        $query = ["mealsQuery" => $filters, "chefsQuery" => $filters["search"], "categoriesQuery" => $filters["search"]];
                        $results = $searchObj->searchAll($query);
                        $meals = $results["meals"] ?: [];
                        if (empty($meals)) {
                            $featuredRes = $mealObj->getFeaturedMeals();
                            if (!empty($featuredRes['success']) && !empty($featuredRes['data'])) {
                                $meals = $featuredRes['data'];
                            }
                        }
                        if(!empty($featuredRes["data"])) {
                            echo "<p style='text-align: center; margin: 60px 0;'> No results. Here are some of our featured meals instead.</p>";
                        } 

                        echo '<div class="feed-titile">';
                        $searchQuery = isset($_GET["search"]) ? htmlspecialchars($_GET["search"]) : null;
                        if(!empty($searchQuery) && !empty($featuredRes)) {
                            echo '<h4 class="feed-title-title">Featured Meals</h4>';
                        } else if(!empty($searchQuery) && !empty($meals)) {
                            echo '<h4 class="feed-title-title">Meals results for "'.$searchQuery.'"</h4>';
                        } else {
                            echo '<h4 class="feed-title-title">Our Top Meals</h4>';
                        }
                        echo '</div>';
                        
                        echo "<div class='meal-cards'>";
                        if(empty($meals)) {
                            echo "<p style='text-align: center;'> No results.</p>";
                        }
                        foreach($meals as $meal) {
                            $chef = $chefObj->getChefById($meal["cook_id"]);
                            $chef = $chef["rowCount"] ? $chef["data"][0] : null;
                            $meal["image"] = $meal["image"] ?? "default-meal.png";
                            $meal["profile_image"] = $chef["profile_image"] ?? "profile-default.png";
                            echo '
                                <div class="meal-cards-card" data-id="'.$meal["id"].'" onclick="showModal(this.getAttribute(\'data-id\'), event.target)">
                                    <div class="meal-cards-card-img">
                                        <img src="../../uploads/meal_images/'.$meal["image"].'" alt="Meal">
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
                                            <div class="chef-profile-profilepicture"><img src="../../uploads/chef/profile_images/'.$meal['profile_image'].'" alt="chefs profle image"></div>
                                            <div class="chef-profile-proflename"><h6 class="chef-profile-profilename-name">'.$chef["business_name"].'</h6></div>
                                            </div>
                                            </a>
                                            <div class="add-meal">';
                                                echo '<button type="button" onclick="addToCartBtn('.$meal["id"].', null, null, event)" class="add-meal-button"><img src="../../assets/img/icons/cart.png" class="add-cart-img"/></button>';
                                                echo '
                                            </div>
                                        </div>
                                    </div>
                                </div>';
                        }
                    ?>
                </div>

            </div>



        </div>
        <div class="meals-feed">
            <div class="feed">
                <div class="profiles-title">
                    <?php
                        if(!empty($_GET["search"])) {
                            echo '<h4 class="feed-title-title">Chefs results for "'.htmlspecialchars($_GET["search"] ?: "").'"</h4>';
                            $chefs = $results["chefs"];
                            if(empty($chefs)) {
                                echo "<p style='text-align: center;'> No results.</p>";
                            }
                            $chefs = $chefs ?: [];
                        } else {
                            echo '<h4 class="feed-title-title">Our Top Chefs</h4>';
                            $chefs = $chefObj->getChefs();
                            if(!$chefs["rowCount"]) {
                                echo "<p>No chefs.</p>"; 
                            }
                            $chefs = $chefs["data"];
                        }
                    ?>
                </div>
                <?php
                    if(!empty($chefs)) {
                        echo '
                         <div class="profiles-feed"><div class="chefs-profiles-profiles">';

                            foreach($chefs as $chef) {
                                $chef["profile_image"] = $chef["profile_image"] ?? "profile-default.png";
                                echo '
                                <div class="chef-profile">
                                    <div class="chef-profile-image"><img src="../../uploads/chef/profile_images/'.$chef['profile_image'].'" alt="Chef profile image"></div>
                                    <div class="chef-profile-name"><h5 class="chef-profile-name-name">'.$chef["business_name"].'</h5></div>
                                    <div class="chef-profile-rating"><img src="../../assets/img/Customer/index page/rating-star.png" alt="Star"><h6 class="chef-profile-rating-rating">'.$chef["rating_average"].' ('.$chef["ratings_count"].')</h6></div>
                                    <div class="check-chef-profile">
                                    <a href="../../kitchen/profile.php?chef_id='.$chef["user_id"].'">
                                    <button type="button" class="check-chef-profile-check"><p>See Profile</p></button></a></div>
                                </div>
                                ';
                            }
                    }
                ?>
            </div>
        </div>
    </div>
    </div>


    </div>


    </div>
    <?php include '../../includes/components/meal-modal.php'; ?>

    <?php include '../../includes/components/footer.php' ?>
    <script src="../../assets/js/customer-cart.js"></script>

    <script>
    function resetFiltersKeepSearch(e) {
        if (e && e.preventDefault) e.preventDefault();
        const params = new URLSearchParams(window.location.search);
        const newUrl = window.location.pathname 
        window.location.href = newUrl;
    }
    </script>

    </div>
</body>

</html>