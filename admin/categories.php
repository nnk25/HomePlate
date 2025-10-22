<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/categories.css">
   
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
                <h1 class="page-title">Categories</h1>
            </div>

            
            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-row">
                    <div class="search-box">
                        <input type="text" placeholder="Search by subject, complainant name, or order ID...">
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select>
                            <option value="">All Categories</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <button class="add-btn" type="button">Add New Category</button>
                    
                </div>
            </div>
          
            

            <!-- Categories Table -->
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                         <?php
                                require_once __DIR__ . '/../config.php';
                                require_once __DIR__ . '/../includes/Category.php';
                                $admin = new Category();
                                $result = $admin->getAll();
                                if ($result['success']) {
                                    $i = 0;
                                    $result = $result["data"];
                                    foreach($result as $row) {
                                        
                                        
                                        // Determine status based on database values
                                        $statusClass = 'status-active';
                                        $statusText = 'Active';
                                        
                                        if (!$row['is_active']) {
                                            $statusClass = 'status-inactive';
                                            $statusText = 'Inactive';
                                        }
                                        
                                        // Profile image handling
                                        $profileImage = $row['image'] ? 
                                            "<img src='../assets/img/{$row['image']}' alt='Profile' class='profile-img'>" : 
                                            "<img src='/placeholder.svg?height=40&width=40' alt='Profile' class='profile-img'>";
                                        
                                        echo "
                                        <tr>
                                            <td>{$row['id']}</td>
                                            <td>$profileImage</td>
                                            <td>{$row['name']}</td>
                                            <td class='description-text'>{$row['description']}</td>
                                            <td><span class='status-badge $statusClass'>$statusText</span></td>
                                            <td>{$row['created_at']}</td>
                                        <td>
                                                <div class='action-buttons'>
                                                        <button class='btn btn-edit'>Edit</button>
                                                    <button class='btn btn-delete'>Delete</button>
                                                    <button class='btn btn-toggle'>Deactivate</button>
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

    

    <!-- Edit Category Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Category</h2>
            </div>
            <form id="editCategoryForm">
                <input type="hidden" name="id" />
                <div class="form-group">
                    <label class="form-label">Category Name</label>
                    <input type="text" class="form-input" name="name" placeholder="Enter category name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-textarea" name="description" placeholder="Enter category description" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Upload Image (optional)</label>
                    <input type="file" class="form-file" name="image" accept="image/*">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" data-close="edit">Cancel</button>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Add New Category</h2>
            </div>
            <form id="addCategoryForm">
                <div class="form-group">
                    <label class="form-label">Category Name</label>
                    <input type="text" class="form-input" name="name" placeholder="Enter category name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-textarea" name="description" placeholder="Enter category description" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Upload Image</label>
                    <input type="file" class="form-file" name="image" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="status-toggle">
                        <span>Inactive</span>
                        <div class="toggle-switch active">
                            <div class="toggle-slider"></div>
                        </div>
                        <span>Active</span>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" data-close="add">Cancel</button>
                    <button type="submit" class="btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
    <script src="../assets/js/handle-categoryTab.js"></script>
</body>
</html>
