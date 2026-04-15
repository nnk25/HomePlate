<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <nav>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="../../driver/orders/driver-orders.php" class="<?php echo ($current_page == 'driver-orders.php') ? 'active' : ''; ?>">
                    Orders
                </a>
            </li>
            <li class="nav-item">
                <a href="../../driver/earnings/driver-earnings.php" class="<?php echo ($current_page == 'driver-earnings.php') ? 'active' : ''; ?>">
                    Earnings
                </a>
            </li>
            <li class="nav-item">
                <a href="../../driver/profile/driver-profile.php" class="<?php echo ($current_page == 'driver-profile.php') ? 'active' : ''; ?>">
                    Profile
                </a>
            </li>
            <li class="nav-item">
                <a href="../../messages/index.php">
                    Messages
                </a>
            </li>
            <li class="nav-item">
                <a href="../../logout.php">
                    Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>