<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .container {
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
            background-color: #f8f9fa;
        }

        .header {
            padding: 30px 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 30px;
            background-color: #fff;
            margin: 0 -60px 30px -60px;
            padding-left: 60px;
            padding-right: 60px;
        }

        .header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
        }

        .breadcrumb {
            color: #666;
            font-size: 14px;
        }

        /* Settings Sections */
        .settings-section {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .section-header {
            background-color: #f8f9fa;
            padding: 20px 30px;
            border-bottom: 1px solid #eee;
        }

        .section-header h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 5px;
        }

        .section-header p {
            color: #666;
            font-size: 14px;
        }

        .section-content {
            padding: 30px;
        }

        /* Controls */
        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-filter {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 10px 15px 10px 40px;
            border: 1px solid #ddd;
            border-radius: 6px;
            width: 300px;
            font-size: 14px;
        }

        .search-box::before {
            content: "🔍";
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .filter-dropdown {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: #fff;
            font-size: 14px;
            cursor: pointer;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #3BB44A;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2a8f3a;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #545b62;
        }

        .btn-outline {
            background-color: transparent;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-outline:hover {
            background-color: #f8f9fa;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
        }

        th {
            background-color: #f8f9fa;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #eee;
            font-size: 14px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #3BB44A;
        }

        input:checked + .slider:before {
            transform: translateX(26px);
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-active {
            background-color: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 0;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .modal-header {
            padding: 20px 30px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            color: #333;
        }

        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
        }

        .close:hover {
            color: #000;
        }

        .modal-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                order: 2;
            }
            
            .main-content {
                padding: 0 20px;
                order: 1;
            }
            
            .header {
                margin: 0 -20px 20px -20px;
                padding-left: 20px;
                padding-right: 20px;
            }
            
            .controls {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-filter {
                flex-direction: column;
            }
            
            .search-box input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php
        include "../includes/components/navbar.php";
        ?>
    <div class="container">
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
            <div class="header">
                <h1>Settings</h1>
                <div class="breadcrumb">Admin / Settings</div>
            </div>

            <!-- System Settings Section -->
            <div class="settings-section">
                <div class="section-header">
                    <h2>System Settings</h2>
                    <p>Configure global application settings and parameters</p>
                </div>
                <div class="section-content">
                    <div class="controls">
                        <div class="search-filter">
                            <div class="search-box">
                                <input type="text" placeholder="Search settings...">
                            </div>
                        </div>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Key</th>
                                    <th>Value</th>
                                    <th>Description</th>
                                    <th>Last Updated</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>commission_rate_cook</td>
                                    <td>15.00%</td>
                                    <td>Commission rate charged to cooks per order</td>
                                    <td>2024-01-15 10:30:00</td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editSetting(1)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Reset</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>commission_rate_delivery</td>
                                    <td>10.00%</td>
                                    <td>Commission rate charged to delivery agents per order</td>
                                    <td>2024-01-15 10:30:00</td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editSetting(2)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Reset</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>default_delivery_fee</td>
                                    <td>$5.00</td>
                                    <td>Default delivery fee for orders</td>
                                    <td>2024-01-14 15:45:00</td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editSetting(3)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Reset</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>free_delivery_threshold</td>
                                    <td>$50.00</td>
                                    <td>Minimum order amount for free delivery</td>
                                    <td>2024-01-14 15:45:00</td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editSetting(4)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Reset</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>max_delivery_distance</td>
                                    <td>25 km</td>
                                    <td>Maximum delivery distance allowed</td>
                                    <td>2024-01-13 09:20:00</td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editSetting(5)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Reset</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>order_cancellation_time</td>
                                    <td>30 minutes</td>
                                    <td>Time limit for order cancellation</td>
                                    <td>2024-01-13 09:20:00</td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editSetting(6)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Reset</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>app_maintenance_mode</td>
                                    <td>
                                        <label class="toggle-switch">
                                            <input type="checkbox">
                                            <span class="slider"></span>
                                        </label>
                                    </td>
                                    <td>Enable/disable application maintenance mode</td>
                                    <td>2024-01-12 14:15:00</td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editSetting(7)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Reset</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Delivery Fee Rates Section -->
            <div class="settings-section">
                <div class="section-header">
                    <h2>Delivery Fee Rates</h2>
                    <p>Manage distance-based delivery fee structure</p>
                </div>
                <div class="section-content">
                    <div class="controls">
                        <div class="search-filter">
                            <div class="search-box">
                                <input type="text" placeholder="Search delivery rates...">
                            </div>
                            <select class="filter-dropdown">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <button class="btn btn-primary" onclick="addDeliveryRate()">Add New Rate</button>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Distance From (km)</th>
                                    <th>Distance To (km)</th>
                                    <th>Base Fee</th>
                                    <th>Per Km Fee</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>0</td>
                                    <td>5</td>
                                    <td>$3.00</td>
                                    <td>$0.50</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editDeliveryRate(1)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Deactivate</button>
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>5</td>
                                    <td>10</td>
                                    <td>$4.00</td>
                                    <td>$0.75</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editDeliveryRate(2)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Deactivate</button>
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>10</td>
                                    <td>15</td>
                                    <td>$5.00</td>
                                    <td>$1.00</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editDeliveryRate(3)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Deactivate</button>
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>15</td>
                                    <td>20</td>
                                    <td>$6.00</td>
                                    <td>$1.25</td>
                                    <td><span class="status-badge status-inactive">Inactive</span></td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editDeliveryRate(4)">Edit</button>
                                        <button class="btn btn-primary btn-sm">Activate</button>
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>20</td>
                                    <td>25</td>
                                    <td>$7.00</td>
                                    <td>$1.50</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="editDeliveryRate(5)">Edit</button>
                                        <button class="btn btn-secondary btn-sm">Deactivate</button>
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit System Setting Modal -->
    <div id="editSettingModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit System Setting</h3>
                <span class="close" onclick="closeModal('editSettingModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label>Setting Key</label>
                        <input type="text" value="commission_rate_cook" readonly>
                    </div>
                    <div class="form-group">
                        <label>Value</label>
                        <input type="text" value="15.00%" placeholder="Enter setting value">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea placeholder="Enter setting description">Commission rate charged to cooks per order</textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('editSettingModal')">Cancel</button>
                <button class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Add/Edit Delivery Rate Modal -->
    <div id="deliveryRateModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Delivery Rate</h3>
                <span class="close" onclick="closeModal('deliveryRateModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Distance From (km)</label>
                            <input type="number" step="0.1" placeholder="0">
                        </div>
                        <div class="form-group">
                            <label>Distance To (km)</label>
                            <input type="number" step="0.1" placeholder="5">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Base Fee ($)</label>
                            <input type="number" step="0.01" placeholder="3.00">
                        </div>
                        <div class="form-group">
                            <label>Per Km Fee ($)</label>
                            <input type="number" step="0.01" placeholder="0.50">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('deliveryRateModal')">Cancel</button>
                <button class="btn btn-primary">Save Rate</button>
            </div>
        </div>
    </div>

    <!-- <script>
        function editSetting(id) {
            document.getElementById('editSettingModal').style.display = 'block';
        }

        function addDeliveryRate() {
            document.querySelector('#deliveryRateModal h3').textContent = 'Add New Delivery Rate';
            document.getElementById('deliveryRateModal').style.display = 'block';
        }

        function editDeliveryRate(id) {
            document.querySelector('#deliveryRateModal h3').textContent = 'Edit Delivery Rate';
            document.getElementById('deliveryRateModal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script> -->
</body>
</html>
