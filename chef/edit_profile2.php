<?php
    

    // require_once '../includes/Auth.php';
    // require_once '../includes/Database.php';
    // require_once '../includes/Users/Chef.php';

    // $user_id = $_SESSION['user_id'];
    // $db = new Database();
    // $chef = new Chef($db);
    // $chefData = $chef->getChefById($user_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/chef/edit_profile2.css">
    <title>Edit Profile</title>
</head>
<body>
    <div id="edit-profile" class="edit-profile-container">
        
        <form action="" method="POST">
            <div class="edit-profile-title">Edit your profile</div>
            <div class="edit-profile-description">Sharing these details help you to introduce yourself and make strong connections with customers.</div>
            <div class="edit-cover-image-profile-image">
                <div class="edit-cover-image">
                    <img class="edit-cover-image" alt="Cover Image">
                </div>
                <div class="edit-profile-image">
                    <img class="edit-profile-image" src="" alt="Profile Image">
                </div>
            </div>

            <div class="edit-profile-details">
                <div class="edit-profile-detail edit-kitchen-name">
                    <label for="kitchen_name">Kitchen Name</label>
                    <input class="edit-input-box" name="kitchen_name" id="kitchen_name" type="text" placeholder="<?php echo htmlspecialchars($chefData['data'][0]['business_name'])?>">
                </div>
                <div class="edit-profile-detail edit-bio">
                    <label for="bio">Bio</label>
                    <textarea class="edit-input-box" name="bio" rows="10" cols="30" id="bio" placeholder="<?php echo htmlspecialchars($chefData['data'][0]['bio']) ?>"></textarea>
                </div>
            </div>
            <button class="submit-button" id="save-changes" class="button" type="submit">Save Changes</button>
        </form>
    </div>
</body>
</html>