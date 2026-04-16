    <?php require_once __DIR__ . '/../../config.php'; ?>
    <link rel="stylesheet" href="<?= asset_url('css/chef/meal/view&edit_meal_modal.css') ?>">
    <!-- <script src="<?= asset_url('js/chef/chef-meal-modal.js') ?>"></script> -->

    <div class="meal-modal-main-container">
        <!-- <button class="meal-modal-main-container-close-btn" onclick="closeChefMealModal()">&times;</button> -->
        <div class="meal-modal-box"> 
            <div class="column">
                <div class="meal-image-container">
                    <img  class="modal-meal-image" src="" alt="meal image">
                    <label class="change-meal-image-button" for="edit-meal-image-input">
                        <input type="file" id="edit-meal-image-input" accept="image/*" hidden>
                        <span>Change Image</span> 
                    </label>
                </div> 
                <div class="meal-name-container">
                    <span class="title">Meal Name </span>
                    <div class="meal-name-box editable-field" data-field="name" data-type="text">
                        <span class="modal-meal-name text"></span>
                        <img class="modal-edit-meal" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
                    </div>
                </div>
                <div class="meal-description-container">
                    <span class="title">Meal Description </span> 
                    <div class="meal-description-box editable-field" data-field="description" data-type="textarea">
                        <span class="modal-meal-description text">description</span>
                        <img class="modal-edit-meal" src="<?= asset_url('img/icons/edit_pencil.png') ?>">

                    </div>
                </div>
                <div class="meal-price-container">
                    <span class="title">Meal Price</span> 
                    <div class="meal-price-box editable-field" data-field="price" data-type="number">
                        <span class="price-currency">Rs</span>
                        <span class="modal-meal-price text">price</span>
                        <img class="modal-edit-meal" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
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
                <div class="meal-availability-days-container">
                    <span class="availability-title">Available on: </span>
                    <div class="available-days">
                        <label class="available-day"><input type="checkbox" class="day-checkbox" value="monday"> <span>Monday</span></label>
                        <label class="available-day"><input type="checkbox" class="day-checkbox" value="tuesday"> <span>Tuesday</span></label>
                        <label class="available-day"><input type="checkbox" class="day-checkbox" value="wednesday"> <span>Wednesday</span></label>
                        <label class="available-day"><input type="checkbox" class="day-checkbox" value="thursday"> <span>Thursday</span></label>
                        <label class="available-day"><input type="checkbox" class="day-checkbox" value="friday"> <span>Friday</span></label>
                        <label class="available-day"><input type="checkbox" class="day-checkbox" value="saturday"> <span>Saturday</span></label>
                        <label class="available-day"><input type="checkbox" class="day-checkbox" value="sunday"> <span>Sunday</span></label>
                    </div>
                </div>
                <div class="daily-limit-prepare-start-time-container">
                    <div class="meal-daily-limit-container">
                        <span class="title">Daily Limit</span>
                        <div class="meal-daily-limit-box editable-field" data-field="daily_limit" data-type="number">
                            <span class="modal-meal-daily-limit text">daily limit</span>
                            <img class="modal-edit-meal" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
                        </div>
                    </div>
                    <div class="meal-prepare-start-time-container">
                        <span class="title">Prepare Start Time</span>
                        <div class="meal-prepare-start-time-box editable-field" data-field="prepare_start_time" data-type="time">
                            <span class="modal-meal-prepare-start-time text" step="60">Prepare start time</span>
                            <img class="modal-edit-meal" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
                        </div>
                    </div>
                </div>
                <div class="meal-rating-container">
                    <span class="review-title">Reviews</span> <span class="modal-meal-rating"></span><span>⭐</span>
                </div>
                <div class="meal-reviews-container">
                    <!-- <div class="modal-meal-review-box">
                        <div class="reviewer-info">
                            <span class="reviewer-name"></span>
                            <span class="review-rating"></span>
                            <span class="review-date"></span>
                        </div>
                        <div class="review-text"></div>
                    </div> -->
                </div>
                <div class="delete-meal-container">
                    <a href="">
                        <div class="delete-meal">Delete Meal</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
