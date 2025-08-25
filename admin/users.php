<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate Admin - Users</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: white;
            color: black;
            line-height: 1.6;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Navigation */
        .sidebar {
            width: 250px;
            background-color: #f8f9fa;
            border-right: 1px solid #e9ecef;
           
        }

        .sidebar nav ul {
            list-style: none;
        }

        

        .sidebar nav a {
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.2s;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background-color: #3BB44A;
            color: white;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 0 60px;
        }

        .page-header {
            padding: 30px 0;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }

        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 30px;
        }

        .tab {
            padding: 15px 30px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 500;
            color: #666;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.2s;
        }

        .tab.active {
            color: #3BB44A;
            border-bottom-color: #3BB44A;
        }

        .tab:hover {
            color: #3BB44A;
        }

        /* Tab Content */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Search and Add User Section */
        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-box {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            width: 300px;
        }

        .btn-primary {
            background-color: #3BB44A;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-primary:hover {
            background-color: #2a8f37;
        }

        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .data-table th {
            background-color: #f8f9fa;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 1px solid #e9ecef;
        }

        .data-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #e9ecef;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .data-table tbody tr:hover {
            background-color: #e9ecef;
        }

        /* Profile Images */
        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            background-color: #d4edda;
            color: #155724;
        }

        .status-banned {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-edit {
            background-color: #3BB44A;
            color: white;
        }

        .btn-edit:hover {
            background-color: #2a8f37;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 30px;
            gap: 10px;
        }

        .pagination button {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background: white;
            color: #333;
            border-radius: 4px;
            cursor: pointer;
        }

        .pagination button:hover,
        .pagination button.active {
            background-color: #3BB44A;
            color: white;
            border-color: #3BB44A;
        }

        /* Rating Stars */
        .rating {
            color: #ffc107;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                padding: 0 20px;
            }
            
            .table-controls {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .search-box {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php
        include "../includes/components/navbar.php";
        ?>
    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="#" class="active">Users</a></li>
                    <li><a href="category.php">Categories</a></li>
                    <li><a href="complaints.php">Complaints</a></li>
                    <li><a href="orders.php">Orders</a></li>
                    <li><a href="settings.php">Settings</a></li>
                </ul>
            </nav>
        </aside>
       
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

                <div class="pagination">
                    <button>Previous</button>
                    <button class="active">1</button>
                    <button>2</button>
                    <button>3</button>
                    <button>Next</button>
                </div>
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

                <div class="pagination">
                    <button>Previous</button>
                    <button class="active">1</button>
                    <button>2</button>
                    <button>3</button>
                    <button>Next</button>
                </div>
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

                <div class="pagination">
                    <button>Previous</button>
                    <button class="active">1</button>
                    <button>2</button>
                    <button>3</button>
                    <button>Next</button>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
