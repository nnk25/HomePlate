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
    <div class="header">
        <?php include '../includes/components/navbar.php'; ?>
    </div>
    <div class="main-container">
        <div class="side-bar">
            <?php include '../includes/components/chef_sidebar.php'; ?>
        </div>
        <div class="content">
        
            <div class="cover-container">
                <img class="cover-image" src="../uploads/meal_images/coverImage.jpeg">
                <img class="profile-image"  src="../uploads/meal_images/profile-image.jpg">
            </div>
            <div class="profile-details">
                <div class="username"><?php echo htmlspecialchars($chefData['data'][0]['business_name'])?></div>
                <div class="location"><?php echo htmlspecialchars($chefData['data'][0]['kitchen_address'])?></div>
                <div class="edit-button">
                    <button id="edit-profile-button" class="profile-button">Edit</button>
                </div>
                <div class="ratings">
                    Rating <div class="rate"><span><?php echo htmlspecialchars($chefData['data'][0]['rating_average'])?> ⭐</span></div>
                </div>
                <div class="bio-section">
                    <span class="bio"><?php echo htmlspecialchars($chefData['data'][0]['bio'])?></span>
                </div>
            </div>
            
        </div>
    </div>
    <?php include 'edit_profile2.php'; ?>
    <?php include '../includes/components/footer.php'; ?>
</body>
</html>

<script>
    const edit = document.getElementById('edit-profile-button');
    const edit_page = document.getElementById('edit-profile');
    const sidebar = document.getElementById('sidebar');
    const save_edit = document.getElementById('save-changes');

    edit.addEventListener('click', () => {
        edit_page.classList.add('show');
        sidebar.classList.add('show');
    });

    save_edit.addEventListener('click', () => {
        edit_page.classList.remove('show');
        sidebar.classList.remove('show');
    });

</script>