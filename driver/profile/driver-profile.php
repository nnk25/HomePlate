<!DOCTYPE html>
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

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Profile - HomePlate</title>

    <link rel="stylesheet" href="../../assets/css/driver/driver-profile.css">
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css">

</head>
<body>


    <!-- Navigation Bar -->
    <?php include '../../includes/components/navbar.php'; ?>
    <div style="display:flex;width: 100%;">

    <?php include '../../includes/components/driver_sidebar.php'; ?>
    <!-- Main Content -->
    <div class="main-container" style="width: 100%;">
        
        <!-- Profile Header -->
        <div class="profile-header">
            <h1 class="profile-title">Driver Profile</h1>
        </div>
            


<?php

require_once '../../includes/Users/Driver.php';

$driver = new Driver();
$result = $driver->getProfileWithUser((int) $logged_in_user_id);
$row = $result['data'] ?? null;

if ($row) {
    $first_name = $row['first_name'];
    $last_name  = $row['last_name'];
    $phone      = $row['phone'];
    $email      = $row['email'];
    $total_deliveries = $row['total_deliveries'];
    $account_balance = $row['account_balance'];
    $rating_average = $row['rating_average'];
    $is_online = $row['is_online'] ?? 0;
    $profile_image = $row['profile_image'] ?? null;
    $full_address = 'Not Available'; // Address fields don't exist in delivery_profiles table
} else {
    $first_name = "No";
    $last_name  = "User";
    $phone      = "Not Available";
    $email      = "Not Available";
    $total_deliveries = 0;
    $account_balance = 0.00;
    $rating_average = 0.00;
    $full_address = "Not Available";
    $is_online = 0;
    $profile_image = null;
}
$profileImageUrl = $driver->buildProfileImageUrl($profile_image);
?>

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header-content">
                <img class="profile-avatar" src="<?php echo htmlspecialchars($profileImageUrl); ?>" alt="Driver Avatar" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover;">
           
                <div class="profile-info">
                <h2><?php echo htmlspecialchars($first_name . ' ' . $last_name); ?></h2>
                <p>Professional Delivery Partner</p>
          
                <p>📧 <?php echo htmlspecialchars($email); ?></p>
                <p>📱 <?php echo htmlspecialchars($phone); ?></p>
        </div>
            </div>
            <div class="action-buttons">
            <a href="../orders/view-deliveries.php" class="action-btn action-btn-primary">View Past Deliveries</a>
            <a href="edit-profile.php">
            <button class="action-btn action-btn-secondary" onclick="editProfile()">Edit Profile</button>
            </a>
          
        </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-icon">📦</div>
                <div class="stat-card-label">Total Deliveries</div>
                <div class="stat-card-value"><?php echo htmlspecialchars($total_deliveries); ?></div>
                <div class="stat-card-subtext">Completed deliveries</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">💳</div>
                <div class="stat-card-label">Account Balance</div>
                <div class="stat-card-value">Rs. <?php echo number_format($account_balance, 2); ?></div>
                <div class="stat-card-subtext">Available for withdrawal</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">⭐</div>
                <div class="stat-card-label">Profile Rating</div>
                <div class="stat-card-value"><?php echo number_format($rating_average, 1); ?></div>
                <div class="stat-card-subtext">Based on <?php echo htmlspecialchars($total_deliveries); ?> reviews</div>
            </div>
        </div>

        <!-- Action Buttons -->
      
    </div>
</div>
    <?php include '../../includes/components/footer.php'; ?>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }

        function editProfile() {
            // window.location.href = 'edit-deliverer-profile.php';
        }

        function withdrawEarnings() {
            // window.location.href = 'withdraw.php';
        }

    
    </script>
</body>
</html>
