<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Profile Setup - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/chef/setup.css">
</head>
<body>
    <?php include '../includes/components/navbar.php'; ?>
    <div class="container">
        <div class="header">
            <h1>Chef Profile Setup</h1>
            <p>Complete your profile to start sharing your culinary creations with the world</p>
        </div>

        <div class="progress-section">
            <div class="progress-label">
                <span>Profile Completion</span>
                <span>20%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>

        <form id="chefProfileForm">
            <!-- Basic Information -->
            <div class="form-section">
                <h2 class="section-title">Basic Information</h2>
                
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                </div>

                <div class="form-group">
                    <label>Upload Profile Photo</label>
                    <div class="upload-area" onclick="document.getElementById('profilePhoto').click()">
                        <div class="upload-icon">📷</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload Photo</button>
                    </div>
                    <input type="file" id="profilePhoto" name="profilePhoto" accept="image/*" style="display: none;">
                </div>
            </div>

            <!-- Location -->
            <div class="form-section">
                <h2 class="section-title">Location</h2>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" placeholder="Enter your address" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="Enter your city" required>
                    </div>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" placeholder="Enter your state" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="postalCode">Postal Code</label>
                        <input type="text" id="postalCode" name="postalCode" placeholder="Enter postal code" required>
                    </div>
                    <div class="form-group">
                        <label for="deliveryRadius">Delivery Radius (miles)</label>
                        <input type="number" id="deliveryRadius" name="deliveryRadius" placeholder="Enter delivery radius" min="1" max="50" required>
                    </div>
                </div>
            </div>

            <!-- About You -->
            <div class="form-section">
                <h2 class="section-title">About You</h2>
                
                <div class="form-group">
                    <label for="bio">Short Bio</label>
                    <textarea id="bio" name="bio" placeholder="Tell customers about your cooking background and passion..."></textarea>
                </div>

                <div class="form-group">
                    <label for="experience">Years of Cooking Experience</label>
                    <input type="number" id="experience" name="experience" placeholder="Enter your years of experience" min="0" max="50">
                </div>

                <div class="form-group">
                    <label for="specialty">Specialty Cuisine Type(s)</label>
                    <select id="specialty" name="specialty" required>
                        <option value="">Select your specialty</option>
                        <option value="italian">Italian</option>
                        <option value="mexican">Mexican</option>
                        <option value="indian">Indian</option>
                        <option value="chinese">Chinese</option>
                        <option value="american">American</option>
                        <option value="mediterranean">Mediterranean</option>
                        <option value="thai">Thai</option>
                        <option value="french">French</option>
                        <option value="japanese">Japanese</option>
                        <option value="fusion">Fusion</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>

            <!-- Initial Menu Setup -->
            <div class="form-section">
                <h2 class="section-title">Initial Menu Setup</h2>
                
                <div class="form-group">
                    <label for="dishName">Dish Name</label>
                    <input type="text" id="dishName" name="dishName" placeholder="Enter dish name" required>
                </div>

                <div class="form-group">
                    <label>Upload Dish Photo</label>
                    <div class="upload-area" onclick="document.getElementById('dishPhoto').click()">
                        <div class="upload-icon">🍽️</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload Photo</button>
                    </div>
                    <input type="file" id="dishPhoto" name="dishPhoto" accept="image/*" style="display: none;">
                </div>

                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" placeholder="Enter price" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Describe your dish, ingredients, and what makes it special..."></textarea>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">Select category</option>
                        <option value="appetizer">Appetizer</option>
                        <option value="main-course">Main Course</option>
                        <option value="dessert">Dessert</option>
                        <option value="beverage">Beverage</option>
                        <option value="salad">Salad</option>
                        <option value="soup">Soup</option>
                        <option value="side-dish">Side Dish</option>
                    </select>
                </div>

                <button type="button" class="add-dish-btn">Add Another Dish</button>
            </div>

            <!-- Business Details -->
            <div class="form-section">
                <h2 class="section-title">Business Details <span class="optional-label">(Optional)</span></h2>
                
                <div class="form-group">
                    <label for="kitchenName">Kitchen Name</label>
                    <input type="text" id="kitchenName" name="kitchenName" placeholder="Enter kitchen name (optional)">
                </div>

                <div class="form-group">
                    <label>Upload Food License</label>
                    <div class="upload-area" onclick="document.getElementById('foodLicense').click()">
                        <div class="upload-icon">📄</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload License</button>
                    </div>
                    <input type="file" id="foodLicense" name="foodLicense" accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                </div>
            </div>

            <!-- Available Working Days/Hours -->
            <div class="form-section">
                <h2 class="section-title">Available Working Days/Hours</h2>
                
                <div class="form-group">
                    <label for="workingHours">Enter available days/hours</label>
                    <textarea id="workingHours" name="workingHours" placeholder="e.g., Monday-Friday: 9 AM - 8 PM, Saturday: 10 AM - 6 PM"></textarea>
                </div>
            </div>

            <button type="submit" class="save-button">Save and Continue</button>
        </form>
    </div>

    <script>
        // Handle form submission
        document.getElementById('chefProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Update progress
            const progressFill = document.querySelector('.progress-fill');
            const progressText = document.querySelector('.progress-label span:last-child');
            
            progressFill.style.width = '100%';
            progressText.textContent = '100%';
            
            // Show success message
            alert('Profile setup completed successfully!');
        });

        // Handle file uploads with drag and drop
        const uploadAreas = document.querySelectorAll('.upload-area');
        
        uploadAreas.forEach(area => {
            area.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });
            
            area.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });
            
            area.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    const fileInput = this.parentElement.querySelector('input[type="file"]');
                    fileInput.files = files;
                    
                    // Update upload area text
                    const uploadText = this.querySelector('.upload-text');
                    uploadText.textContent = `Selected: ${files[0].name}`;
                }
            });
        });

        // Handle add another dish button
        document.querySelector('.add-dish-btn').addEventListener('click', function() {
            alert('Add another dish functionality would be implemented here');
        });
    </script>
</body>
</html>
