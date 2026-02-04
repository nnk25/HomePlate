<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deliveries - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/deliveries.css">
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
            <div class="page-header">
                <h1 class="page-title">Delivery Agents Management</h1>
            </div>

            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-row">
                    <div class="search-box">
                        <input type="text" placeholder="Search by name, phone, or ID...">
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select>
                            <option value="">All</option>
                            <option value="online">Online</option>
                            <option value="offline">Offline</option>
                        </select>
                    </div>
                    <button class="add-btn" type="button">Add New Agent</button>
                </div>
            </div>

            <!-- Delivery Agents Tab -->
            <div id="delivery" class="tab-content">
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
                                                        <button class='btn btn-edit' onclick='openEditModal({$row['id']})'>Edit</button>
                                                        <button class='btn btn-delete' onclick='openDeleteModal({$row['id']})'>Delete</button>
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
        </main>
    </div>

    <!-- Add Delivery Agent Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Add New Delivery Agent</h2>
                <span class="close" onclick="closeModal('addModal')">&times;</span>
            </div>
            <form id="addDeliveryForm">
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input id="first_name" type="text" class="form-input" name="first_name" placeholder="Enter first name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <input id="last_name" type="text" class="form-input" name="last_name" placeholder="Enter last name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input id="phone" type="tel" class="form-input" name="phone" placeholder="Enter phone number" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input id="email" type="email" class="form-input" name="email" placeholder="Enter email" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input id="password" type="password" class="form-input" name="password" placeholder="Enter password" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input id="Confirm_password" type="password" class="form-input" name="Confirm_password" placeholder="Confirm password" required>
                </div>  
                <div class="form-group">
                    <label class="form-label">Profile Image (optional)</label>
                    <input id="profile_image" type="file" class="form-file" name="profile_image" accept="image/*">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn-primary" onclick="createDeliveryAgent()">Add Agent</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Delivery Agent Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Delivery Agent</h2>
                <span class="close" onclick="closeModal('editModal')">&times;</span>
            </div>
            <form id="editDeliveryForm">
                <input type="hidden" name="id" />
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-input" name="first_name" placeholder="Enter first name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-input" name="last_name" placeholder="Enter last name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-input" name="phone" placeholder="Enter phone number" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Total Deliveries</label>
                    <input type="number" class="form-input" name="total_deliveries" placeholder="Enter total deliveries">
                </div>
                <div class="form-group">
                    <label class="form-label">Rating</label>
                    <input type="number" step="0.01" min="0" max="5" class="form-input" name="rating" placeholder="Enter rating (0-5)">
                </div>
                <div class="form-group">
                    <label class="form-label">Balance</label>
                    <input type="number" step="0.01" class="form-input" name="balance" placeholder="Enter balance">
                </div>
                <div class="form-group">
                    <label class="form-label">Upload Image (optional)</label>
                    <input type="file" class="form-file" name="profile_image" accept="image/*">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                    <button type="submit" class="btn-primary" onclick="editDeliveryAgent()">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Delivery Agent Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Delete Delivery Agent</h2>
                <span class="close" onclick="closeModal('deleteModal')">&times;</span>
            </div>
            <div style="padding: 20px;">
                <p style="margin-bottom: 20px; font-size: 16px;">Are you sure you want to delete this delivery agent? This action cannot be undone.</p>
                <input type="hidden" id="delete_id">
                <div class="modal-actions" style="border-top: none;">
                    <button type="button" class="btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
                    <button type="button" class="btn-primary" style="background-color: #dc3545;" onclick="deleteDeliveryAgent()">Delete</button>
                </div>
            </div>
        </div>
    </div>

   <!--   Toggle Status Modal 
    <div class="modal" id="toggleModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Toggle Delivery Agent Status</h2>
                <span class="close" onclick="closeModal('toggleModal')">&times;</span>
            </div>
            <div style="padding: 20px;">
                <p id="toggle_message" style="margin-bottom: 20px; font-size: 16px;">Are you sure you want to change the status of this delivery agent?</p>
                <input type="hidden" id="toggle_id">
                <div class="modal-actions" style="border-top: none;">
                    <button type="button" class="btn-secondary" onclick="closeModal('toggleModal')">Cancel</button>
                    <button type="button" class="btn-primary">Confirm</button>
                </div>
            </div>
        </div>
    </div> -->

    <script>
        // Open Add Modal
        document.querySelector('.add-btn').addEventListener('click', function() {
            document.getElementById('addModal').style.display = 'block';
        });

        // Open Delete Modal
        function openDeleteModal(id) {
            document.getElementById('deleteModal').style.display = 'block';
            document.getElementById('delete_id').value = id;
        }

        // Open Toggle Modal
        function openToggleModal(id) {
            document.getElementById('toggleModal').style.display = 'block';
            document.getElementById('toggle_id').value = id;
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        });
    </script>

<script src="../assets/js/admin-deliveries.js"></script>
</body>
</html>
