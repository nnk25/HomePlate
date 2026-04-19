<?php
    require_once '../includes/Auth.php';
    require_once '../includes/Meal.php';
    require_once '../includes/Users/Chef.php';
    require_once '../includes/Database.php';

    $db = new Database();
    $cookId = $_SESSION['user_id'] ?? null;

    // Determine current step (default to step 1)
    $step = $_SESSION['setup_step'] ?? 1;

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if($step === 1){
            // Step 1: Save chef info to session and move to step 2
            $_SESSION['firstName'] = $_POST['firstName'] ?? '';
            $_SESSION['lastName'] = $_POST['lastName'] ?? '';
            $_SESSION['bio'] = $_POST['bio'] ?? '';
            $_SESSION['setup_step'] = 2;
            header('Location: setup.php');
            exit;
        } elseif($step === 2){
            // Step 2: Create chef profile in database
            $firstName = $_SESSION['firstName'];
            $lastName = $_SESSION['lastName'];
            $bio = $_SESSION['bio'];
            
            $kitchenName = $_POST['kitchenName'];
            $addressLine1 = $_POST['addressLine1'];
            $addressLine2 = $_POST['addressLine2'];
            $city = $_POST['city'];
            $address = $addressLine1 . ', ' . $addressLine2 . ', ' . $city; 

            $chef = new Chef();
            $chef->createProfile($cookId, $kitchenName, $firstName, $lastName, null, $bio, null, null, $address);
            $user = new User();
            $user->setIsSetupComplete($cookId);

            
            // Clear setup progress
            unset($_SESSION['setup_step']);
            
            header('Location: profile.php');
            exit;
        }
    }

    try{
        $meals = new Meal($db);
        $mealCategories = $meals->getMealCategories();
    } catch (Exception $e){
        throw new Error('Error fetching meal categories: ' . $e->getMessage());
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Profile Setup</title>
    <link rel="stylesheet" href="../assets/css/chef/setup.css"/>
</head>
<body>
    <div class="container">
        <div class="header">
            <img class="brand-logo" src="/homeplate/assets/img/green-logo.svg">
            <?php if($step === 1): ?>
                <p>Tell us about yourself</p>
            <?php else: ?>
                <p>Complete your location and kitchen details</p>
            <?php endif; ?>
        </div>

        <form id="chefProfileForm" action="setup.php" method="POST">
            <?php if($step === 1): ?>
                <!-- Step 1: Chef Info -->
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

                    <div class="form-group">
                        <label for="bio">Bio</label>
                        <textarea id="bio" name="bio" placeholder="Tell customers about your cooking background and passion..."></textarea>
                    </div>
                </div>

                <button type="submit" class="save-button">Save and Continue</button>

            <?php elseif($step === 2): ?>
                <!-- Step 2: Kitchen Info -->
                <div class="form-section">
                    <h2 class="section-title">Kitchen Details</h2>

                    <div class="form-group">
                        <label for="kitchenName">Kitchen Name</span></label>
                        <input type="text" id="kitchenName" name="kitchenName" placeholder="Enter kitchen name" required>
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
                </div>

                <button type="submit" class="save-button">Save and Complete</button>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>