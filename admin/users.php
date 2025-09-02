<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate Admin - Users</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="/homeplate/assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/users.css">
</head>
<body>
    <?php
        include "../includes/components/navbar.php";
        ?>
    
    <div class="admin-container">
       <?php
        include "../includes/components/sidebar.php";
        ?>
        <!-- Main Content -->
        <main class="main-content">
            <header class="page-header">
                <h1 class="page-title">Users Management</h1>
            </header>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab active" onclick="showTab('customer', this)">Customers</button>
                <button class="tab" onclick="showTab('cook', this)">Cooks</button>
                <button class="tab" onclick="showTab('delivery', this)">Delivery Agents</button>
            </div>

            <!-- Customers Tab -->
            <div id="customer" class="tab-content active">
                <div class="table-controls">
                    <input type="text" class="search-box" placeholder="Search customers...">
                    <button class="btn-primary">Add Customer</button>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                            <?php
                                include_once("../includes/Database.php");
                                $db = new Database();
                                $sql = "SELECT users.*,customer_profiles.*,customer_addresses.* FROM users 
                                INNER JOIN customer_profiles ON users.id = customer_profiles.user_id
                                INNER JOIN customer_addresses ON customer_profiles.id = customer_addresses.customer_id";
                                $result = $db->runQuery($sql);
                                
                                if ($result['success']) {
                                    $i = 0;
                                    while ($i < $result['rowCount']) {
                                        $row = $result['data'][$i];
                                        
                                        // Determine status based on database values
                                        $statusClass = 'status-active';
                                        $statusText = 'Active';
                                        
                                        if ($row['is_banned']) {
                                            $statusClass = 'status-banned';
                                            $statusText = 'Banned';
                                        } elseif (!$row['is_active']) {
                                            $statusClass = 'status-inactive';
                                            $statusText = 'Inactive';
                                        } elseif (!$row['email_verified']) {
                                            $statusClass = 'status-pending';
                                            $statusText = 'Pending';
                                        }
                                        
                                        // Profile image handling
                                        $profileImage = $row['profile_image'] ? 
                                            "<img src='../assets/img/{$row['profile_image']}' alt='Profile' class='profile-img'>" : 
                                            "<img src='/placeholder.svg?height=40&width=40' alt='Profile' class='profile-img'>";
                                        
                                        echo "
                                            <tr>
                                                <td>{$row['id']}</td>
                                                <td>$profileImage</td>
                                                <td>{$row['first_name']}</td>
                                                <td>{$row['last_name']}</td>
                                                <td>{$row['email']}</td>
                                                <td>{$row['phone']}</td>
                                                <td>{$row['address_line1']}</td>
                                                <td><span class='status-badge $statusClass'>$statusText</span></td>
                                                <td>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>
                                                <td>
                                                    <div class='action-buttons'>
                                                        <button class='btn-action btn-edit'>Edit</button>
                                                        <button class='btn-action btn-delete'>Delete</button>
                                                        <button class='btn-action btn-secondary'>Ban</button>
                                                        <button class='btn-action btn-secondary'>Change Password</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        ";
                                        $i++;
                                    }
                                } else {
                                    echo "<tr><td colspan='10'>Error: {$result['error']}</td></tr>";
                                }
                         ?> 
                    </tbody>
                </table>

                <?php
                include "../includes/components/pagination.php";
                ?>
            </div>

            <!-- Cooks Tab -->
            <div id="cook" class="tab-content">
                <div class="table-controls">
                    <input type="text" class="search-box" placeholder="Search cooks...">
                    <button class="btn-primary">Add Cook</button>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Business Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Hygiene Status</th>
                            <th>Rating</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>C001</td>
                            <td><img src="/placeholder.svg?height=40&width=40" alt="Profile" class="profile-img"></td>
                            <td>Mario</td>
                            <td>Rossi</td>
                            <td>Mario's Kitchen</td>
                            <td>mario@kitchen.com</td>
                            <td>(555) 111-2222</td>
                            <td><span class="status-badge status-active">Approved</span></td>
                            <td><span class="rating">★★★★☆ 4.2</span></td>
                            <td>$1,250.00</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-edit">Edit</button>
                                    <button class="btn-action btn-delete">Delete</button>
                                    <button class="btn-action btn-secondary">Ban</button>
                                    <button class="btn-action btn-secondary">Change Password</button>
                                    <button class="btn-action btn-edit">View Meals</button>
                                    <button class="btn-action btn-secondary">PHI Report</button>
                                    <button class="btn-action btn-secondary">View Ratings</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

               <?php
                include "../includes/components/pagination.php";
                ?>
            </div>

            <!-- Delivery Agents Tab -->
            <div id="delivery" class="tab-content">
                <div class="table-controls">
                    <input type="text" class="search-box" placeholder="Search delivery agents...">
                    <button class="btn-primary">Add Delivery Agent</button>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Balance</th>
                            <th>Rating</th>
                            <th>Vehicle Info</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>D001</td>
                            <td><img src="/placeholder.svg?height=40&width=40" alt="Profile" class="profile-img"></td>
                            <td>Alex</td>
                            <td>Johnson</td>
                            <td>alex.j@delivery.com</td>
                            <td>(555) 333-4444</td>
                            <td>$850.00</td>
                            <td><span class="rating">★★★★★ 4.8</span></td>
                            <td>Motorcycle - ABC123</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-edit">Edit</button>
                                    <button class="btn-action btn-delete">Delete</button>
                                    <button class="btn-action btn-secondary">Ban</button>
                                    <button class="btn-action btn-secondary">Change Password</button>
                                    <button class="btn-action btn-edit">View Vehicles</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <?php
                include "../includes/components/pagination.php";
                ?>
            </div>
        </main>
    </div>
    <script>
    function showTab(tabId, btn) {
    // Hide all content
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => tab.style.display = 'none');

    // Remove active from all buttons
    const buttons = document.querySelectorAll('.tabs button');
    buttons.forEach(b => b.classList.remove('active'));

    // Show selected tab
    document.getElementById(tabId).style.display = 'block';

    // Highlight active button
    btn.classList.add('active');
    }

    // Show default tab on page load
    window.onload = function() {
    const firstButton = document.querySelector('.tabs button');
    firstButton.click();
    };
</script>
</body>

</html>
