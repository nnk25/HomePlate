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
                <input type="text" class="search-bar" placeholder="search meals">
                <button class="search-button">
                    <!-- <img src="../assets/images/icons/search.png" alt="search icon" class="search-icon"> -->
                     <span class="search-icon">Search</span>
                </button>
            </div>
    
            <div class="meals">
                <div class="meals-container">
                    <div class="meals-header">Meals</div>
                    <div class="meal-cards">
                        <div class="meal-card">                        
                            <img class="meal-image" src="../uploads/meals/Grilled-Chicken.jpg" alt="meal image">
                            
                            <div class="meal-name-price"> 
                                <div class="meal-name">Grilled Chicken</div>
                                <div class="meal-price">Rs 450</div>
                            </div>
                            <div class="meal-rating">3.4 ⭐</div>
                            <div class="meal-caption">Well sesoned grilled chicken.</div>
                        </div>
                        <div class="meal-card">                        
                            <img class="meal-image" src="../uploads/meals/Grilled-Chicken.jpg" alt="meal image">
                            
                            <div class="meal-name-price">
                                <a href="meal/view_meal.php"><div class="meal-name">Grilled Chicken</div></a>
                                <div class="meal-price">Rs 450</div>
                            </div>
                            <div class="meal-rating">3.4 ⭐</div>
                            <div class="meal-caption">Well sesoned grilled chicken.</div>
                        </div>
                        <div class="meal-card">                        
                            <img class="meal-image" src="../uploads/meals/Grilled-Chicken.jpg" alt="meal image">
                            
                            <div class="meal-name-price">
                                <div class="meal-name">Grilled Chicken</div>
                                <div class="meal-price">Rs 450</div>
                            </div>
                            <div class="meal-rating">3.4 ⭐</div>
                            <div class="meal-caption">Well sesoned grilled chicken.</div>
                        </div>
                        <div class="meal-card">                        
                            <img class="meal-image" src="../uploads/meals/Grilled-Chicken.jpg" alt="meal image">
                            
                            <div class="meal-name-price">
                                <div class="meal-name">Grilled Chicken</div>
                                <div class="meal-price">Rs 450</div>
                            </div>
                            <div class="meal-rating">3.4 ⭐</div>
                            <div class="meal-caption">Well sesoned grilled chicken.</div>
                        </div>
                        <div class="meal-card">                        
                            <img class="meal-image" src="../uploads/meals/Grilled-Chicken.jpg" alt="meal image">
                            
                            <div class="meal-name-price">
                                <div class="meal-name">Grilled Chicken</div>
                                <div class="meal-price">Rs 450</div>
                            </div>
                            <div class="meal-rating">3.4 ⭐</div>
                            <div class="meal-caption">Well sesoned grilled chicken.</div>
                        </div>
                        <div class="meal-card">                        
                            <img class="meal-image" src="../uploads/meals/Grilled-Chicken.jpg" alt="meal image">
                            
                            <div class="meal-name-price">
                                <div class="meal-name">Grilled Chicken</div>
                                <div class="meal-price">Rs 450</div>
                            </div>
                            <div class="meal-rating">3.4 ⭐</div>
                            <div class="meal-caption">Well sesoned grilled chicken.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include '../includes/components/footer.php'?>
    </div>
</body>
</html>