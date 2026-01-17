<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>
<body>

<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
    <aside class="sidebar">
        <nav>
            <ul>
                <li><a href="dashboard.php" <?php echo ($current_page == 'dashboard.php') ? 'class="active"' : ''; ?>>Dashboard</a></li>
                <li><a href="users.php" <?php echo ($current_page == 'users.php') ? 'class="active"' : ''; ?>>Users</a></li>
                <li><a href="orders.php" <?php echo ($current_page == 'orders.php') ? 'class="active"' : ''; ?>>Orders</a></li>
                <li><a href="deliveries.php" <?php echo ($current_page == 'deliveries.php') ? 'class="active"' : ''; ?>>Deliveries</a></li>
                <li><a href="categories.php" <?php echo ($current_page == 'categories.php') ? 'class="active"' : ''; ?>>Categories</a></li>
                <li><a href="complaints.php" <?php echo ($current_page == 'complaints.php') ? 'class="active"' : ''; ?>>Complaints</a></li>
                <li><a href="settings.php" <?php echo ($current_page == 'settings.php') ? 'class="active"' : ''; ?>>Settings</a></li>
            </ul>
        </nav>
    </aside>

</body>
</html>