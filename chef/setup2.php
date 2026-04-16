<?php
    require_once '../includes/Auth.php';
    session_start();
    require_once '../includes/Users/Chef.php';
    require_once '../includes/Database.php';

    $firstName = $_SESSION['firstName'];
    $lastName = $_SESSION['lastName'];
    $bio = $_SESSION['bio'];
    // $experience_years = $_SESSION['experience'];

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $kitchenName = $_POST['kitchenName'];
        $addressLine1 = $_POST['addressLine1'];
        $addressLine2 = $_POST['addressLine2'];
        $address = $addressLine1 . ', ' . $addressLine2; 
        $city = $_POST['city'];
        // $postalCode = $_POST['postalCode'];
        // $delivery_radius = $_POST['deliveryRadius'];

        $db = new Database();
        $chef = new Chef();
        $cookId = $_SESSION['user_id'];
        
        $chef->createProfile($cookId, $kitchenName, $firstName, $lastName, null, $bio, null, null, $address);
        
        header('Location: profile.php');
        exit; 
    }
    
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Profile Setup - Part 2</title>
    <link rel="stylesheet" href="../assets/css/chef/setup1.css"/>
</head>
<body>
    <div class="container">
        <div class="header">
            <img class="brand-logo" src="/homeplate/assets/img/green-logo.svg">
            <p>Complete your location and kitchen details</p>
        </div>

        <form id="chefProfileForm2" action="setup2.php" method="POST">
            <!-- Location + Business Details Combined -->
            <div class="form-section">
                <h2 class="section-title">Kitchen Details</h2>

                <div class="form-group">
                    <label for="kitchenName">Kitchen Name <span class="optional-label">(Optional)</span></label>
                    <input type="text" id="kitchenName" name="kitchenName" placeholder="Enter kitchen name (optional)">
                </div>
                
                <div class="form-group">
                    <label for="addressLine1">Address</label>
                    <input type="text" id="addressLine1" name="addressLine1" placeholder="address line 1" required>
                </div>
                <div class="form-group">
                    <label for="addressLine2">Address</label>
                    <input type="text" id="addressLine2" name="addressLine2" placeholder="address line 2" required>
                </div>

                
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" placeholder="Enter your city" required>
                </div>

                <!-- <div class="form-row">
                    <div class="form-group">
                        <label for="postalCode">Postal Code</label>
                        <input type="text" id="postalCode" name="postalCode" placeholder="Enter postal code" required>
                    </div> -->
                    <!-- <div class="form-group">
                        <label for="deliveryRadius">Delivery Radius (miles)</label>
                        <input type="number" id="deliveryRadius" name="deliveryRadius" placeholder="Enter delivery radius" min="1" max="50" required>
                    </div> -->
                <!-- </div> -->

                <!-- <div class="form-group">
                    <label>Upload Food License <span class="optional-label">(Optional)</span></label>
                    <div class="upload-area" onclick="document.getElementById('foodLicense').click()">
                        <div class="upload-icon">📄</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload License</button>
                    </div>
                    <input type="file" id="foodLicense" name="foodLicense" accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                </div> -->
            </div>

            <button type="submit" class="save-button">Save and Complete</button>
        </form>
    </div>

    <script>
        // document.getElementById('chefProfileForm2').addEventListener('submit', function(e) {
        //     e.preventDefault();
        //     alert('Part 2 saved successfully! Profile setup complete!');
        // });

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