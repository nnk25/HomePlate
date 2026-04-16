<?php
    require_once '../includes/Auth.php';
    session_start();
    require_once '../includes/Meal.php';
    require_once '../includes/Database.php';

    $db = new Database();
    $cookId = $_SESSION['user_id'] ?? null;

    try{
        $meals = new Meal($db);
        $mealCategories = $meals->getMealCategories();
    } catch (Exception $e){
        throw new Error('Error fetching meal categories: ' . $e->getMessage());
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $_SESSION['firstName'] = $_POST['firstName'] ?? '';
        $_SESSION['lastName'] = $_POST['lastName'] ?? '';
        $_SESSION['bio'] = $_POST['bio'] ?? '';
        // $_SESSION['experience'] = $_POST['experience'] ?? '';

        header('Location: setup2.php');
        exit;

        // echo $_SESSION['firstName'];
        // echo $_SESSION['lastName'];
        // echo $_SESSION['bio'];
        // echo $_SESSION['experience'];
    }

?>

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
            <img class="brand-logo" src="/homeplate/assets/img/green-logo.svg">
            <p>Tell us about yourself</p>
        </div>

        <form id="chefProfileForm1" action="setup1.php" method="POST">
            <!-- Basic Information + About You Combined -->
            <div class="form-section">
                <h2 class="section-title">About You</h2>
                
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="firstName" placeholder="Enter your first name" required>
                </div>
                <div class="form-group">
                    <label for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="lastName" placeholder="Enter your last name">
                </div>

                <!-- <div class="form-group">
                    <label>Upload Profile Photo</label>
                    <div class="upload-area" onclick="document.getElementById('profilePhoto').click()">
                        <div class="upload-icon">📷</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload Photo</button>
                    </div>
                    <input type="file" id="profilePhoto" name="profilePhoto" accept="image/*" style="display: none;">
                </div> -->

                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" placeholder="Tell customers about your cooking background and passion..."></textarea>
                </div>

                <!-- <div class="form-group">
                    <label for="experience">Years of Cooking Experience</label>
                    <input type="number" id="experience" name="experience" placeholder="Enter your years of experience" min="0" max="50">
                </div> -->

                <!-- <div class="form-group">
                    <label for="specialty">Specialty Cuisine Type(s)</label>
                    <select id="specialty" name="specialty" required>
                        <option value="">Select your specialty</option>
                        <?php foreach($mealCategories['data'] as $category):?>
                            <option value="<?php echo htmlspecialchars($category['id']); ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div> -->
            </div>

            <button type="submit" class="save-button"><a>Save and Continue</a></button>
        </form>
    </div>

    <script>
        // document.getElementById('chefProfileForm1').addEventListener('submit', function(e) {
        //     e.preventDefault();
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