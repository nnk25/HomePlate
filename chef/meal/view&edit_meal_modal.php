<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/homeplate/assets/css/chef/meal/view&edit_meal_modal.css">
    <script src="/homeplate/assets/js/chef/chef-meal-modal.js"></script>
</head>
<body>
    <div class="meal-modal-main-container">
        <button class="meal-modal-main-container-close-btn" onclick="closeChefMealModal()">&times;</button>
        <div class="meal-modal-box">
            <div class="column">
                <div class="meal-image-container">
                    <img  class="modal-meal-image" src="/homeplate/uploads/meals/grilled-salmon.jpg" alt="meal image">
                </div>
                <div class="meal-name-container">
                    <span class="title">Meal Name </span>
                    <div class="meal-name-box editable-field" data-field="name" data-type="text">
                        <span class="modal-meal-name text"></span>
                        <img class="modal-edit-meal" src="/homeplate/assets/images/icons/pencil.png">
                    </div>
                </div>
                <div class="meal-description-container">
                    <span class="title">Meal Description </span> 
                    <div class="meal-description-box editable-field" data-field="description" data-type="textarea">
                        <span class="modal-meal-description text">description</span>
                        <img class="modal-edit-meal" src="/homeplate/assets/images/icons/pencil.png">

                    </div>
                </div>
                <div class="meal-price-container">
                    <span class="title">Meal Price</span> 
                    <div class="meal-price-box editable-field" data-field="price" data-type="number">
                        <span class="price-currency">Rs</span>
                        <span class="modal-meal-price text">price</span>
                        <img class="modal-edit-meal" src="/homeplate/assets/images/icons/pencil.png">
                    </div>
                </div>
            </div>
            <div class="column">
                <div class="online-offline-toggle">
                    <span class="title">Meal Status</span>
                    <label class="toggle">
                        <input type="checkbox" id="onlineToggle">
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="meal-rating-container">
                    <span class="title">Reviews</span> <span class="modal-meal-rating"></span><span>⭐</span>
                </div>
                <div class="meal-reviews-container">
                    <div class="modal-meal-review-box"></div>
                    <div class="modal-meal-review-box"></div>
                </div>
                <div class="delete-meal-container">
                    <a href="delete_meal.php">
                        <div class="delete-meal"></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>