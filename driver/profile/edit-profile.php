<?php ob_start(); ?>
<?php
session_start();
require_once '../../includes/Auth.php';

// Check authentication
$session = Auth::isLoggedIn('driver');
if (!$session) {
    header('Location: ../../login/index.php');
    exit;
}

$logged_in_user_id = $session['user_id'];

require_once '../../includes/Users/Driver.php';
$driver = new Driver();
$profileRes = $driver->getProfileWithUser((int) $logged_in_user_id);
$profile = $profileRes['data']?? null;

if (!$profile) {
    die("Delivery profile not found. Please complete your profile setup.");
}

$user_id = $profile['user_id'];
$first_name = $profile['first_name'] ?? '';
$last_name = $profile['last_name'] ?? '';
$phone = $profile['phone'] ?? '';
$email = $profile['email'] ?? '';
$full_name = trim($first_name . ' ' . $last_name);
$profileImageUrl = $driver->buildProfileImageUrl($profile['profile_image'] ?? null);
?>
<?php
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', './error/error.log');
    error_reporting(E_ALL);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/driver/edit-profile.css">
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css">
</head>
<body>
    <?php include '../../includes/components/navbar.php'; ?>
    <?php
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_personal_info'])) {
        $full_name_input = trim($_POST['full_name'] ?? '');
        $name_parts = explode(' ', $full_name_input, 2);
        $first_name_input = $name_parts[0] ?? '';
        $last_name_input = $name_parts[1] ?? '';
        $phone_input = trim($_POST['phone'] ?? '');
        $email_input = trim($_POST['email'] ?? '');
        try {
                $updateResult = $driver->updateProfileAndEmail((int) $user_id, [
                    'first_name' => $first_name_input,
                    'last_name' => $last_name_input,
                    'phone' => $phone_input,
                    'email' => $email_input
                ]);
                if (!$updateResult['success']) {
                    throw new Exception($updateResult['message'] ?? 'Update failed');
                }
                if (isset($_FILES['profile_image']) && (int) ($_FILES['profile_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $imageResult = $driver->updateProfileImage((int) $user_id, $_FILES['profile_image']);
                    if (!$imageResult['success']) {
                        throw new Exception($imageResult['message'] ?? 'Profile image upload failed');
                    }
                    $profile['profile_image'] = $imageResult['filename'] ?? ($profile['profile_image'] ?? null);
                    $profileImageUrl = $driver->buildProfileImageUrl($profile['profile_image'] ?? null);
                }
                echo "<div class='alert alert-success' style='padding: 15px; margin-bottom: 20px; background: #d4edda; color: #155724; border-radius: 8px;position:relative;z-index:90'>✓ Profile updated successfully!</div>";
                
                // Refresh data
                $first_name = $first_name_input;
                $last_name = $last_name_input;
                $phone = $phone_input;
                $email = $email_input;
                $full_name = $full_name_input;
                
        } catch (Exception $e) {
            echo "<div class='alert alert-error' style='padding: 15px; margin-bottom: 20px; background: #f8d7da; color: #721c24; border-radius: 8px;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
    ?>
    
    <div style="display:flex; width: 100%; gap: 12px;">
        <?php include '../../includes/components/driver_sidebar.php'; ?>
        <main class="profile-main">
            <h1 class="header-title" style="text-align:left; margin-bottom: 16px;">Edit Profile</h1>
            <section class="form-section profile-photo-section">
                <div class="profile-photo-container">
                    <img id="profileImage" src="<?php echo htmlspecialchars($profileImageUrl); ?>" alt="Profile Photo" class="profile-photo">
                    <label for="photoInput" class="change-photo-btn">
                        <span>Change Photo</span>
                    </label>
                    <input type="file" id="photoInput" name="profile_image" form="editProfileForm" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" style="display: none;">
                </div>
            </section>
            <div class="form-section-container">

                <!-- Personal Information Section -->
                <section class="form-section">
 
    <form action="" method="post" id="editProfileForm" enctype="multipart/form-data">
         <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
         <input type="hidden" name="update_personal_info" value="1">

        <h2 class="section-title">Personal Information</h2>
        
        <div class="form-group">
            <label for="fullName" class="form-label">Full Name</label>
            <input type="text" id="fullName" name="full_name" class="form-input" placeholder="Enter your full name" value="<?php echo htmlspecialchars($full_name); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="tel" id="phone" name="phone" class="form-input" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($phone); ?>" required>
        </div>
        
        <div class="form-actions">
            <button type="button" class="btn btn-secondary" onclick="window.location.href='driver-profile.php'">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Information</button>
        </div>
    </form>
</section>


                <!-- Vehicle Information Section -->
                <section class="form-section">
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_vehicle_info'])) {
                        $vehicleTypeInput = trim($_POST['vehicle_type'] ?? '');
                        $vehiclePlateInput = trim($_POST['vehicle_plate'] ?? '');
                        if ($vehicleTypeInput !== '' && $vehiclePlateInput !== '') {
                            try {
                                $vehicleResult = $driver->updateVehicleInfo((int) $user_id, $vehicleTypeInput, $vehiclePlateInput);
                                if (!$vehicleResult['success']) {
                                    throw new Exception($vehicleResult['message'] ?? 'Update failed');
                                }
                                echo "<div class='alert alert-success' style='padding: 15px; margin-bottom: 20px; background: #d4edda; color: #155724; border-radius: 8px;'>✓ Vehicle information updated successfully!</div>";
                                $profile['vehicle_type'] = $vehicleTypeInput;
                                $profile['vehicle_plate'] = $vehiclePlateInput;
                            } catch (Exception $e) {
                                echo "<div class='alert alert-error' style='padding: 15px; margin-bottom: 20px; background: #f8d7da; color: #721c24; border-radius: 8px;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</div>";
                            }
                        } else {
                            echo "<div class='alert alert-error' style='padding: 15px; margin-bottom: 20px; background: #f8d7da; color: #721c24; border-radius: 8px;'>✗ Vehicle type and plate are required.</div>";
                        }
                    }
                    ?>

                    <h2 class="section-title">Vehicle Information</h2>
                    <form action="" method="post">
                        <input type="hidden" name="update_vehicle_info" value="1">
                        <div class="form-group">
                            <label for="vehicle_type" class="form-label">Vehicle Type</label>
                            <select id="vehicle_type" name="vehicle_type" class="form-input" required>
                                <option value="">Select vehicle type</option>
                                <?php
                                $currentVehicleType = $profile['vehicle_type'] ?? '';
                                $vehicleTypes = ['car' => 'Car', 'motorcycle' => 'Motorcycle', 'bicycle' => 'Bicycle', 'scooter' => 'Scooter'];
                                foreach ($vehicleTypes as $typeValue => $typeLabel) {
                                    $selected = ($currentVehicleType === $typeValue) ? 'selected' : '';
                                    echo "<option value='{$typeValue}' {$selected}>{$typeLabel}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="vehicle_plate" class="form-label">Vehicle Plate Number</label>
                            <input type="text" id="vehicle_plate" name="vehicle_plate" class="form-input" value="<?php echo htmlspecialchars($profile['vehicle_plate'] ?? ''); ?>" required>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Vehicle Info</button>
                        </div>
                    </form>
                </section>
                    </div>
                </div>

              
        </main>
    </div>

        <!-- Footer Navigation
        <footer class="footer-nav">
            <a href="#" class="nav-item">
                <span class="nav-icon">📊</span>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">📦</span>
                <span class="nav-label">Orders</span>
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">💳</span>
                <span class="nav-label">Earnings</span>
            </a>
            <a href="#" class="nav-item active">
                <span class="nav-icon">👤</span>
                <span class="nav-label">Profile</span>
            </a>
        </footer>
    <script src="edit-profile.js"></script> -->
</body>
</html>
<script>
    // Handle photo upload preview
document.getElementById("photoInput").addEventListener("change", (e) => {
  const file = e.target.files[0]
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => {
      document.getElementById("profileImage").src = e.target.result
    }
    reader.readAsDataURL(file)
  }
})

// Handle form submission
// document.getElementById("editProfileForm").addEventListener("submit", (e) => {
//   e.preventDefault()
//   alert("Profile updated successfully!")
//   // Redirect back to profile page
// })

// const vehicles = [
//   { type: "car", make: "2020 Honda Civic", plate: "ABC-1234", insurance: "INS-123456", expiry: "2025-12-31" },
// ]

// Vehicle information display only - no edit/delete functionality
</script>

<?php ob_end_flush(); ?>