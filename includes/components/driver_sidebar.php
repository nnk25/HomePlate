<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar Navigation</title>
    <link rel="stylesheet" href="/homeplate/assets/css/chef/chef_sidebar.css">
</head>
<body>
    <?php
    $current_page = basename($_SERVER['PHP_SELF']);
    ?>
    <aside class="sidebar">
        <nav>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="../../driver/orders/driver-orders.php" class="<?php echo ($current_page == 'orders.php') ? 'active' : ''; ?>">
                        Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../../driver/earnings/driver-earnings.php" class="<?php echo ($current_page == 'earnings.php') ? 'active' : ''; ?>">
                        Earnings
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../../driver/profile/driver-profile.php" class="<?php echo ($current_page == 'driver_profile.php') ? 'active' : ''; ?>">
                        Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../../driver/login.php" class="<?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">
                        Logout
                    </a>
                </li>

            </ul>
        </nav>
    </aside>
</body>
</html>