<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Dashboard - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/chef/profile/chef_dashboard.css">
</head>
<body>
    <!-- Navigation Bar -->
    <?php include '../includes/components/navbar.php'; ?>

    <!-- Main Content -->
    <div class="main-container">
        <div class="container">
            <?php include '../includes/components/chef_sidebar.php'; ?>
            <div class="content-body">
<!-- Dashboard Header -->
<div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard</h1>
        </div>

        <!-- Stats Grid with all required metrics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-icon">📋</div>
                <div class="stat-card-label">Total Orders</div>
                <div class="stat-card-value">156</div>
                <div class="stat-card-subtext">This month: 24 orders</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">🍽️</div>
                <div class="stat-card-label">Total Meals</div>
                <div class="stat-card-value">45</div>
                <div class="stat-card-subtext">Active recipes</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">💰</div>
                <div class="stat-card-label">Net Earnings</div>
                <div class="stat-card-value">$4,250</div>
                <div class="stat-card-subtext">This month</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">⭐</div>
                <div class="stat-card-label">Profile Rating</div>
                <div class="stat-card-value">4.8</div>
                <div class="stat-card-subtext">Based on 156 reviews</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">💳</div>
                <div class="stat-card-label">Account Balance</div>
                <div class="stat-card-value">$1,850</div>
                <div class="stat-card-subtext">Available for withdrawal</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">👨‍🍳</div>
                <div class="stat-card-label">Experience</div>
                <div class="stat-card-value">10+</div>
                <div class="stat-card-subtext">Years in culinary</div>
            </div>
        </div>

        <!-- Profile Information Section -->
        <div class="profile-info-section">
            <div class="profile-info-header">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop" alt="Chef Avatar" class="profile-avatar">
                <div class="profile-details">
                    <h2>Marco Rossi</h2>
                    <p>Professional Home Chef</p>
                    <p>📍 San Francisco, California</p>
                    <p>📧 marco.rossi@homeplate.com</p>
                    <div class="rating">
                        <span class="rating-stars">⭐⭐⭐⭐⭐</span>
                        <span>4.8/5.0</span>
                    </div>
                </div>
            </div>

            <!-- Detailed metrics in grid layout -->
            <div class="details-grid">
                <div class="detail-item">
                    <div class="detail-label">Member Since</div>
                    <div class="detail-value">Jan 2020</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Total Customers</div>
                    <div class="detail-value">320</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Completion Rate</div>
                    <div class="detail-value">98%</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Response Time</div>
                    <div class="detail-value">2 hrs</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <!--
            <div class="action-buttons">
                <a href="orders.php" class="action-btn action-btn-primary">View Orders</a>
                <a href="index.html" class="action-btn action-btn-secondary">My Profile</a>
                <button class="action-btn action-btn-secondary" onclick="editProfile()">Edit Profile</button>
                <button class="action-btn action-btn-secondary" onclick="withdrawEarnings()">Withdraw Earnings</button>
            </div>-->
        </div>
            </div>
        </div>
        
    </div>

    <script>
        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }

        // Edit profile function
        function editProfile() {
            alert('Redirecting to profile edit page...');
            // window.location.href = 'edit-profile.php';
        }

        // Withdraw earnings function
        function withdrawEarnings() {
            alert('Redirecting to withdrawal page...');
            // window.location.href = 'withdraw.php';
        }
    </script>
</body>
</html>
