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
        'cook_id' => $cook_id,
        'first_name' => $chefData['data'][0]['first_name'] ?? '',
        'last_name' => $chefData['data'][0]['last_name'] ?? '',
        'kitchen_name' => $chefData['data'][0]['business_name'] ?? '',
        'address' => $chefData['data'][0]['kitchen_address'] ?? '',
        'bio' => $chefData['data'][0]['bio'] ?? ''
    ]);

    $profileImageFile = $chefData['data'][0]['profile_image'] ?? '';
    $hasProfileImage = $profileImageFile !== '';
    $profileImageUrl = $profileImageFile
        ? base_path("uploads/chef/profile_images/" . rawurlencode($profileImageFile))
        : asset_url("img/icons/profileDefault.png");

    $coverImageFile = $chefData['data'][0]['cover_image'] ?? '';
    $hasCoverImage = $coverImageFile !== '';
    $coverImageUrl = $coverImageFile
        ? base_path("uploads/chef/cover_images/" . rawurlencode($coverImageFile))
        : '';
    
?>

<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../assets/css/chef/profile.css">
    
</head>
<body>
    <?php include '../includes/components/navbar.php'; ?>
    <div class="main-container">
            
        <div class="side-bar">
            <?php include '../includes/components/chef_sidebar.php'; ?>
        </div>
        <div class="content">
            <div class="profile-preview-container">

                <div class="profile-cover-image-container">
                    <input type="file" id="add-profile-cover-image" accept="image/jpeg,image/png,image/webp" hidden>
                    <?php if ($coverImageUrl !== ''): ?>
                        <img src="<?php echo htmlspecialchars($coverImageUrl); ?>" alt="" class="profile-cover-image">
                    <?php endif; ?>
                    <?php if ($hasCoverImage): ?>
                        <div class="cover-image-remove-overlay" aria-hidden="true"></div>
                        <button type="button" id="remove-cover-image-btn" class="remove-cover-image-btn">Remove</button>
                    <?php endif; ?>
                    <label class="cover-upload-overlay" for="add-profile-cover-image" aria-label="Upload or change cover photo" title="Click to change cover photo"></label>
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
                        <?php if ($hasProfileImage): ?>
                            <div class="profile-image-overlay" aria-hidden="true"></div>
                            <button type="button" id="remove-profile-image-btn" class="remove-profile-image-btn">Remove</button>
                        <?php endif; ?>
                        <label class="add-profile-image-label" for="add-profile-image">
                            <input type="file" id="add-profile-image" accept="image/*" hidden>
                            <div class="profile-image-add-sign-container">
                                <img class="add-profile-image-add" src="<?= asset_url('img/icons/plus-sign.png') ?>" alt="">
                            </div>
                        </label>
                    </div>
                    <div class="profile-details">
                        <div class="username-rating">
                            <div class="username"><?php echo htmlspecialchars($chefData['data'][0]['business_name'])?></div>
                            <div class="ratings">
                                <div class="rate"><span><?php echo htmlspecialchars(number_format((float)$chefData['data'][0]['rating_average'], 1))?> ⭐</span></div>
                            </div>
                        </div>
                        <div class="cook-name"><?php echo htmlspecialchars($chefData['data'][0]['first_name'] . " " . $chefData['data'][0]['last_name'])?></div>
                        <div class="location"><?php echo htmlspecialchars($chefData['data'][0]['kitchen_address'])?></div>
                        <div class="bio-section">
                            <span class="bio"><?php echo htmlspecialchars($chefData['data'][0]['bio'])?></span>
                        </div>
                        <div class="edit-button">
                            <button id="edit-profile-button" class="profile-button"><span class="edit-profile-button-text">Edit</span></button>
                        </div>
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
                        <span class="about-hygiene-report-text">Uploading a hygiene report is mandatory to maintain your profile and assure customers of your commitment to food safety.</span>
                    </div>
                    <div class="view-upload-hygiene-report">
                        <div class="view-reupload-hygiene-report">
                            <?php if ($chefData['data'][0]['hygiene_certificate'] && $chefData['data'][0]['hygiene_inspection_status'] !== NULL && $chefData['data'][0]['hygiene_inspection_status'] !== 'rejected'): ?>
                                <a class="view-hygiene-report-view" href="<?= base_path('uploads/chef/hygiene_reports/' . rawurlencode($chefData['data'][0]['hygiene_certificate'])) ?>" target="_blank">View Hygiene Report</a>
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
                        <?php if($chefData['data'][0]['hygiene_inspection_status'] === NULL || $chefData['data'][0]['hygiene_inspection_status'] === 'rejected'): ?>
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
    <?php include 'edit_profile.php'; ?>
    <script src="<?= asset_url('js/chef/chef-profile-modal.js') ?>"></script>
</body>
</html>