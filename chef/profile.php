<?php
    session_start();

    require_once '../includes/Auth.php';
    require_once '../includes/Database.php';
    require_once '../includes/Users/Chef.php';

    $user = Auth::isLoggedIn('chef');
    if(!$user){
        header("Location: ../login/index.php");
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $db = new Database();
    $chef = new Chef($db);

    $chefData = $chef->getChefById($user_id);
    
?>

<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../assets/css/chef/newprofile.css">
    
</head>
<body>
    <div class="main-container">
            <div class="nav-bar">
                <?php include '../includes/components/navbar.php'; ?>
            </div>
        <div class="side-bar">
            <?php include '../includes/components/chef_sidebar.php'; ?>
        </div>
        <div class="content">

            <div class="profile-cover-image-container">
                <label class="add-cover-image-label" for="add-profile-cover-image">
                    <input type="file" id="add-profile-cover-image" accept="image/*" hidden>
                    <img class="cover-image-camera-icon" src="/homeplate/assets/img/icons/camera.png">
                    <span>Add Cover Image</span>
                </label>
                <!-- <img src="../uploads/meal_images/coverImage.jpeg" alt="" class="profile-cover-image"> -->
            </div>
            
            <div class="profile-info-container">

                <div class="profile-image-container">
                    <img class="default-profile-image-icon" src="/homeplate/assets/img/icons/profileDefault.png">
                    <label class="add-profile-image-label" for="add-profile-image">
                        <input type="file" id="add-profile-image" accept="image/*" hidden>
                        <div class="profile-image-add-sign-container">
                            <img class="add-profile-image-add" src="/homeplate/assets/img/icons/plus-sign.png" alt="">
                        </div>
                    </label>
                    <!-- <img class="profile-image"  src="../uploads/meal_images/profile-image.jpg"> -->
                </div>
                <div class="profile-details">
                    <div class="username"><?php echo htmlspecialchars($chefData['data'][0]['business_name'])?></div>
                    <div class="location"><?php echo htmlspecialchars($chefData['data'][0]['kitchen_address'])?></div>
                    <div class="ratings">
                        Rating <div class="rate"><span><?php echo htmlspecialchars($chefData['data'][0]['rating_average'])?> ⭐</span></div>
                    </div>
                    <div class="bio-section">
                        <span class="bio"><?php echo htmlspecialchars($chefData['data'][0]['bio'])?></span>
                    </div>
                    <div class="edit-button">
                        <button id="edit-profile-button" class="profile-button"><img class="edit-profile-details-icon" src="/homeplate/assets/img/icons/edit_pencil.png" alt=""></button>
                    </div>
                </div>
            </div>
            
            <!-- Profile settings section -->
            <div class="profile-settings-container">
                <div class="setting-box-container">
                    <div class="setting-box">
                        <div class="set-online-status" id="set-online-status">
                            <div class="setting-title">Set Online Status</div>
                            <div class="setting-description">Choose if you want others to see when you’re online and available.</div>
                            <div class="set-online" id="set-online">
                                <label class="toggle" id="online-status">
                                    <input type="checkbox" id="onlineToggle">
                                    <span class="slider"></span>
                                </label>
                                <div class="cancel-setting" id="cancel-setting">Cancel</div>
                            </div>
                        </div>
                    </div>
                    <div class="setting-box">
                        <div class="set-daily-meal-limit">
                            <div class="setting-title">Set Meal Limit</div>
                            <div class="setting-description">Set a daily meal limit to control how many orders you accept. Once the limit is reached, 
                                your status will automatically switch to offline.
                            </div>

                        </div>
                    </div>                    
                </div>
                <div class="setting-box-container">
                    <div class="setting-box">
                        <div class="set-leadtime">
                            <div class="setting-title">Set Lead Time</div>
                            <div class="setting-description">Decide until what time you want to accept orders. Customers won’t be able to order after this time.</div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="inbox-wrapper">
            <div class="inbox-icon">
                <img src="../assets/img/icons/chat.png" alt="" class="icon">
            </div>
        </div>
        <div class="footer">
            <?php include '../includes/components/footer.php'; ?>
        </div>
    </div>
    <?php include 'edit_profile2.php'; ?>
</body>
</html>

<script>
    const edit = document.getElementById('edit-profile-button');
    const edit_page = document.getElementById('edit-profile');
    const sidebar = document.getElementById('sidebar');
    const navbar = document.getElementById('navbar');
    const save_edit = document.getElementById('save-changes');
    const set_online_status_box = document.getElementById('set-online-status');
    const set_online_status = document.getElementById('set-online');
    const cancel_setting = document.getElementById('cancel-setting');

    edit.addEventListener('click', () => {
        edit_page.classList.add('show');
        sidebar.classList.add('show');
        navbar.classList.add('show');
    });

    save_edit.addEventListener('click', () => {
        edit_page.classList.remove('show');
        sidebar.classList.remove('show');
        navbar.classList.remove('show');
    });

    set_online_status_box.addEventListener('click', () => {
        set_online_status.classList.add('show');
    });

    cancel_setting.addEventListener('click', () => {
        set_online_status.classList.remove('show');
    });

</script>