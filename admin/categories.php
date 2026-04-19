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
            <div class="page-header">
                <h1 class="page-title">Categories</h1>
            </div>

            
            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-row">
                    <div class="search-box">
                        <input type="text" id="searchCategories" placeholder="Search categories...">
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select id="filterCategoryStatus">
                            <option value="">All Categories</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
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

                                $limit = 20;
                                $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
                                $page = max(1, $page);
                                $offset = ($page - 1) * $limit;

                                $filters = [
                                    'q' => $_GET['q'] ?? '',
                                    'is_active' => $_GET['is_active'] ?? '',
                                ];
                                $totalRows = $admin->countAll($filters);
                                $result = $admin->getAll($filters, $limit, $offset);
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
                                        $toggleText = $row['is_active'] ? 'Deactivate' : 'Activate';
                                        
                                        echo "
                                        <tr>
                                            <td>{$row['id']}</td>
                                            <td><img src='../uploads/categories/{$row['image']}' alt='{$row['name']}' class='category-image'/></td>
                                            <td>{$row['name']}</td>
                                            <td class='description-text'>{$row['description']}</td>
                                            <td><span class='status-badge $statusClass'>$statusText</span></td>
                                            <td>{$row['created_at']}</td>
                                        <td>
                                                <div class='action-buttons'>
                                                    <button class='btn btn-edit' 
                                                        data-id='{$row['id']}' 
                                                        data-name='" . htmlspecialchars($row['name'], ENT_QUOTES) . "' 
                                                        data-description='" . htmlspecialchars($row['description'], ENT_QUOTES) . "'>Edit</button>
                                                    <button class='btn btn-delete'>Delete</button>
                                                    <button class='btn btn-toggle' data-id='{$row['id']}' data-active='{$row['is_active']}'>$toggleText</button>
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
                <?php include "../includes/components/pagination.php"; ?>

    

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
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" data-close="edit">Cancel</button>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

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
                    <label class="form-label">Category Image</label>
                    <input type="file" class="form-input" name="image" id="addCategoryImage" accept="image/*" style="padding: 6px;">
                    <small style="color: #6b7280; font-size: 0.82rem;">Accepted: JPG, PNG, WEBP &mdash; Max 2MB</small>
                    <div id="addCategoryImagePreview" style="margin-top: 8px; display: none;">
                        <img id="addCategoryPreviewImg" src="" alt="Preview" style="max-width: 120px; max-height: 120px; border-radius: 6px; border: 1px solid #e5e7eb; object-fit: cover;">
                    </div>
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
    <script src="../assets/js/admin/table-filters.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.initTableFilters !== 'function') return;
            window.initTableFilters({
                bindings: [
                    { selector: '#searchCategories', param: 'q' },
                    { selector: '#filterCategoryStatus', param: 'is_active' }
                ],
                debounceMs: 350
            });
        });
    </script>
    <script src="../assets/js/admin/handle-categoryTab.js"></script>
</body>
</html>
