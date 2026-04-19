<?php require_once __DIR__ . '/../../config.php'; ?>
<div class="nav-popup">
        <?php $role = $_SESSION['role'] ?? null; ?>
        <?php if($role === 'chef'): ?>
            <a href="<?= base_path('chef/dashboard.php') ?>">Dashboard</a>
            <a href="<?= base_path('chef/order_management.php') ?>">Orders</a>
            <a href="<?= base_path('chef/meal_management.php') ?>">Meals</a>
            <a href="<?= base_path('chef/profile.php') ?>">Profile</a> 
            <a href="<?= base_path('chef/complaints.php') ?>">Complaints</a>
            <a href="<?= base_path('logout.php') ?>">Logout</a>
        <?php elseif($role === 'admin'): ?>
            <a href="<?= base_path('logout.php') ?>">Logout</a>
        <?php elseif($role === 'driver'): ?>
            <a href="<?= base_path('driver/orders/driver-orders.php') ?>">Orders</a>
            <a href="<?= base_path('driver/earnings/driver-earnings.php') ?>">Earnings</a>
            <a href="<?= base_path('driver/profile/driver-profile.php') ?>">Profile</a>
            <a href="<?= base_path('logout.php') ?>">Logout</a>
        <?php elseif($role === "customer"): ?>
            <a href="<?= base_path('meals/orders/') ?>">Orders</a>
            <a href="<?= base_path('meals/orders/complaints/') ?>">Complaints</a>
            <a href="<?= base_path('messages') ?>">Messages</a>
            <a href="<?= base_path('profile/settings.php') ?>">Profile</a>
            <a href="<?= base_path('logout.php') ?>">Logout</a>
        <?php else: ?>
            <a href="<?= base_path('logout.php') ?>">Logout</a>
        <?php endif; ?>
    </div>

    