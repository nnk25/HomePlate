<div class="nav-popup">
        <?php $role = $_SESSION['role'] ?? null; ?>
        <?php if($role === 'chef'): ?>
            <a href="/homeplate/chef/chef_dashboard.php">Dashboard</a>
            <a href="/homeplate/chef/order_management.php">Orders</a>
            <a href="/homeplate/chef/meal_management.php">Meals</a>
            <a href="/homeplate/chef/chef_profile.php">Profile</a> 
            <a href="/homeplate/logout.php">Logout</a>
        <?php elseif($role === 'admin'): ?>
            <a href="/homeplate/admin/index.php?logout=1">Logout</a>
        <?php elseif($role === 'driver'): ?>
            <a href="/homeplate/driver/orders/driver-orders.php">Orders</a>
            <a href="/homeplate/driver/earnings/driver-earnings.php">Earnings</a>
            <a href="/homeplate/driver/profile/driver-profile.php">Profile</a>
            <a href="/homeplate/logout.php">Logout</a>
        <?php elseif($role === "customer"): ?>
            <a href="/homeplate/meals/orders/">Orders</a>
            <a href="/homeplate/messages">Messages</a>
            <a href="/homeplate/profile/settings.php">Profile</a>
            <a href="/homeplate/logout.php">Logout</a>
        <?php else: ?>
            <a href="/homeplate/logout.php">Logout</a>
        <?php endif; ?>
    </div>

    