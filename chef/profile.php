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
    
    $cook_id = $_SESSION['user_id'];
    $db = new Database();
    $chef = new Chef();

    $chefData = $chef->getChefById($cook_id);

    $profile_data = json_encode([
        'cook_id' => $cook_id

    ]);

    $profileImageFile = $chefData['data'][0]['profile_image'] ?? '';
    $profileImageUrl = $profileImageFile
        ? "/homeplate/uploads/chef/profile_images/" . rawurlencode($profileImageFile)
        : "/homeplate/assets/img/icons/profileDefault.png";
    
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

            <div cook_id = "<?php echo $cook_id; ?>" class="profile-cover-image-container">
                <label class="add-cover-image-label" for="add-profile-cover-image">
                    <input type="file" id="add-profile-cover-image" accept="image/*" hidden>
                    <img class="cover-image-camera-icon" src="/homeplate/assets/img/icons/camera.png">
                    <span>Add Cover Image</span>
                </label>
                <!-- <img src="../uploads/meal_images/coverImage.jpeg" alt="" class="profile-cover-image"> -->
                <div class="online-offline-toggle">
                    <span class="online-status-text <?php echo ((int)$chefData['data'][0]['is_online'] === 1) ? 'online' : 'offline'; ?>"><?php echo ((int)$chefData['data'][0]['is_online'] === 1) ? 'Online' : 'Offline'; ?></span>
                    <label class="toggle">
                        <input type="checkbox" id="onlineToggle" <?php echo ((int)$chefData['data'][0]['is_online'] === 1) ? 'checked' : ''; ?>>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            
            <div profile-data="<?php echo htmlspecialchars($profile_data, ENT_QUOTES, 'UTF-8');?>" class="profile-info-container">

                <div class="profile-image-container">
                    <img class="default-profile-image-icon" src="<?php echo htmlspecialchars($profileImageUrl); ?>">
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
            
            <div class="hygiene-report-upload">
                <div class="hygiene-report-status-upload">
                    <div class="hygiene-report-status">
                        <span class="hygiene-status">Hygiene Inspection Status: </span>
                        <span class="status-status <?php echo htmlspecialchars($chefData['data'][0]['hygiene_inspection_status'])?>">
                            <?php if (!$chefData['data'][0]['hygiene_inspection_status']): ?>
                                <span class="hygiene-report-status-not-submitted">Not Submitted</span>
                            <?php else: ?>
                                <?php echo htmlspecialchars(ucfirst($chefData['data'][0]['hygiene_inspection_status'])); ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="about-hygiene-report">
                        <span class="about-hygiene-report-text">Hygiene inspection is conducted by the health department to ensure food safety and sanitation standards are met. Uploading a hygiene report is mandatory to maintain your profile and assure customers of your commitment to food safety.</span>
                    </div>
                    <div class="view-upload-hygiene-report">
                        <div class="view-reupload-hygiene-report">
                            <?php if ($chefData['data'][0]['hygiene_certificate'] && $chefData['data'][0]['hygiene_inspection_status'] !== '' && $chefData['data'][0]['hygiene_inspection_status'] !== 'rejected'): ?>
                                <a class="view-hygiene-report-view" href="/homeplate/uploads/chef/hygiene_reports/<?php echo rawurlencode($chefData['data'][0]['hygiene_certificate']); ?>" target="_blank">View Hygiene Report</a>
                            <?php elseif ($chefData['data'][0]['hygiene_inspection_status'] === 'rejected'): ?>
                                <span class="hygiene-report-status-description hygiene-report-rejected">Hygiene report rejected. Please reupload.</span>
                            <?php else: ?>
                                <span class="hygiene-report-status-description no-hygiene-report">No Hygiene Report Uploaded</span>
                            <?php endif; ?>
                            <div class="reupload-hygiene-report">
                                <?php if($chefData['data'][0]['hygiene_inspection_status'] === 'pending' || $chefData['data'][0]['hygiene_inspection_status'] === 'expired'): ?>
                                    <label for="hygiene-report-reupload">
                                        <input type="file" id="hygiene-report-reupload" accept=".pdf" hidden>
                                        <div class="reupload-hygiene"><img class="reupload-hygiene-icon" src="../assets/img/icons/plus-sign.png" alt="Reupload"></div>
                                    </label>
                                <?php endif; ?>
                                    
                            </div>
                        </div>
                        <?php if($chefData['data'][0]['hygiene_inspection_status'] === '' || $chefData['data'][0]['hygiene_inspection_status'] === 'rejected'): ?>
                            <label for="hygiene-report-upload">
                                <input type="file" id="hygiene-report-upload" accept=".pdf" hidden>
                                <span class="upload-hygiene">Upload Hygiene Report</span>
                            </label>
                        <?php endif; ?>

                    </div>
                </div>                
            </div>
            
        </div>
        <div class="inbox-wrapper">
            <a href="../messages/index.php">
                <div class="inbox-icon">
                    <img src="../assets/img/icons/chat.png" alt="" class="icon">
                </div>
            </a>
        </div>
        <div class="footer">
            <?php include '../includes/components/footer.php'; ?>
        </div>
    </div>
    <?php include 'edit_profile2.php'; ?>
    <script src="/homeplate/assets/js/chef/chef-profile-modal.js"></script>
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

    cancel_setting.addEventListener('click', () => {
        set_online_status.classList.remove('show');
    });

</script>