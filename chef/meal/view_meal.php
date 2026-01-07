<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Meal</title>
    <link rel="stylesheet" href="../../assets/css/chef/meal/view_meal.css">
</head>
<body>
    <?php include '../../includes/components/navbar.php'; ?>
    <div class="container">
        <div class="profile-info">
            <img class="profile-image" src="../../uploads/meal_images/profile-image.jpg" alt="profile image">
            <div class="username">Chef. Johna</div>
            <div class="social-media">
                <div class="social-media-link">
                    <img class="social-media-icon" src="../../assets/images/icons/whatsapp.png" alt="WhatsApp">
                    <div class="social-media-username">+94 771234567</div>
                </div>
                <div class="social-media-link">
                    <img class="social-media-icon" src="../../assets/images/icons/youtube.png" alt="YouTube">
                    <div class="social-media-username">c_john</div>
                </div>
                <div class="social-media-link">
                    <img class="social-media-icon" src="../../assets/images/icons/instagram.png" alt="instagram">
                    <div class="social-media-username">cc_john</div>
                </div>
                <div class="social-media-link">
                    <img class="social-media-icon" src="../../assets/images/icons/facebook.png" alt="facebook">
                    <div class="social-media-username">John Martin</div>
                </div>
            </div>
        </div>
        <div class="meal-info">
            <img class="meal-image" src="../../uploads/meals/Grilled-Chicken.jpg" alt="meal image">
            <div class="meal-name">Grilled Chicken</div>
            <div class="meal-caption">This is a delicious grilled chicken dish with herbs and spices.</div>
            <div class="available-days">Available Days
                <div class="days">
                    <div class="day">Mon</div>
                    <div class="day">Tue</div>
                    <div class="day">Wed</div>
                    <div class="day">Thu</div>
                    <div class="day">Fri</div>
                </div>
            </div>
            <div class="ratings">
                <div class="overall-rating rating-oneline">
                    <div class="overall-rating">Rating</div>
                    <div class="overall-rating">4.3 ⭐</div>
                </div>
                <div class="rating">
                    <div class="rating-bar">5</div>
                    <div class="rating-bar">12</div>
                    <div class="rating-bar">4</div>
                    <div class="rating-bar">2</div>
                    <div class="rating-bar">3</div>
                </div>
            </div>
            <div class="review-title">Reviews</div>
            <div class="reviews">
                <div class="review">
                    <div class="reviewer">
                        <img class="reviewer-profile-image" src="../../uploads/meal_images/profile-image.jpg">
                        <div class="review-name-date">
                            <div class="reviewer-name">Alice</div>
                            <div class="review-date">11/4/2025</div>
                        </div>
                    </div>
                    <div class="review-content">This meal was absolutely delicious!</div>
                </div>                
                <div class="review">
                    <div class="reviewer">
                        <img class="reviewer-profile-image" src="../../uploads/meal_images/profile-image.jpg">
                        <div class="review-name-date">
                            <div class="reviewer-name">Alice</div>
                            <div class="review-date">11/4/2025</div>
                        </div>
                    </div>
                    <div class="review-content">This meal was absolutely delicious!</div>
                </div>                
                <div class="review">
                    <div class="reviewer">
                        <img class="reviewer-profile-image" src="../../uploads/meal_images/profile-image.jpg">
                        <div class="review-name-date">
                            <div class="reviewer-name">Alice</div>
                            <div class="review-date">11/4/2025</div>
                        </div>
                    </div>
                    <div class="review-content">This meal was absolutely delicious!</div>
                </div>                
                <div class="review">
                    <div class="reviewer">
                        <img class="reviewer-profile-image" src="../../uploads/meal_images/profile-image.jpg">
                        <div class="review-name-date">
                            <div class="reviewer-name">Alice</div>
                            <div class="review-date">11/4/2025</div>
                        </div>
                    </div>
                    <div class="review-content">This meal was absolutely delicious!</div>
                </div>                
            </div>
        </div>
    </div>
    <?php include '../../includes/components/footer.php'; ?>
    
</body>
</html>