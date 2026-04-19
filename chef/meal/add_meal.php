    <?php require_once __DIR__ . '/../../config.php'; ?>
    <link rel="stylesheet" href="<?= asset_url('css/chef/meal/add_meal.css') ?>">

    <div class="add-meal-main-container">
        <form action="" class="add-meal-form" id="add-meal-form" enctype="multipart/form-data" method="POST">
            <div class="add-meal-column">
                <div class="add-meal-image input-section">
                    <label class="file-upload">
                        <input id="image-input" class="file-input" type="file" name="image" accept="image/*" hidden>
                        <span id="file-upload-placeholder" class="file-upload-placeholder">Click to upload meal image</span>
                        <img id="preview" class="preview" hidden>
                    </label>
                </div>
                <div class="add-meal-name input-section">
                    <label for="name">Meal name</label>
                    <input type="text" name="meal-name" id="name" placeholder="Meal name" required>
                </div>
                <div class="add-meal-description input-section">
                    <label for="description">Description</label>
                    <textarea name="meal-description" id="description" placeholder="Describe your meal" required></textarea>
                </div>
                <div class="add-meal-price input-section">
                    <label for="price">Price</label>
                    <input type="number" name="meal-price" id="price" placeholder="Rs. " min="0.01" step="0.01" required>
                </div>
            </div>
            <div class="add-meal-column">
                <div class="add-meal-daily-limit  input-section">
                    <label for="daily-limit">Daily Limit</label>
                    <input type="number" name="meal-daily-limit" id="daily-limit" placeholder="Daily Limit" min="1" step="1" required>
                </div>
                <!-- <div class="add-meal-prepare-start-time input-section">
                    <label for="prepare-start-time">Prepare Start Time</label>
                    <input type="time" name="meal-prepare-start-time" id="prepare-start-time" placeholder="Prepare Start Time" required>                    
                </div> -->
                <div class="meal-category input-section">
                    <label for="category">Category</label>
                    <select class="dropdown" name="meal-category" id="category">
                        <option value=""><span class="dropdown-placeholder">Select Category</span></option>
                        <?php
                        
                            foreach($mealCategories['data'] as $category) {
                                $category_id = htmlspecialchars($category['id'] ?? '');
                                $category_name = htmlspecialchars($category['name'] ?? '');
                                echo "<option value=\"$category_id\">$category_name</option>";
                            }
                        ?>
                    </select> 
                </div>
                <div class="available-days input-section">
                    <label class="form-label" for="availableDays">Available Days *</label>
                    <div class="days-grid">
                        <label class="day-option" for="monday">
                            <input id="monday" class="check-box" type="checkbox" name="available_days[]" value="Monday" checked>
                            <span class="day-label">Monday</span>
                        </label>
                        <label class="day-option" for="tuesday">
                            <input id="tuesday" class="check-box" type="checkbox" name="available_days[]" value="Tuesday" checked>
                            <span class="day-label">Tuesday</span>
                        </label>
                        <label class="day-option" for="wednesday">
                            <input id="wednesday" class="check-box" type="checkbox" name="available_days[]" value="Wednesday" checked>
                            <span class="day-label">Wednesday</span>
                        </label>
                        <label class="day-option" for="thursday">
                            <input id="thursday" class="check-box" type="checkbox" name="available_days[]" value="Thursday" checked>
                            <span class="day-label">Thursday</span>
                        </label>
                        <label class="day-option" for="friday">
                            <input id="friday" class="check-box" type="checkbox" name="available_days[]" value="Friday" checked>
                            <span class="day-label">Friday</span>
                        </label>
                        <label class="day-option" for="saturday">
                            <input id="saturday" class="check-box" type="checkbox" name="available_days[]" value="Saturday" checked>
                            <span class="day-label">Saturday</span>
                        </label>
                        <label class="day-option" for="sunday">
                            <input id="sunday" class="check-box" type="checkbox" name="available_days[]" value="Sunday" checked>
                            <span class="day-label">Sunday</span>
                        </label>
                    </div>
                </div>
                <!-- <div class="daily-limit input-section">
                    <label for="daily-limit">Daily Limit</label>
                    <input type="text" id="daily-limit" name="meal-daily-limit">
                </div> -->
                <div class="submit-meal input-section">
                    <button type="submit" class="button">Add Meal</button>
                </div>
            </div>
        </form>
    </div>



