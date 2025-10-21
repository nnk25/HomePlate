<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Profile Setup - Part 1</title>
    <link rel="stylesheet" href="../assets/css/chef/setup1.css"/>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Profile Setup</h1>
            <p>Tell us about yourself</p>
        </div>

        <form id="chefProfileForm1">
            <!-- Basic Information + About You Combined -->
            <div class="form-section">
                <h2 class="section-title">About You</h2>
                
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

            <button type="submit" class="save-button"><a href="setup2.php">Save and Continue</a></button>
        </form>
    </div>

    <script>
        document.getElementById('chefProfileForm1').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Part 1 saved successfully!');
        });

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
                    
                    const uploadText = this.querySelector('.upload-text');
                    uploadText.textContent = `Selected: ${files[0].name}`;
                }
            });
        });
    </script>
</body>
</html>