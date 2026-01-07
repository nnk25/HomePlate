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
    <aside id="sidebar" class="sidebar">
        <nav>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="chef_dashboard.php" class="<?php echo ($current_page == 'chef_dashboard.php') ? 'active' : ''; ?>">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="order_management.php" class="<?php echo ($current_page == 'order_management.php') ? 'active' : ''; ?>">
                        Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a href="meal_management2.php" class="<?php echo ($current_page == 'meal_management.php') ? 'active' : ''; ?>">
                        Meals
                    </a>
                </li>
                <li class="nav-item">
                    <a href="profile.php" class="<?php echo ($current_page == 'chef_profile.php') ? 'active' : ''; ?>">
                        Profile
                    </a>
                </li>
    
            </ul>
        </nav>
    </aside>
</body>
</html>