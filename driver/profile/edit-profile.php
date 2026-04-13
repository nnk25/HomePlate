<?php ob_start(); ?>
<?php
session_start();
require_once '../../includes/Auth.php';

// Check authentication
$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    header('Location: ../../login/index.php');
    exit;
}

$logged_in_user_id = $session['user_id'];

require_once '../../includes/Database.php';

// Get logged-in driver profile data
$database = new Database();
$conn = $database->getConnection();

$sql = "SELECT 
    dp.id as profile_id,
    dp.user_id,
    dp.first_name, 
    dp.last_name, 
    dp.phone,
    dp.vehicle_type,
    dp.vehicle_plate,
    u.email
FROM delivery_profiles dp
INNER JOIN users u ON dp.user_id = u.id
WHERE dp.user_id = ?
LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->execute([$logged_in_user_id]);
$profile = $stmt->fetch();

if (!$profile) {
    die("Delivery profile not found. Please complete your profile setup.");
}

$user_id = $profile['user_id'];
$first_name = $profile['first_name'] ?? '';
$last_name = $profile['last_name'] ?? '';
$phone = $profile['phone'] ?? '';
$email = $profile['email'] ?? '';
$full_name = trim($first_name . ' ' . $last_name);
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
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                   <a href="../profile/driver-profile.php" style="text-decoration:none; color: inherit;"><span>←</span></a>
                </button>
                <h1 class="header-title">Edit Profile</h1>
                <div class="header-spacer"></div>
            </div>
        </header>

        <!-- Main Content -->
        
        <main class="main-content">
                <!-- Profile Photo Section -->
                <section class="form-section profile-photo-section">
                    <div class="profile-photo-container">
                        <img id="profileImage" src="https://via.placeholder.com/120" alt="Profile Photo" class="profile-photo">
                        <label for="photoInput" class="change-photo-btn">
                            <span>📷</span>
                            <span>Change Photo</span>
                        </label>
                        <input type="file" id="photoInput" accept="image/*" style="display: none;">
                    </div>
                </section>

                <!-- Personal Information Section -->
                <section class="form-section">
    <?php
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_personal_info'])) {
        $update_user_id = $_POST['user_id'] ?? null;
        $full_name_input = trim($_POST['full_name'] ?? '');
        $email_input = trim($_POST['email'] ?? '');
        $phone_input = trim($_POST['phone'] ?? '');
        
        if ($update_user_id) {
            // Split full name into first and last name
            $name_parts = explode(' ', $full_name_input, 2);
            $first_name_input = $name_parts[0] ?? '';
            $last_name_input = $name_parts[1] ?? '';
            
            try {
                // Update delivery_profiles table
                $stmt = $conn->prepare("UPDATE delivery_profiles SET first_name = ?, last_name = ?, phone = ? WHERE user_id = ?");
                $stmt->execute([$first_name_input, $last_name_input, $phone_input, $update_user_id]);
                
                // Update users table
                $stmt = $conn->prepare("UPDATE users SET email = ? WHERE id = ?");
                $stmt->execute([$email_input, $update_user_id]);
                
                echo "<div class='alert alert-success' style='padding: 15px; margin-bottom: 20px; background: #d4edda; color: #155724; border-radius: 8px;'>✓ Profile updated successfully!</div>";
                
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
    }
    ?>
    
    <form action="" method="post" id="editProfileForm">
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
                                $database->runQuery(
                                    "UPDATE delivery_profiles SET vehicle_type = ?, vehicle_plate = ? WHERE user_id = ?",
                                    [$vehicleTypeInput, $vehiclePlateInput, $user_id]
                                );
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

                <!-- Emergency Contact Section -->
                <section class="form-section">
                    <h2 class="section-title">Emergency Contact</h2>
                    
                    <div class="form-group">
                        <label for="contactName" class="form-label">Contact Name</label>
                        <input type="text" id="contactName" class="form-input" placeholder="Enter contact name">
                    </div>

                    <div class="form-group">
                        <label for="contactPhone" class="form-label">Contact Phone</label>
                        <input type="tel" id="contactPhone" class="form-input" placeholder="Enter contact phone number">
                    </div>

                    <div class="form-group">
                        <label for="relationship" class="form-label">Relationship</label>
                        <input type="text" id="relationship" class="form-input" placeholder="e.g., Mother, Brother, Friend">
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </section>
        </main>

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
    </div>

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