<?php require_once __DIR__ . '/../config.php'; ?>
<link rel="stylesheet" href="../assets/css/chef/profile/edit_profile.css">
<div id="edit-profile" class="edit-profile-info-main-container">
    <div class="edit-profile-info-container">
        <span class="edit-profile-info-title">Edit Information</span>
        <div class="edit-profile-column">
            <div class="edit-first-name-container">
                <span class="edit-info-title">First Name</span>
                <div class="edit-first-name-box editable-field" data-field="first_name" data-type="text">
                    <span class="edit-first-name text"></span>
                    <img class="edit-profile-edit-icon" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
                </div>
            </div>
            <div class="edit-last-name-container">
                <span class="edit-info-title">Last Name</span>
                <div class="edit-last-name-box editable-field" data-field="last_name" data-type="text">
                    <span class="edit-last-name text"></span>
                    <img class="edit-profile-edit-icon" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
                </div>
            </div>
            <div class="edit-kitchen-name-container">
                <span class="edit-info-title">Kitchen Name</span>
                <div class="edit-kitchen-name-box editable-field" data-field="kitchen_name" data-type="text">
                    <span class="edit-kitchen-name text"></span>
                    <img class="edit-profile-edit-icon" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
                </div>
            </div>
            <div class="edit-address-container">
                <span class="edit-info-title">Address</span>
                <div class="edit-address-box editable-field" data-field="address" data-type="textarea">
                    <span class="edit-address text"></span>
                    <img class="edit-profile-edit-icon-textarea" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
                </div>
            </div>
            <div class="edit-bio-container">
                <span class="edit-info-title">Bio</span>
                <div class="edit-bio-box editable-field" data-field="bio" data-type="textarea">
                    <span class="edit-bio text"></span>
                    <img class="edit-profile-edit-icon-textarea" src="<?= asset_url('img/icons/edit_pencil.png') ?>">
                </div>
            </div>
        </div>
    </div>
</div>