<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="/homeplate/assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/settings.css">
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
    <div class="container">
        <?php
        include "../includes/components/sidebar.php";
        ?> 

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Settings</h1>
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
                        <?php
                            include "../includes/components/pagination.php";
                        ?>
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
                        <?php
                            include "../includes/components/pagination.php";
                        ?>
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
