<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Profile</title>
    <link rel="stylesheet" href="../assets/css/chef/profile/edit_profile.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1>Edit Profile</h1>
            <p class="subtitle">Manage Profile Information</p>
        </header>

        <!-- Navigation -->
        <div class="profile-nav">
            <a href="chef_profile.php" class="btn btn-primary">← Back to Profile</a>
        </div>

        <!-- Profile Form -->
        <section class="form-section profile-form-section">
            <h2>Edit Profile</h2>
            <form action="handlers/update-profile.php" method="POST" class="profile-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="chef-name">Full Name</label>
                        <input type="text" id="chef-name" name="chef_name" required placeholder="Enter your full name" value="<?php echo htmlspecialchars($chefName ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="chef-email">Email</label>
                        <input type="email" id="chef-email" name="chef_email" required placeholder="Enter your email" value="<?php echo htmlspecialchars($chefEmail ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="chef-phone">Phone Number</label>
                        <input type="tel" id="chef-phone" name="chef_phone" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($chefPhone ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="chef-specialty">Cuisine Specialty</label>
                        <input type="text" id="chef-specialty" name="chef_specialty" placeholder="e.g., Italian, Asian, French" value="<?php echo htmlspecialchars($chefSpecialty ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="chef-bio">Bio</label>
                    <textarea id="chef-bio" name="chef_bio" rows="4" placeholder="Tell us about yourself and your cooking style"><?php echo htmlspecialchars($chefBio ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="chef-experience">Years of Experience</label>
                    <input type="number" id="chef-experience" name="chef_experience" min="0" placeholder="Enter years of experience" value="<?php echo htmlspecialchars($chefExperience ?? ''); ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
