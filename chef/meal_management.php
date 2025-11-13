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
    <title>Chef's Meal Management</title>
    <link rel="stylesheet" href="../assets/css/chef/meal/meal_management.css">
</head>
<body>
    <?php include '../includes/components/navbar.php'; ?>
    <div class="container">
       <?php include '../includes/components/chef_sidebar.php'; ?>
        <!-- Header -->
         <div class="content-body">
         <header class="header">
            <h1>Meal Management</h1>
            <p class="subtitle">Manage your homemade meals</p>
        </header>

        <div class="searchbar-add">
            <div class="search-bar-container">
                <form action="search_results.php" method="GET" class="search-form">
                    <input 
                        type="text" 
                        name="query" 
                        class="search-input" 
                        placeholder="Search your meals..." 
                    >
                    <button type="submit" class="search-button">Search...</button>
                </form>
            </div>
        
    
            <!-- Create Meal Button -->
            <div class="create-meal-button-container">
                <a href="meal/add_meal.php">
                    <button class="btn btn-primary btn-create">+ Add New Meal</button>
                </a>
            </div>
        </div>


        <!-- Meals List -->
        <section class="meals-section">
            <h2>Your Meals</h2>
            <div class="meals-list">
                <?php

                if (empty($meals)) {
                    echo '<p class="no-meals">No meals added yet. Click "Add New Meal" to create your first meal!</p>';
                } else {
                    foreach ($meals['data'] as $meal) {
                        //$images = $mealObj->getPrimaryImage($meal['id'] ?? []);
                        //$imageUrl = $images[0]['image_url'];
                        $name = htmlspecialchars($meal['name'] ?? '');
                        $description = htmlspecialchars($meal['description'] ?? '');
                        $price = htmlspecialchars($meal['price'] ?? '');
                        $category_id = htmlspecialchars($meal['category_id'] ?? '');
                        $category = $mealObj->getCategoryByCategoryId($category_id);
                        $mealId = htmlspecialchars($meal['id'] ?? '');
                        //$mealStatus = $meal['is_active'] ? 'active' : 'inactive';
                        $availableDays = $mealObj->getAvailableDays($meal['available_days']);
                        $imageUrl = $mealObj->getMealImageByMealId($meal['id']);
                    
                        ?>
                        <div class="meal-row <?php echo $statusClass; ?>">
                            <div class="meal-info">
                                <h3><?php echo $name; ?></h3>
                                <p class="meal-category"><?php echo $category; ?></p>
                                <p class="meal-description"><?php echo $description; ?> <br><br></p>
                                <div class="available-days">
                                    <p class="meal-available-string">Available:</p>
                                    <p>
                                        <?php
                                            foreach ($availableDays as $day) {
                                                echo ucfirst($day) . ' '; // Output: Monday, Sunday
                                            }
                                        ?>
                                    </p>
                                </div>
                            </div>

                            <div class="meal-image">
                                <img src="../uploads/meal_images/<?php echo htmlspecialchars($imageUrl); ?>" alt = "<?php echo $meal['name']; ?>">
                            </div>

                            <div class="meal-details">
                                <span class="meal-price">Rs. <?php echo number_format($price, 2); ?></span>
                            </div>

                            <div class="meal-actions">
                                <a href="meal/edit_meal.php?id=<?php echo $mealId; ?>" class="btn btn-edit">Edit</a>
                                <a href="#" class="btn btn-danger" onclick="confirmDelete(<?php echo $meal['id']; ?>)">Delete</a>
                                <!--<a href="#" class="btn btn-view">View</a>-->
                                <!-- Added slider toggle below buttons -->
                                 <!--
                                <div class="toggle-container">
                                    <label class="toggle-switch">
                                       <input type="checkbox" class="toggle-input" <?php echo $meal['is_active'] ? 'checked' : ''; ?> onchange="toggleMeal(<?php echo $meal['id']; ?>, this)">
                                        <span class="slider"></span>
                                    </label>
                                </div>-->
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </section>
    </div>

    
    
</div>

<script>
    function toggleForm() {
        const formSection = document.getElementById('formSection');
        formSection.style.display = formSection.style.display === 'none' ? 'block' : 'none';
    }
    
    function toggleMeal(mealId, checkbox) {
        window.location.href = 'handlers/toggle-meal.php?id=' + mealId;
    }
    
    function confirmDelete(mealId){
        if(confirm("Are you sure? This action cannot be undone.")){
            window.location.href = 'meal/delete_meal.php?id=' + mealId;
        }
    }
    
    </script>
    <?php include '../includes/components/footer.php' ?>
</body>
</html>
