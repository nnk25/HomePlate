<?php include 'Database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - HomeMade Delivery</title>
 <link rel="stylesheet" href="../assets/css/driver-profile.css"/>
 <link rel="stylesheet" href="../assets/css/vars.css">
 <?php
        include "../includes/components/navbar.php";
        ?>
        <!-- <link rel="stylesheet" href="../assets/css/styles.css"> -->


</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">Profile</h1>
                <a href="edit-profile.php">
                <button class="edit-btn">Edit Profile</button>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Profile Header -->
            <div class="card profile-header">
                <img src="/assets/img/icons/user.png" alt="Profile" class="profile-avatar">
                <h2 class="profile-name">Radeesh Migara</h2>
                <p class="profile-id">Driver ID: #DR2024</p>
                <div class="status-badge">
                    <div class="status-dot"></div>
                    Active Driver
                </div>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-value">4.9</div>
                        <div class="stat-label">Rating</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">847</div>
                        <div class="stat-label">Deliveries</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">98%</div>
                        <div class="stat-label">Acceptance</div>
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <section class="info-section">
                <div class="card">
                    <h3 class="section-title">Personal Information</h3>
                    <div class="info-item">
                        <span class="info-label">Full Name</span>
                        <span class="info-value">Radeesh Migara</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">kasunnuwantha423@gmail.com</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone</span>
                        <span class="info-value"> ipone</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date of Birth</span>
                        <span class="info-value">March 15, 2002</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Address</span>
                        <span class="info-value">789 Main Street, Kaluthara</span>
                    </div>
                </div>
            </section>

            <!-- Vehicle Information -->
            <section class="info-section">
                <div class="card">
                    <h3 class="section-title">Vehicle Information</h3>
                    <div class="vehicle-card">
                        <div class="vehicle-icon">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.22.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                            </svg>
                        </div>
                        <div class="vehicle-details">
                            <h4>2020 Honda Civic</h4>
                            <p>License: ABC-1234 • Blue</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Performance -->
            <section class="info-section">
                <div class="card">
                    <h3 class="section-title">Performance</h3>
                    <div class="info-item">
                        <span class="info-label">Overall Rating</span>
                        <div class="rating-display">
                            <span class="stars">⭐⭐⭐⭐⭐</span>
                            <span class="rating-text">4.9 (847 ratings)</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Acceptance Rate</span>
                        <span class="info-value">98%</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Completion Rate</span>
                        <span class="info-value">99%</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">On-Time Rate</span>
                        <span class="info-value">96%</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Member Since</span>
                        <span class="info-value">January 2024</span>
                    </div>
                </div>
            </section>

            <!-- Settings -->
            <section class="info-section">
                <div class="card">
                    <h3 class="section-title">Settings</h3>
                    <ul class="settings-list">
                        <li class="settings-item">
                            <div class="settings-content">
                                <svg class="settings-icon" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <a href="notifications.php">
                                <span class="settings-text">Notifications</span>
                                </a>
                            </div>
                            <svg class="settings-arrow" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/>
                            </svg>
                        </li>
                        <li class="settings-item">
                            <div class="settings-content">
                                <svg class="settings-icon" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>
                                </svg>
                                <a href="payment_methods.php">
                                <span class="settings-text">Payment Methods</span>
                                </a>
                            </div>
                            <svg class="settings-arrow" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/>
                            </svg>
                        </li>
                        <li class="settings-item">
                            <div class="settings-content">
                                <svg class="settings-icon" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                <span class="settings-text">Documents</span>
                            </div>
                            <svg class="settings-arrow" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/>
                            </svg>
                        </li>
                        <li class="settings-item">
                            <div class="settings-content">
                                <svg class="settings-icon" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11 18h2v-2h-2v2zm1-16C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-2.21 0-4 1.79-4 4h2c0-1.1.9-2 2-2s2 .9 2 2c0 2-3 1.75-3 5h2c0-2.25 3-2.5 3-5 0-2.21-1.79-4-4-4z"/>
                                </svg>
                                <span class="settings-text">Help & Support</span>
                            </div>
                            <svg class="settings-arrow" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/>
                            </svg>
                        </li>
                        <li class="settings-item">
                            <div class="settings-content">
                                <svg class="settings-icon" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M10.09 15.59L11.5 17l5-5-5-5-1.41 1.41L12.67 11H3v2h9.67l-2.58 2.59zM19 3H5c-1.11 0-2 .9-2 2v4h2V5h14v14H5v-4H3v4c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/>
                                </svg>
                                <a href="index.php">
                                <span class="settings-text">Sign Out</span>
                                </a>
                            </div>
                            <svg class="settings-arrow" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/>
                            </svg>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer Navigation -->
    <nav class="footer-nav">
        <div class="nav-items">
            <a href="dashboard.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="orders.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 15a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v12z"/>
                </svg>
                <span class="nav-text">Orders</span>
            </a>
            <a href="earnings.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                </svg>
                <span class="nav-text">Earnings</span>
            </a>
            <a href="profile.php" class="nav-item active">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <span class="nav-text">Profile</span>
            </a>
        </div>
    </nav>
</body>
</html>