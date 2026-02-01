<?php
    session_start();

    require_once '../includes/Auth.php';
    require_once '../includes/Meal.php';
    require_once '../includes/Database.php';
    require_once '../includes/Review.php';

    $cook_id = $_SESSION['user_id'];
    echo $cook_id;
    $db = new Database();
    $mealObj = new Meal($db);
    $meals = $mealObj->getMealsByFilter(['cook_id' => $cook_id]);
    $reviewObj = new Review($db);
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
                <div id="result"></div>
                <!-- <button id="search-button" class="search-button">
                     <span class="search-icon">Search</span>
                </button> -->
            </div>
    
            <div class="meals">
                <div class="meals-container">
                    <div class="meals-header">Meals</div>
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
                                    $reviewsData = $reviewObj->getReviewsByRevieweeId($cook_id);

                                    $meal_modal_data = json_encode([
                                        'meal_id' => $meal_id,
                                        'imageUrl' => $imageUrl,
                                        'name' => $name,
                                        'description' => $description,
                                        'price' => $price,
                                        'rating' => $rating,
                                        'reviews' => array_map(function($review) use ($meals) {
                                            return [
                                                'reviewer_id' => htmlspecialchars($review['reviewer_id']),
                                                'review_rating' => htmlspecialchars($review['rating']),
                                                'review_text' => htmlspecialchars($review['review_text']),
                                                'review_date' => htmlspecialchars($review['created_at'])
                                            ];
                                        }, $reviewsData['data'])

                                    ]);
                                    
                                    ?>
                                        
                                    <a class="view-meal-card">
                                        <div class="meal-card" meal-data = '<?php echo $meal_modal_data;?>' onclick="showChefMealModal(this)">                        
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
        <div class="add-meal">
            <a href="">
                <button class="add-meal-button">+</button>
            </a>
        </div>
        <?php include 'meal/view&edit_meal_modal.php'; ?>
        <?php include 'meal/add_meal2.php'; ?>
        <?php include '../includes/components/footer.php'; ?>
    </div>
</body>
</html>

<script>
    document.addEventListener('click', function(event) {
        const addMeal = document.querySelector('add-meal');
        if (event.target === addMeal) {
            addMeal.classList.add('show');
        }
    })
</script>