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

            <!-- Deliveries Table -->
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Total Deliveries</th>
                            <th>Rating</th>
                            <th>Balance</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Dummy Data Row 1 -->
                        <tr>
                            <td>1</td>
                            <td><img src="../assets/img/avatar.png" alt="Profile" class="profile-img"></td>
                            <td>John Smith</td>
                            <td>555-1234</td>
                            <td><span class="status-badge status-online">Online</span></td>
                            <td>145</td>
                            <td><span class="rating">⭐ 4.85</span></td>
                            <td>$523.50</td>
                            <td>2024-01-15 10:30:00</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit" onclick="openEditModal(1)">Edit</button>
                                    <button class="btn btn-delete" onclick="openDeleteModal(1)">Delete</button>
                                    <button class="btn btn-toggle" onclick="openToggleModal(1)">Toggle</button>
                                </div>
                            </td>
                        </tr>

                        <!-- Dummy Data Row 2 -->
                        <tr>
                            <td>2</td>
                            <td><img src="../assets/img/avatar.png" alt="Profile" class="profile-img"></td>
                            <td>Sarah Johnson</td>
                            <td>555-5678</td>
                            <td><span class="status-badge status-online">Online</span></td>
                            <td>203</td>
                            <td><span class="rating">⭐ 4.92</span></td>
                            <td>$789.25</td>
                            <td>2024-01-10 09:15:00</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit" onclick="openEditModal(2)">Edit</button>
                                    <button class="btn btn-delete" onclick="openDeleteModal(2)">Delete</button>
                                    <button class="btn btn-toggle" onclick="openToggleModal(2)">Toggle</button>
                                </div>
                            </td>
                        </tr>

                        <!-- Dummy Data Row 3 -->
                        <tr>
                            <td>3</td>
                            <td><img src="../assets/img/avatar.png" alt="Profile" class="profile-img"></td>
                            <td>Michael Brown</td>
                            <td>555-9012</td>
                            <td><span class="status-badge status-offline">Offline</span></td>
                            <td>87</td>
                            <td><span class="rating">⭐ 4.65</span></td>
                            <td>$342.00</td>
                            <td>2024-02-01 14:20:00</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit" onclick="openEditModal(3)">Edit</button>
                                    <button class="btn btn-delete" onclick="openDeleteModal(3)">Delete</button>
                                    <button class="btn btn-toggle" onclick="openToggleModal(3)">Toggle</button>
                                </div>
                            </td>
                        </tr>

                        <!-- Dummy Data Row 4 -->
                        <tr>
                            <td>4</td>
                            <td><img src="../assets/img/avatar.png" alt="Profile" class="profile-img"></td>
                            <td>Emily Davis</td>
                            <td>555-3456</td>
                            <td><span class="status-badge status-online">Online</span></td>
                            <td>298</td>
                            <td><span class="rating">⭐ 4.98</span></td>
                            <td>$1,245.75</td>
                            <td>2023-12-05 08:00:00</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit" onclick="openEditModal(4)">Edit</button>
                                    <button class="btn btn-delete" onclick="openDeleteModal(4)">Delete</button>
                                    <button class="btn btn-toggle" onclick="openToggleModal(4)">Toggle</button>
                                </div>
                            </td>
                        </tr>

                        <!-- Dummy Data Row 5 -->
                        <tr>
                            <td>5</td>
                            <td><img src="../assets/img/avatar.png" alt="Profile" class="profile-img"></td>
                            <td>David Wilson</td>
                            <td>555-7890</td>
                            <td><span class="status-badge status-offline">Offline</span></td>
                            <td>56</td>
                            <td><span class="rating">⭐ 4.50</span></td>
                            <td>$198.50</td>
                            <td>2024-02-10 16:45:00</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit" onclick="openEditModal(5)">Edit</button>
                                    <button class="btn btn-delete" onclick="openDeleteModal(5)">Delete</button>
                                    <button class="btn btn-toggle" onclick="openToggleModal(5)">Toggle</button>
                                </div>
                            </td>
                        </tr>

                        <!-- Dummy Data Row 6 -->
                        <tr>
                            <td>6</td>
                            <td><img src="../assets/img/avatar.png" alt="Profile" class="profile-img"></td>
                            <td>Jessica Martinez</td>
                            <td>555-2468</td>
                            <td><span class="status-badge status-online">Online</span></td>
                            <td>174</td>
                            <td><span class="rating">⭐ 4.78</span></td>
                            <td>$645.30</td>
                            <td>2024-01-20 11:30:00</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit" onclick="openEditModal(6)">Edit</button>
                                    <button class="btn btn-delete" onclick="openDeleteModal(6)">Delete</button>
                                    <button class="btn btn-toggle" onclick="openToggleModal(6)">Toggle</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
                    <label class="form-label">Profile Image (optional)</label>
                    <input type="file" class="form-file" name="profile_image" accept="image/*">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn-primary">Add Agent</button>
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
                    <button type="submit" class="btn-primary">Save Changes</button>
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
                    <button type="button" class="btn-primary" style="background-color: #dc3545;">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toggle Status Modal -->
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
    </div>

    <script>
        // Open Add Modal
        document.querySelector('.add-btn').addEventListener('click', function() {
            document.getElementById('addModal').style.display = 'block';
        });

        // Open Edit Modal
        function openEditModal(id) {
            document.getElementById('editModal').style.display = 'block';
        }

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

        // Close Modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        });
    </script>

</body>
</html>
