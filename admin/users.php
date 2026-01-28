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
          require_once __DIR__ . '/../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("admin")) {
            header("Location: index.php");
            exit;
        }
    ?>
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
                <button class="tab active" data-tab="customer" onclick="showTab('customer', this)">Customers</button>
                <button class="tab" data-tab="cook" onclick="showTab('cook', this)">Cooks</button>
                <button class="tab" data-tab="delivery" onclick="showTab('delivery', this)">Delivery Agents</button>
                <button class="tab" data-tab="admin" onclick="showTab('admin', this)">Admin</button>
            </div>

            <!-- Customers Tab -->
            <div id="customer" class="tab-content active">
                <div class="table-controls">
                    <input type="text" class="search-box" placeholder="Search customers...">
                    <button class="btn-primary" id="btn-add-customer" type="button">Add Customer</button>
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
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                            <?php
                                require_once __DIR__ . '/../config.php';
                                require_once __DIR__ . '/../includes/Users/Customer.php';
                                $admin = new Customer();
                                $result = $admin->getAll();
                                if ($result['success']) {
                                    $i = 0;
                                    $result = $result["data"];
                                    foreach($result as $row) {
                                        
                                        
                                        // Determine status based on database values
                                        $statusClass = 'status-active';
                                        $statusText = 'Active';
                                        
                                        if ($row['is_banned']) {
                                            $statusClass = 'status-banned';
                                            $statusText = 'Banned';
                                        } elseif (!$row['is_active']) {
                                            $statusClass = 'status-inactive';
                                            $statusText = 'Inactive';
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
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Deliveries</th>
                            <th>Balance</th>
                            <th>Rating</th>
                            <th>Vehicle Info</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            include_once __DIR__ . '/../config.php';
                            include_once __DIR__ . '/../includes/Users/driver.php';

                            $driver = new Driver();
                            $result = $driver->getAllDrivers();

                            if($result['success']){
                                foreach($result['data'] as $row){

                                    if($row['is_online'] == 1) {
                                        $statusBadge = 'status-badge status-online';
                                    } else {
                                        $statusBadge = 'status-badge status-offline';
                                    }
                                    echo "<tr>
                                                <td>{$row['id']}</td>
                                                <td><img src='../assets/img/avatar.png' alt='Profile' class='profile-img'></td>
                                                <td>{$row['first_name']}</td>
                                                <td>{$row['email']}</td>
                                                <td>{$row['phone']}</td>
                                                <td>{$row['total_deliveries']}</td>
                                                <td>{$row['account_balance']}</td>
                                                <td><span class='rating'>⭐ {$row['rating_average']}</span></td>
                                                <td>{$row['vehicle_type']}</td>
                                                <td><span class='$statusBadge'>Online</span></td>
                                                
                                                <td>
                                                    <div class='action-buttons'>
                                                        <button class='btn-action btn-edit' onclick='openEditModal(1)'>Edit</button>
                                                        <button class='btn-action btn-delete' onclick='openDeleteModal(1)'>Delete</button>
                                                    </div>
                                                </td>
                                        </tr>";
                                }
                            }


                        ?>   
                    </tbody>
                </table>

                <?php
                include "../includes/components/pagination.php";
                ?>
            </div>
            
            <!-- Admins Tab -->
             <div id="admin" class="tab-content">
                <div class="table-controls">
                    <input type="text" class="search-box" placeholder="Search admins...">
                    <button class="btn-primary" id="btn-add-admin" type="button" onclick="showModal('addAdminModal')">Add Admin</button>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                          require_once __DIR__ . '/../includes/Users/Admin.php';
                          $admin = new Admin();
                                $result = $admin->getAllAdminProfiles();
                                if ($result['success']) {
                                    $i = 0;
                                    $result = $result["data"];
                                    foreach($result as $row) {
                                        
                                        
                                        // Determine status based on database values
                                        $statusClass = 'status-active';
                                        $statusText = 'Active';
                                        
                                        if ($row['is_banned']) {
                                            $statusClass = 'status-banned';
                                            $statusText = 'Banned';
                                        } elseif (!$row['is_active']) {
                                            $statusClass = 'status-inactive';
                                            $statusText = 'Inactive';
                                        }

                                      echo "<tr>
                                            <td>{$row['id']}</td>
                                            <td>{$row['username']}</td>
                                            <td>{$row['email']}</td>
                                            <td>{$row['phone']}</td>
                                            <td>
                                                <div class='action-buttons'>
                                                    <button class='btn-action btn-edit' data-id='{$row['id']}'>Edit</button>
                                                    <button class='btn-action btn-delete' data-id='{$row['id']}' onclick='deleteAdmin({$row['id']})'>Delete</button>
                                                    <button class='btn-action btn-secondary' data-id='{$row['id']}'>Change Password</button>
                                                </div>
                                            </td>
                                        </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>No admin users found.</td></tr>";
                            }
                            ?>
                    </tbody>
                </table>

                <?php
                include "../includes/components/pagination.php";
                ?>
            </div>

        </main>
    </div>

    <div class="modal" id="addAdminModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Add Admin</h2>
            </div>
            <form id="adminForm">
                <div class="form-group">
                    <label class="form-label">Admin Name</label>
                    <input id="admin-name" type="text" class="form-input" name="name" placeholder="Enter admin name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone number</label>
                    <input id="admin-phone" type="text" class="form-input" name="phone" placeholder="Enter phone number" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input id="admin-email" type="text" class="form-input" name="email" placeholder="Enter email" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input id="admin-password" type="password" class="form-input" name="password" placeholder="Enter password" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input id="admin-confirm-password" type="password" class="form-input" name="confirm_password" placeholder="Confirm password" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" data-close="edit" onclick="closeModal('addAdminModal')">Cancel</button>
                    <button type="submit" class="btn-primary" onclick="createAdmin()">Add</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function showTab(tabId, btn) {
        // Hide all content and remove active class
        const contents = document.querySelectorAll('.tab-content');
        contents.forEach(tab => {
            tab.classList.remove('active');
            tab.style.display = 'none';
        });

        // Remove active from all buttons
        const buttons = document.querySelectorAll('.tabs button');
        buttons.forEach(b => b.classList.remove('active'));

        // Show selected tab and mark active
        const target = document.getElementById(tabId);
        if (target) {
            target.classList.add('active');
            target.style.display = 'block';
        }

        // Highlight active button
        if (btn) btn.classList.add('active');
    }

    // Show default tab on page load
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            if (tab) {
                const btn = document.querySelector('.tabs button[data-tab="' + tab + '"]');
                if (btn) { showTab(tab, btn); return; }
            }
            const firstButton = document.querySelector('.tabs button');
            if (firstButton) showTab(firstButton.getAttribute('data-tab'), firstButton);
        };
</script>
<script src="../assets/js/admin-hanndle.js"></script>
<script src="../assets/js/handle-customerTab.js"></script>
<script src="../assets/js/customer-modal.js"></script>
</body>

</html>
