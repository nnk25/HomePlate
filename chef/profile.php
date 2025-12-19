<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../assets/css/chef/newprofile.css">
</head>
<body>
    <div class="header">
        <?php include '../includes/components/navbar.php'; ?>
    </div>
    <div class="main-container">
        <div class="side-bar">
            <?php include '../includes/components/chef_sidebar.php'; ?>
        </div>
        <div class="content">
        
            <div class="cover-container">
                <img class="cover-image" src="../uploads/meal_images/coverImage.jpeg">
                <img class="profile-image"  src="../uploads/meal_images/profile-image.jpg">
                <div class="profile-info">
                    <button class="profile-button">Info</button>
                    <button class="profile-button">Edit</button>
                </div>
            </div>
            <div class="profile-details">
                <div class="username">Chef. Johna</div>
                <div class="location">Colombo 6</div>
                <div class="ratings">
                    Rating <div class="rate"><span>4.3 ⭐</span></div>
                </div>
                <div class="bio-section">
                    <span class="bio">A passionate home cook who loves creating authentic meals inspired by tradition, family, and real flavors. malaka2001@gmail.com</span>
                </div>
            </div>
            <div class="meals-container">
                <div class="meals-header">Meals</div>
                <div class="meals">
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
    <?php include '../includes/components/footer.php'; ?>
</body>
</html>