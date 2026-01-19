<?php
    session_start();

    require_once '../includes/Auth.php';
    require_once '../includes/Meal.php';
    require_once '../includes/Database.php';

    $cook_id = $_SESSION['user_id'];
    $db = new Database();
    $mealObj = new Meal($db);
    $meals = $mealObj->getMealsByFilter(['cook_id' => $cook_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Management</title>
    <link rel="stylesheet" href="../assets/css/chef/meal/meal_management2.css">
</head>
<body>
    <?php include '../includes/components/navbar.php'?>
    <div class="main-container">
        <div class="side-bar">
            <?php include '../includes/components/chef_sidebar.php'?>
        </div>
        <div class="content">

            <div class="page-title">Meal Management</div>
            <div class="page-description">This page shows all the meals you have posted on your chef profile. From here,
                 you can easily manage your dishes by adding, editing, or removing meals that customers can order from you.
            </div>
    
            <div class="search-meals">
                <input type="text" id="search-bar" class="search-bar" placeholder="search meals">
                <button id="search-button" class="search-button">
                    <!-- <img src="../assets/images/icons/search.png" alt="search icon" class="search-icon"> -->
                     <span class="search-icon">Search</span>
                </button>
            </div>
    
            <div class="meals">
                <div class="meals-container">
                    <div class="meals-header">Meals</div>
                    <div class="add-meal">
                        <a href="meal/add_meal.php">
                            <button class="add-meal-button">+</button>
                        </a>
                    </div>
                    <div class="meal-cards">
                        <?php
                            if (empty($meals)) {
                                echo '<p class="no-meals-added">No meals added yet. Click + to create your first meal</p>';
                            } else {
                                foreach($meals['data'] as $meal) {
                                    $name = htmlspecialchars($meal['name'] ?? '');
                                    $description = htmlspecialchars($meal['description'] ?? '');
                                    $price = htmlspecialchars($meal['price'] ?? '');
                                    $category_id = htmlspecialchars($meal['category_id'] ?? '');
                                    $category = $mealObj->getCategoryByCategoryId($category_id);
                                    $meal_id = htmlspecialchars($meal['id'] ?? '');
                                    $available_days = $mealObj->getAvailableDays($meal['available_days']);
                                    $imageUrl = $mealObj->getMealImageByMealId($meal_id);
                                    $rating = htmlspecialchars($meal['rating_average']);
                            
                                    ?>
                                    <a class="view-meal-card" href="meal/view_meal.php">
                                        <div class="meal-card">                        
                                            <img class="meal-image" src="../uploads/meal_images/<?php echo htmlspecialchars($imageUrl); ?>" alt="<?php echo $meal['name']; ?>">
                                            
                                            <div class="meal-name-price"> 
                                                <div class="meal-name"><?php echo $name;?></div>
                                                <div class="meal-price">Rs. <?php echo number_format($price, 2);?></div>
                                            </div>
                                            <div class="meal-rating"><?php echo $rating ?> ⭐</div>
                                            <div class="meal-caption"><?php echo $description;?></div>
                                        </div>
                                    </a>
                                    <?php
                                }
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../includes/components/footer.php'?>
    </div>
</body>
</html>
