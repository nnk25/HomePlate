<?php
    session_start();

    require_once '../includes/Auth.php';
    require_once '../includes/Meal.php';
    require_once '../includes/Database.php';
    require_once '../includes/Review.php';
    require_once '../includes/Users/Chef.php';

    $db = new Database();
    $cookObj = new Chef($db);
    $cook_id = $_SESSION['user_id'];
    $mealObj = new Meal($db);
    $meals = $mealObj->getMealsByFilter(['cook_id' => $cook_id]);
    $reviewObj = new Review($db);
    $mealCategories = $mealObj->getMealCategories();
    $cookData = $cookObj->getChefById($cook_id);
    $hygiene_status = $cookData['data'][0]['hygiene_inspection_status'] ?? 'null';
    $hygiene_data = json_encode([
        'hygiene_status' => $hygiene_status
    ]);

    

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
                                    $available_days_data = $mealObj->getAvailabilityByMealId($meal_id);
                                    $imageUrl = $mealObj->getMealImageByMealId($meal_id);
                                    $rating = htmlspecialchars($meal['rating_average']);
                                    $reviewsData = $reviewObj->getReviewsByRevieweeId($meal_id);
                                    $is_active = htmlspecialchars($meal['is_active']);

                                    $available_days_string = $available_days_data['data'][0]['available_days'] ?? '';
                                    $available_days = $mealObj->getAvailableDays($available_days_string);
                                

                                    $meal_modal_data = json_encode([
                                        'meal_id' => $meal_id,
                                        'imageUrl' => $imageUrl,
                                        'name' => $name,
                                        'description' => $description,
                                        'price' => $price,
                                        'rating' => $rating,
                                        'is_active' => $is_active,
                                        'reviews' => $reviewsData['data'],
                                        'available_days' => $available_days
                                    ]);
                                    
                                    ?>
                                        
                                    <a class="view-meal-card">
                                        <div class="meal-card" meal-id="<?php echo $meal_id; ?>" meal-data = '<?php echo $meal_modal_data;?>' onclick="showChefMealModal(this)">                        
                                            <img class="meal-image" src="../uploads/meal_images/<?php echo htmlspecialchars($imageUrl); ?>" alt="<?php echo $meal['name']; ?>">
                                            
                                            <div class="meal-name-price"> 
                                                <div class="meal-name"><?php echo $name;?></div>
                                                <div class="meal-price">Rs. <?php echo number_format($price, 2);?></div>
                                            </div>
                                            <div class="meal-rating"><?php echo $rating ?> ⭐</div>
                                            <?php if ($meal['is_active'] && $hygiene_status === 'approved'): ?>
                                                <div class="meal-active">Active</div>
                                            <?php else: ?>
                                                <div class="meal-inactive">Inactive</div>
                                            <?php endif; ?>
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
            <button class="add-meal-button" hygiene-data = '<?php echo $hygiene_data; ?>'>+</button>           
        </div>
        <?php include 'meal/add_meal2.php'; ?>
        <?php include 'meal/view&edit_meal_modal.php'; ?>
        <?php include '../includes/components/footer.php'; ?>
    </div>
    <script src="/homeplate/assets/js/chef/chef-meal-modal.js"></script>
</body>
</html>

<script>
    const searchBar = document.getElementById('search-bar');

    function filterMealCards(query) {
        const cards = document.querySelectorAll('.meal-card');
        const q = query.trim().toLowerCase();

        cards.forEach(card => {
            const nameEl = card.querySelector('.meal-name');
            const name = (nameEl?.textContent || '').toLowerCase();
            const match = q.length === 0 || name.includes(q);

            card.closest('.view-meal-card').style.display = match ? '' : 'none';
        });
    }

    searchBar.addEventListener('input', function(e) {
        filterMealCards(this.value);
        
    });
</script>