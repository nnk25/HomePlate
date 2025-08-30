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
                <button class="tab active">Customers</button>
                <button class="tab">Cooks</button>
                <button class="tab">Delivery Agents</button>
            </div>

            <!-- Customers Tab -->
            <div class="tab-content active">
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
                        <tr>
                            <td>001</td>
                            <td><img src="/placeholder.svg?height=40&width=40" alt="Profile" class="profile-img"></td>
                            <td>John</td>
                            <td>Doe</td>
                            <td>john.doe@email.com</td>
                            <td>(555) 123-4567</td>
                            <td>New York, NY, USA</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>2024-01-15</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-edit">Edit</button>
                                    <button class="btn-action btn-delete">Delete</button>
                                    <button class="btn-action btn-secondary">Ban</button>
                                    <button class="btn-action btn-secondary">Change Password</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>002</td>
                            <td><img src="/placeholder.svg?height=40&width=40" alt="Profile" class="profile-img"></td>
                            <td>Jane</td>
                            <td>Smith</td>
                            <td>jane.smith@email.com</td>
                            <td>(555) 987-6543</td>
                            <td>Los Angeles, CA, USA</td>
                            <td><span class="status-badge status-banned">Banned</span></td>
                            <td>2024-01-10</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-edit">Edit</button>
                                    <button class="btn-action btn-delete">Delete</button>
                                    <button class="btn-action btn-secondary">Unban</button>
                                    <button class="btn-action btn-secondary">Change Password</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <?php
                include "../includes/components/pagination.php";
                ?>
            </div>

            <!-- Cooks Tab -->
            <div class="tab-content">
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
            <div class="tab-content">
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
</body>

</html>
