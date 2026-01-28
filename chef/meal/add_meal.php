<?php

session_start();
    require_once '../../includes/Meal.php';
    require_once '../../includes/Database.php';
    require_once '../../includes/Auth.php';

    $user = Auth::isLoggedIn('chef');
    if(!$user) {
        header("Location: ../../login/index.php");
        exit();
    }   

    $cook_id = $_SESSION['user_id'];

    $db = new Database();
    try{
        $meal = new Meal($db);
        $mealCategories = $meal->getMealCategories();
    } catch (Exception $e) {
        throw new Error("Error fetching meal categories: " . $e->getMessage());
    }
    
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $mealData = [
            'cook_id' => $_POST['cook_id'],
            'category_id' => $_POST['category'],
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'price' => $_POST['price'],
            'prep_time' => $_POST['prep_time'],
            'daily_limit' => $_POST['daily_limit'],
            'available_days' => isset($_POST['available_days']) ? $_POST['available_days'] : [],
            'photos' => $_FILES['photos']
        ];



        try{
            $meal->createMeal($mealData); 
            $mealId = $db->lastInsertId();
            $meal->setMealAvailabilityDays($mealId, $mealData['available_days']);
            $meal->addMealImages($mealId, $mealData['photos']);
            echo "<script>alert('Meal created successfully!');</script>";
            header('Location: ../meal_management2.php');
        } catch (Exception $e) {
            echo "<script>alert('Error creating meal: " . $e->getMessage() . "');</script>";
        }
    }
        
    

    //session_start();

    //if(!isset($_SESSION['chef_id'])) {
      //  header("Location: ../../login.php");
        //exit();
    //}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Meal - Chef Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/chef/meal/add.css">
</head>
<body>
    <?php
        include '../../includes/components/navbar.php';
    ?>
    <div class="container">
        <div class="header">
            <h1>Add New Meal</h1>
            <p>Create and publish a new dish to your menu</p>
        </div>

        <form class="form-card" id="addMealForm" action="" method = "POST" enctype="multipart/form-data">
            <input type="hidden" name="cook_id" value="<?php echo htmlspecialchars($cook_id); ?>">
            <!-- Left Column -->
            <div class="form-column">
                <!-- Meal Details Section -->
                <div class="form-section">
                    <div class="section-header">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h2 class="section-title">Meal Details</h2>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="dishName">
                            Dish Name *
                            <span class="tooltip">
                                <svg class="tooltip-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="tooltip-text">Choose a catchy name that describes your dish</span>
                            </span>
                        </label>
                        <input type="text" id="dishName" name="name" class="form-input" placeholder="e.g., Grandma's Chicken Tikka Masala" required>
                        <div class="error-message" id="dishNameError"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="description">
                            Description *
                            <span class="tooltip">
                                <svg class="tooltip-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="tooltip-text">Great description makes your dish more appealing to customers</span>
                            </span>
                        </label>
                        <textarea id="description" name="description" class="form-input form-textarea" placeholder="Describe your dish, ingredients, cooking style, and what makes it special..." required></textarea>
                        <div class="error-message" id="descriptionError"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="category">Category *</label>
                        <select id="category" name="category" class="form-input form-select" required>
                            <option value="">Select a category</option>
                            <?php foreach($mealCategories['data'] as $category): ?>
                                <option name="category" value="<?php echo htmlspecialchars($category['id']); ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="error-message" id="categoryError"></div>
                    </div>
                </div>

                <!-- Photos Section -->
                <div class="form-section">
                    <div class="section-header">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h2 class="section-title">Photos</h2>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="photoUpload">Upload Dish Photos *</label>
                        <div class="photo-upload" id="photoUploadContainer">
                            <svg class="upload-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <div class="upload-text">Drag and drop photos here, or click to browse</div>
                            <div class="upload-subtext">PNG, JPG up to 5MB each</div>
                            <input type="file" id="photoUpload" name="photos[]" multiple accept="image/*" style="display: none;">                            
                        </div>
                        <div class="photo-preview" id="photoPreview"></div>
                        <div class="error-message" id="photoError"></div>
                    </div>
                </div>

                <!-- Pricing Section -->
                <div class="form-section">
                    <div class="section-header">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                        <h2 class="section-title">Pricing</h2>
                    </div>

                    <div class="price-group">
                        <div class="form-group">
                            <label class="form-label" for="basePrice">Base Price *</label>
                            <div class="currency-input">
                                <span class="currency-symbol">$</span>
                                <input type="number" id="basePrice" name="price" class="form-input" placeholder="0.00" step="0.01" min="0" required>
                            </div>
                            <div class="error-message" id="basePriceError"></div>
                        </div>

                        <!-- 
                        <div class="form-group">
                            <label class="form-label" for="discountPrice">Discounted Price (Optional)</label>
                            <div class="currency-input">
                                <span class="currency-symbol">$</span>
                                <input type="number" id="discountPrice" class="form-input" placeholder="0.00" step="0.01" min="0">
                            </div>
                        </div>
                        -->
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="preparationTime">Preparation Time (minutes)*</label>
                        <input type="number" min="0" id="preparationTime" name="prep_time" class="form-input" placeholder="e.g., 30" required>
                    </div>

                </div>
            </div>

            <!-- Right Column -->
            <div class="form-column">
                <!-- Availability Section -->
                <div class="form-section">
                    <div class="section-header">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h2 class="section-title">Availability</h2>
                    </div>
                    
                    <!--
                    <div class="toggle-group">
                        <span class="toggle-label">Available for Orders</span>
                        <div class="toggle-switch active" id="availabilityToggle">
                            <div class="toggle-slider"></div>
                        </div>
                    </div>
                    -->

                    <div class="form-group">
                        <label class="form-label" for="dailyLimit">Daily Limit*</label>
                        <input type="number" min="0" id="dailyLimit" name="daily_limit" class="form-input" placeholder="e.g., 100" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="availableDays">Available Days *</label>
                        <div class="days-grid">
                            <label class="day-checkbox" for="monday">
                                <input type="checkbox" name="available_days[]" value="Monday">
                                <span class="day-label">Monday</span>
                            </label>
                            <label class="day-checkbox" for="tuesday">
                                <input type="checkbox" name="available_days[]" value="Tuesday">
                                <span class="day-label">Tuesday</span>
                            </label>
                            <label class="day-checkbox" for="wednesday">
                                <input type="checkbox" name="available_days[]" value="Wednesday">
                                <span class="day-label">Wednesday</span>
                            </label>
                            <label class="day-checkbox" for="thursday">
                                <input type="checkbox" name="available_days[]" value="Thursday">
                                <span class="day-label">Thursday</span>
                            </label>
                            <label class="day-checkbox" for="friday">
                                <input type="checkbox" name="available_days[]" value="Friday">
                                <span class="day-label">Friday</span>
                            </label>
                            <label class="day-checkbox" for="saturday">
                                <input type="checkbox" name="available_days[]" value="Saturday">
                                <span class="day-label">Saturday</span>
                            </label>
                            <label class="day-checkbox" for="sunday">
                                <input type="checkbox" name="available_days[]" value="Sunday">
                                <span class="day-label">Sunday</span>
                            </label>
                        </div>
                        <div class="error-message" id="availableDaysError"></div>
                    </div>
                    
                    <!--
                    <div class="form-group">
                        <label class="form-label" for="schedule">Special Schedule (Optional)</label>
                        <input type="text" id="schedule" class="form-input" placeholder="e.g., Weekends only, Available after 5 PM">
                    </div>
                    -->
                </div>

                <!-- Add-ons Section -->
                <!--
                <div class="form-section">
                    <div class="section-header">
                        <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <h2 class="section-title">Add-ons / Extras (Optional)</h2>
                    </div>

                    <div id="addonsList">
                        <div class="addon-item">
                            <input type="checkbox" class="addon-checkbox" checked>
                            <input type="text" class="addon-name" placeholder="Add-on name (e.g., Extra Cheese)" value="Extra Cheese">
                            <input type="number" class="addon-price" placeholder="Price" step="0.01" min="0" value="2.50">
                        </div>
                        <div class="addon-item">
                            <input type="checkbox" class="addon-checkbox" checked>
                            <input type="text" class="addon-name" placeholder="Add-on name (e.g., Spicy Sauce)" value="Spicy Sauce">
                            <input type="number" class="addon-price" placeholder="Price" step="0.01" min="0" value="1.00">
                        </div>
                    </div>

                    <button type="button" class="add-addon-btn" id="addAddonBtn">
                        + Add Another Add-on
                    </button>
                </div>
                            -->
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="button" class="btn btn-secondary">Save as Draft</button>
                <button type="submit" class="btn btn-primary">Save & Publish</button>
            </div>
        </form>
    </div>

    <script>
        // Photo upload functionality
        const photoUpload = document.getElementById('photoUploadContainer');
        const photoInput = document.getElementById('photoUpload'); 
        const photoPreview = document.getElementById('photoPreview');
        let uploadedPhotos = [];
        let coverImageIndex = 0;

        photoUploadContainer.addEventListener('click', () => photoInput.click());
        photoUploadContainer.addEventListener('dragover', (e) => {
            e.preventDefault();
            photoUploadContainer.classList.add('dragover');
        });
        photoUploadContainer.addEventListener('dragleave', () => {
            photoUploadContainer.classList.remove('dragover');
        });
        photoUploadContainer.addEventListener('drop', (e) => {
            e.preventDefault();
            photoUploadContainer.classList.remove('dragover');
            handleFiles(e.dataTransfer.files);
        });

        photoUpload.addEventListener('change', (e) => {
            handleFiles(e.target.files);
        });

        function handleFiles(files) {
            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        uploadedPhotos.push({
                            file: file,
                            url: e.target.result,
                            name: file.name
                        });
                        renderPhotoPreview();
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        function renderPhotoPreview() {
            photoPreview.innerHTML = '';
            uploadedPhotos.forEach((photo, index) => {
                const previewItem = document.createElement('div');
                previewItem.className = `preview-item ${index === coverImageIndex ? 'cover' : ''}`;
                previewItem.innerHTML = `
                    <img src="${photo.url}" alt="${photo.name}" class="preview-image">
                    <div class="preview-actions">
                        <button type="button" class="preview-btn" onclick="setCoverImage(${index})" title="Set as cover">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </button>
                        <button type="button" class="preview-btn" onclick="removePhoto(${index})" title="Remove">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                    ${index === coverImageIndex ? '<div class="cover-badge">Cover</div>' : ''}
                `;
                photoPreview.appendChild(previewItem);
            });
        }

        function setCoverImage(index) {
            coverImageIndex = index;
            renderPhotoPreview();
        }

        function removePhoto(index) {
            uploadedPhotos.splice(index, 1);
            if (coverImageIndex >= uploadedPhotos.length) {
                coverImageIndex = Math.max(0, uploadedPhotos.length - 1);
            }
            renderPhotoPreview();
        }

        // Toggle switch functionality
        const availabilityToggle = document.getElementById('availabilityToggle');
        availabilityToggle.addEventListener('click', () => {
            availabilityToggle.classList.toggle('active');
        });

        // Add-ons functionality
        const addAddonBtn = document.getElementById('addAddonBtn');
        const addonsList = document.getElementById('addonsList');

        addAddonBtn.addEventListener('click', () => {
            const addonItem = document.createElement('div');
            addonItem.className = 'addon-item';
            addonItem.innerHTML = `
                <input type="checkbox" class="addon-checkbox" checked>
                <input type="text" class="addon-name" placeholder="Add-on name">
                <input type="number" class="addon-price" placeholder="Price" step="0.01" min="0">
            `;
            addonsList.appendChild(addonItem);
        });

        // Form validation
        const form = document.getElementById('addMealForm');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            let isValid = true;
            const requiredFields = [
                { id: 'dishName', message: 'Dish name is required' },
                { id: 'description', message: 'Description is required' },
                { id: 'category', message: 'Please select a category' },
                { id: 'basePrice', message: 'Base price is required' },
                { id: 'preparationTime', message: 'Preparation time is required' },
                { id: 'dailyLimit', message: 'Daily limit is required' }
            ];

            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.querySelectorAll('.form-input').forEach(el => el.classList.remove('error'));

            // Validate required fields
            requiredFields.forEach(field => {
                const input = document.getElementById(field.id);
                const errorEl = document.getElementById(field.id + 'Error');
                
                if (!input.value.trim()) {
                    input.classList.add('error');
                    errorEl.textContent = field.message;
                    isValid = false;
                }
            });

            // Validate photos
            if (uploadedPhotos.length === 0) {
                document.getElementById('photoError').textContent = 'At least one photo is required';
                isValid = false;
            }

            // Validate available days
            const checkedDays = document.querySelectorAll('input[name="availableDays"]:checked');
            if (checkedDays.length === 0) {
                document.getElementById('availableDaysError').textContent = 'Please select at least one day';
                isValid = false;
            }

            if (isValid) {
                // Form is valid, show success message
                alert('Meal saved and published successfully!');
                // Here you would typically submit the form data to your server
            }
        });

        // Real-time validation
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('blur', () => {
                const errorEl = document.getElementById(input.id + 'Error');
                if (input.hasAttribute('required') && !input.value.trim()) {
                    input.classList.add('error');
                    if (errorEl) errorEl.textContent = `${input.previousElementSibling.textContent.replace('*', '').trim()} is required`;
                } else {
                    input.classList.remove('error');
                    if (errorEl) errorEl.textContent = '';
                }
            });
        });
    </script>
</body>
</html>
