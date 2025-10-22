<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deliverer Profile - HomePlate</title>

    <link rel="stylesheet" href="../../assets/css/driver/profile/driver-profile.css">
</head>
<body>
    <!-- Sidebar Navigation -->
   <!--  <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">🍽️ HomePlate</div>
            <button class="sidebar-close" onclick="toggleSidebar()">✕</button>
        </div>
        <nav class="sidebar-nav">
            <a href="deliverer-profile.html" class="sidebar-link active">
                <span class="sidebar-icon">🚚</span>
                <span class="sidebar-text">My Profile</span>
            </a>
            <a href="deliverer-deliveries.html" class="sidebar-link">
                <span class="sidebar-icon">📦</span>
                <span class="sidebar-text">Deliveries</span>
            </a>
            <a href="deliverer-earnings.html" class="sidebar-link">
                <span class="sidebar-icon">💰</span>
                <span class="sidebar-text">Earnings</span>
            </a>
            <hr class="sidebar-divider">
            <button class="sidebar-link logout-link" onclick="logout()">
                <span class="sidebar-icon">🚪</span>
                <span class="sidebar-text">Logout</span>
            </button>
        </nav>
    </div> -->
    

    <!-- Navigation Bar -->
    <?php include '../../includes/components/navbar.php'; ?>

    <?php include '../../includes/components/driver_sidebar.php'; ?>
    <!-- Main Content -->
    <div class="main-container">
        
        <!-- Profile Header -->
        <div class="profile-header">
            <h1 class="profile-title">Deliverer Profile</h1>
        </div>

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header-content">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop" alt="Deliverer Avatar" class="profile-avatar">
                <div class="profile-info">
                    <h2>Radeesh Migara</h2>
                    <p>Professional Delivery Partner</p>
                    <p>📍 Kaluthara</p>
                    <p>📧 radeeshmigara@homeplate.com</p>
                    <p>📱 071-6196816</p>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-icon">📦</div>
                <div class="stat-card-label">Total Deliveries</div>
                <div class="stat-card-value">342</div>
                <div class="stat-card-subtext">Completed deliveries</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">💳</div>
                <div class="stat-card-label">Account Balance</div>
                <div class="stat-card-value">$2,450</div>
                <div class="stat-card-subtext">Available for withdrawal</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">⭐</div>
                <div class="stat-card-label">Profile Rating</div>
                <div class="stat-card-value">4.9</div>
                <div class="stat-card-subtext">Based on 342 reviews</div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="deliverer-deliveries.html" class="action-btn action-btn-primary">📦 View Deliveries</a>
            <a href="edit-profile.php">
            <button class="action-btn action-btn-secondary" onclick="editProfile()">✏️ Edit Profile</button>
            </a>
            <button class="action-btn action-btn-secondary" onclick="withdrawEarnings()">💸 Withdraw Earnings</button>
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
            alert('Redirecting to profile edit page...');
            // window.location.href = 'edit-deliverer-profile.php';
        }

        function withdrawEarnings() {
            alert('Redirecting to withdrawal page...');
            // window.location.href = 'withdraw.php';
        }
    </script>
</body>
</html>
