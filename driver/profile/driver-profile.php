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

require_once '../../includes/Database.php';

// Fetch driver profile data with email from users table for the logged-in driver
$sql = "SELECT 
    dp.first_name, 
    dp.last_name, 
    dp.phone,
    dp.total_deliveries,
    dp.account_balance,
    dp.rating_average,
    dp.is_online,
    u.email
FROM delivery_profiles dp
INNER JOIN users u ON dp.user_id = u.id
WHERE dp.user_id = ?
LIMIT 1";

$database = new Database();
$conn = $database->getConnection();
$stmt = $conn->prepare($sql);
$stmt->execute([$logged_in_user_id]);
$row = $stmt->fetch();

if ($row) {
    $first_name = $row['first_name'];
    $last_name  = $row['last_name'];
    $phone      = $row['phone'];
    $email      = $row['email'];
    $total_deliveries = $row['total_deliveries'];
    $account_balance = $row['account_balance'];
    $rating_average = $row['rating_average'];
    $is_online = $row['is_online'] ?? 0;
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
}
?>

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header-content">
                <div class="profile-avatar" style="width: 110px; height: 110px; border-radius: 50%; background: #e0e0e0; display: flex; align-items: center; justify-content: center; font-size: 40px; color: #bbb;">
                    <span style="display:none;">Avatar</span>
                </div>
           
                <div class="profile-info">
                <h2><?php echo htmlspecialchars($first_name . ' ' . $last_name); ?></h2>
                <p>Professional Delivery Partner</p>
                <div class="status-toggle">
                    <label class="switch">
                        <input type="checkbox" id="statusToggle" <?php echo $is_online == 1 ? 'checked' : ''; ?>>
                        <span class="slider"></span>
                    </label>
                    <span class="status-text" id="statusText"><?php echo $is_online == 1 ? 'Online' : 'Offline'; ?></span>
                </div>
                <p>📍 No:<?php echo htmlspecialchars($full_address); ?></p>
                <p>📧 <?php echo htmlspecialchars($email); ?></p>
                <p>📱 <?php echo htmlspecialchars($phone); ?></p>
        </div>
            </div>
            <div class="action-buttons">
            <a href="../orders/view-deliveries.php" class="action-btn action-btn-primary">📦 View Deliveries</a>
            <a href="edit-profile.php">
            <button class="action-btn action-btn-secondary" onclick="editProfile()">✏️ Edit Profile</button>
            </a>
            <a href="../earnings/driver-earnings.php">
            <button class="action-btn action-btn-secondary" onclick="withdrawEarnings()">💸 Withdraw Earnings</button>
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

        document.getElementById('statusToggle').addEventListener('change', function() {
            const isOnline = this.checked;
            const statusText = document.getElementById('statusText');
            
            fetch('../../api/driver/online.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ is_online: isOnline ? 1 : 0 })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    statusText.textContent = isOnline ? 'Online' : 'Offline';
                } else {
                    alert('Failed to update status');
                    this.checked = !isOnline;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating status');
                this.checked = !isOnline;
            });
        });
    </script>
</body>
</html>
