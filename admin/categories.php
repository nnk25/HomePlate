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
                    <button class="add-btn">Add New Category</button>
                    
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
                        <tr>
                            <td>1</td>
                            <td><img src="/placeholder.svg?height=50&width=50" alt="Pizza" class="category-image"></td>
                            <td>Pizza</td>
                            <td class="description-text">Delicious Italian pizzas with various toppings and crusts</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>2024-01-15</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit">Edit</button>
                                    <button class="btn btn-delete">Delete</button>
                                    <button class="btn btn-toggle">Deactivate</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><img src="/placeholder.svg?height=50&width=50" alt="Burgers" class="category-image"></td>
                            <td>Burgers</td>
                            <td class="description-text">Juicy beef and chicken burgers with fresh ingredients</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>2024-01-16</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit">Edit</button>
                                    <button class="btn btn-delete">Delete</button>
                                    <button class="btn btn-toggle">Deactivate</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td><img src="/placeholder.svg?height=50&width=50" alt="Pasta" class="category-image"></td>
                            <td>Pasta</td>
                            <td class="description-text">Traditional and modern pasta dishes with authentic sauces</td>
                            <td><span class="status-badge status-inactive">Inactive</span></td>
                            <td>2024-01-17</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit">Edit</button>
                                    <button class="btn btn-delete">Delete</button>
                                    <button class="btn btn-toggle activate">Activate</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td><img src="/placeholder.svg?height=50&width=50" alt="Salads" class="category-image"></td>
                            <td>Salads</td>
                            <td class="description-text">Fresh and healthy salads with organic vegetables and dressings</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>2024-01-18</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit">Edit</button>
                                    <button class="btn btn-delete">Delete</button>
                                    <button class="btn btn-toggle">Deactivate</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td><img src="/placeholder.svg?height=50&width=50" alt="Desserts" class="category-image"></td>
                            <td>Desserts</td>
                            <td class="description-text">Sweet treats and desserts to complete your meal perfectly</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>2024-01-19</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit">Edit</button>
                                    <button class="btn btn-delete">Delete</button>
                                    <button class="btn btn-toggle">Deactivate</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td><img src="/placeholder.svg?height=50&width=50" alt="Beverages" class="category-image"></td>
                            <td>Beverages</td>
                            <td class="description-text">Refreshing drinks, juices, and beverages for all occasions</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>2024-01-20</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-edit">Edit</button>
                                    <button class="btn btn-delete">Delete</button>
                                    <button class="btn btn-toggle">Deactivate</button>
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

    <!-- Edit Category Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Category</h2>
            </div>
            <form>
                <div class="form-group">
                    <label class="form-label">Category Name</label>
                    <input type="text" class="form-input" value="Pizza" placeholder="Enter category name">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-textarea" placeholder="Enter category description">Delicious Italian pizzas with various toppings and crusts</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Upload Image</label>
                    <input type="file" class="form-file" accept="image/*">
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
                    <button type="button" class="btn-secondary">Cancel</button>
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
            <form>
                <div class="form-group">
                    <label class="form-label">Category Name</label>
                    <input type="text" class="form-input" placeholder="Enter category name">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-textarea" placeholder="Enter category description"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Upload Image</label>
                    <input type="file" class="form-file" accept="image/*">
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
                    <button type="button" class="btn-secondary">Cancel</button>
                    <button type="submit" class="btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
