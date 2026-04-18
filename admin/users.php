<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate Admin - Users</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/users.css">
</head>
<body>
      <?php
          require_once __DIR__ . '/../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("admin")) {
            header("Location: ../login/");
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
            <?php $activeTab = $_GET['tab'] ?? 'customer'; ?>
            <?php
                $q = $_GET['qCustomer'] ?? $_GET['qCook'] ?? $_GET['qDelivery'] ?? $_GET['qAdmin'] ?? '';
                $limit = 20;
                $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
                $page = max(1, $page);
                $offset = ($page - 1) * $limit;
            ?>
            <div class="tabs">
                <button class="tab <?php echo $activeTab === 'customer' ? 'active' : ''; ?>" data-tab="customer" onclick="showTab('customer', this)">Customers</button>
                <button class="tab <?php echo $activeTab === 'cook' ? 'active' : ''; ?>" data-tab="cook" onclick="showTab('cook', this)">Cooks</button>
                <button class="tab <?php echo $activeTab === 'delivery' ? 'active' : ''; ?>" data-tab="delivery" onclick="showTab('delivery', this)">Delivery Agents</button>
                <button class="tab <?php echo $activeTab === 'admin' ? 'active' : ''; ?>" data-tab="admin" onclick="showTab('admin', this)">Admin</button>
            </div>

            <!-- Customers Tab -->
            <div id="customer" class="tab-content <?php echo $activeTab === 'customer' ? 'active' : ''; ?>" style="<?php echo $activeTab === 'customer' ? 'display: block;' : 'display: none;'; ?>">
                <div class="table-controls">
                    <input type="text" id="searchUsersCustomer" class="search-box" placeholder="Search customers..." value="<?= $_GET['q'] ?? ''?>">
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
                                if ($activeTab === 'customer') {
                                    $filters = ['q' => $q];
                                    $totalRows = $admin->countAll($filters);
                                    $result = $admin->getAll($filters, $limit, $offset);
                                } else {
                                    $result = ['success' => true, 'data' => []];
                                }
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
                                        
                                        
                                        // Determine ban button text
                                        $banButtonText = $row['is_banned'] ? 'Unban' : 'Ban';
                                        $banButtonClass = $row['is_banned'] ? 'btn-action btn-primary' : 'btn-action btn-secondary';
                                        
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
                                                        <button class='$banButtonClass'>$banButtonText</button>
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
                if ($activeTab === 'customer') {
                    include "../includes/components/pagination.php";
                }
                ?>
            </div>

            <!-- Cooks Tab -->
            <div id="cook" class="tab-content <?php echo $activeTab === 'cook' ? 'active' : ''; ?>" style="<?php echo $activeTab === 'cook' ? 'display: block;' : 'display: none;'; ?>">
                <div class="table-controls">
                    <input type="text" id="searchUsersCook" class="search-box" placeholder="Search cooks...">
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
                        <?php
                            require_once __DIR__ . '/../includes/Users/Chef.php';
                            $chef = new Chef();
                            if ($activeTab === 'cook') {
                                $filters = ['q' => $q];
                                $totalRows = $chef->countAllChefs($filters);
                                $result = $chef->getAllChefsFiltered($filters, $limit, $offset);
                            } else {
                                $result = ['success' => true, 'data' => []];
                            }
                            if ($result['success']) {
                                $result = $result["data"];
                                foreach($result as $row) {
                                    // Profile image handling
                                    $profileImage = $row['profile_image'] ? 
                                        "<img src='../assets/img/{$row['profile_image']}' alt='Profile' class='profile-img'>" : 
                                        "<img src='/placeholder.svg?height=40&width=40' alt='Profile' class='profile-img'>";
                                    
                                    // Determine ban button text
                                    $banButtonText = $row['is_banned'] ? 'Unban' : 'Ban';
                                    $banButtonClass = $row['is_banned'] ? 'btn-action btn-primary' : 'btn-action btn-secondary';
                                    
                                    // Status badge (you can add more logic here based on hygiene_status or other fields)
                                    $hStatus = $row['hygiene_inspection_status'] ?? 'pending';
                                    $hCert = htmlspecialchars($row['hygiene_certificate'] ?? '', ENT_QUOTES);
                                    $hDisplay = ucfirst($hStatus);
                                    $hClass = ($hStatus === 'approved') ? 'status-active' : 'status-inactive'; // Inactive often used for pending/warning in this template
                                    
                                    $hygieneStatus = "<span class='status-badge $hClass' style='cursor:pointer;' onclick='openHygieneModal({$row['id']}, \"$hCert\", \"$hStatus\")'>$hDisplay</span>";
                                    $rating = '<span class="rating">★★★★☆ 4.2</span>';
                                    $balance = 'Rs. 0.00'; // You can calculate this from cook_earnings if needed
                                    
                                    $statusClass = 'status-active';
                                    $statusText = 'Active';
                                    if ($row['is_banned']) {
                                        $statusClass = 'status-banned';
                                        $statusText = 'Banned';
                                    } elseif (!$row['is_active']) {
                                        $statusClass = 'status-inactive';
                                        $statusText = 'Inactive';
                                    }
                                    
                                    echo "
                                        <tr>
                                            <td>{$row['id']}</td>
                                            <td>$profileImage</td>
                                            <td>{$row['first_name']}</td>
                                            <td>{$row['last_name']}</td>
                                            <td>{$row['business_name']}</td>
                                            <td>{$row['email']}</td>
                                            <td>{$row['phone']}</td>
                                            <td>$hygieneStatus</td>
                                            <td>$rating</td>
                                            <td>$balance</td>
                                            <td><span class='status-badge $statusClass'>$statusText</span></td>
                                            <td>
                                                <div class='action-buttons'>
                                                    <button class='btn-action btn-edit'
                                                        data-bio='" . htmlspecialchars($row['bio'] ?? '', ENT_QUOTES) . "'
                                                        data-specialties='" . htmlspecialchars($row['specialties'] ?? '', ENT_QUOTES) . "'
                                                        data-experience='" . htmlspecialchars($row['experience_years'] ?? '', ENT_QUOTES) . "'
                                                        data-address='" . htmlspecialchars($row['kitchen_address'] ?? '', ENT_QUOTES) . "'
                                                    >Edit</button>
                                                    <button class='btn-action btn-delete'>Delete</button>
                                                    <button class='$banButtonClass'>$banButtonText</button>
                                                    <button class='btn-action btn-secondary'>Change Password</button>
                                                </div>
                                            </td>
                                        </tr>
                                    ";
                                }
                            } else {
                                echo "<tr><td colspan='12'>No chefs found.</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>

               <?php
                if ($activeTab === 'cook') {
                    include "../includes/components/pagination.php";
                }
                ?>
            </div>

            <!-- Delivery Agents Tab -->
            <div id="delivery" class="tab-content <?php echo $activeTab === 'delivery' ? 'active' : ''; ?>" style="<?php echo $activeTab === 'delivery' ? 'display: block;' : 'display: none;'; ?>">
                <div class="table-controls">
                    <input type="text" id="searchUsersDelivery" class="search-box" placeholder="Search delivery agents...">
                    <button class="btn-primary" id="btn-add-delivery">Add Delivery Agent</button>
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
                            <th>Vehicle</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            require_once __DIR__ . '/../includes/Users/Driver.php';
                            $driver = new Driver();
                            if ($activeTab === 'delivery') {
                                $filters = ['q' => $q];
                                $totalRows = $driver->countAllDrivers($filters);
                                $result = $driver->getAllDrivers($filters, $limit, $offset);
                            } else {
                                $result = ['success' => true, 'data' => []];
                            }
                            
                            if ($result['success']) {
                                foreach ($result['data'] as $row) {
                                    // Profile image
                                    $profileImage = isset($row['profile_image']) && $row['profile_image'] ? 
                                        "<img src='../assets/img/{$row['profile_image']}' alt='Profile' class='profile-img'>" : 
                                        "<img src='../assets/img/avatar.png' alt='Profile' class='profile-img'>";
                                    
                                    // Status badge
                                    $statusClass = 'status-offline';
                                    $statusText = 'Offline';
                                    if ($row['is_online'] == 1) {
                                        $statusClass = 'status-online';
                                        $statusText = 'Online';
                                    }
                                    if ($row['is_banned']) {
                                        $statusClass = 'status-banned';
                                        $statusText = 'Banned';
                                    }
                                    
                                    // Ban button
                                    $banButtonText = $row['is_banned'] ? 'Unban' : 'Ban';
                                    $banButtonClass = $row['is_banned'] ? 'btn-action btn-primary' : 'btn-action btn-secondary';
                                    
                                    echo "
                                        <tr>
                                            <td>{$row['id']}</td>
                                            <td>$profileImage</td>
                                            <td>{$row['first_name']}</td>
                                            <td>{$row['email']}</td>
                                            <td>{$row['phone']}</td>
                                            <td>{$row['total_deliveries']}</td>
                                            <td>Rs. {$row['account_balance']}</td>
                                            <td><span class='rating'>{$row['rating_average']}</span></td>
                                            <td>{$row['vehicle_type']}</td>
                                            <td><span class='status-badge $statusClass'>$statusText</span></td>
                                            <td>
                                                <div class='action-buttons'>
                                                    <button class='btn-action btn-edit'
                                                        data-last-name='" . htmlspecialchars($row['last_name'] ?? '', ENT_QUOTES) . "'
                                                        data-user-id='{$row['user_id']}'
                                                    >Edit</button>
                                                    <button class='btn-action btn-delete'>Delete</button>
                                                    <button class='$banButtonClass'>$banButtonText</button>
                                                    <button class='btn-action btn-secondary'>Change Password</button>
                                                </div>
                                            </td>
                                        </tr>
                                    ";
                                }
                            } else {
                                echo "<tr><td colspan='11'>No delivery agents found.</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>

                <?php
                if ($activeTab === 'delivery') {
                    include "../includes/components/pagination.php";
                }
                ?>
            </div>

            

            
            <!-- Admins Tab -->
             <div id="admin" class="tab-content <?php echo $activeTab === 'admin' ? 'active' : ''; ?>" style="<?php echo $activeTab === 'admin' ? 'display: block;' : 'display: none;'; ?>">
                <div class="table-controls">
                    <input type="text" id="searchUsersAdmin" class="search-box" placeholder="Search admins...">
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
                                if ($activeTab === 'admin') {
                                    $filters = ['q' => $q];
                                    $totalRows = $admin->countAllAdminProfiles($filters);
                                    $result = $admin->getAllAdminProfiles($filters, $limit, $offset);
                                } else {
                                    $result = ['success' => true, 'data' => []];
                                }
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

                                        $rowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                                      echo "<tr>
                                            <td>{$row['id']}</td>
                                            <td>{$row['username']}</td>
                                            <td>{$row['email']}</td>
                                            <td>{$row['phone']}</td>
                                            <td>
                                                <div class='action-buttons'>
                                                    <button class='btn-action btn-edit' onclick='openEditAdminModal($rowData)'>Edit</button>
                                                    <button class='btn-action btn-delete' onclick='deleteAdmin({$row['id']})'>Delete</button>
                                                    <button class='btn-action btn-secondary' onclick='openChangePasswordModal({$row['id']})'>Change Password</button>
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
                if ($activeTab === 'admin') {
                    include "../includes/components/pagination.php";
                }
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
    function showTab(tabId, btn, options) {
        options = options || {};
        var navigate = options.navigate !== false;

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

        if (navigate) {
            // Persist tab in URL (server-side filtering expects this param)
            const url = new URL(window.location);
            url.search = ""
            url.searchParams.set('tab', tabId);
            // Reset to first page whenever tab changes
            url.searchParams.set('page', '1');
            window.location.href = url.toString();
        }
    }

    // Show default tab on page load without re-navigating (avoids refresh loop)
    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab');
        if (tab) {
            const btn = document.querySelector('.tabs button[data-tab="' + tab + '"]');
            if (btn) { showTab(tab, btn, { navigate: false }); return; }
        }
        const firstButton = document.querySelector('.tabs button');
        if (firstButton) showTab(firstButton.getAttribute('data-tab'), firstButton, { navigate: false });
    };
    </script>
<script src="../assets/js/admin/table-filters.js"></script>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.initTableFilters !== 'function') return;
        window.initTableFilters({
            bindings: [
                { selector: '#searchUsersCustomer', param: 'qCustomer' },
                { selector: '#searchUsersCook', param: 'qCook' },
                { selector: '#searchUsersDelivery', param: 'qDelivery' },
                { selector: '#searchUsersAdmin', param: 'qAdmin' }
            ],
            debounceMs: 350
        });
    });
</script>
<script src="../assets/js/admin/admin-hanndle.js"></script>
<script src="../assets/js/admin/handle-customerTab.js"></script>
<script src="../assets/js/admin/handle-chefTab.js"></script>
<script src="../assets/js/admin/handle-deliveryTab.js"></script>
<script src="../assets/js/validation.js"></script>
<script src="../assets/js/customer-modal.js"></script>
</body>

</html>
