<?php
$current_page = basename($_SERVER['PHP_SELF']);
$userid = $_SESSION["user_id"];
require_once __DIR__.'/../Users/Driver.php';
$driver = new Driver();
$profileInfo = $driver->getProfileWithUser((int) $userid)["data"] ?? null;
$isOnline = $profileInfo["is_online"] ?? false;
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
                <a href="../../driver/profile/driver-profile.php" class="<?php echo ($current_page == 'driver-profile.php' || $current_page == 'edit-profile.php') ? 'active' : ''; ?>">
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
            <div class="status-toggle">
                <label class="switch">
                    <input type="checkbox" id="ordersStatusToggle" <?= $isOnline ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
                <span class="status-text" id="statusText"><?= $isOnline ? "Online" : "Offline"?></span>
            </div>
        </ul>
    </nav>
</aside>

<script>
        document.getElementById('ordersStatusToggle').addEventListener('change', function() {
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