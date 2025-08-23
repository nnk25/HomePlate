<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - HomePlate Admin</title>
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

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #f8f9fa;
            border-right: 1px solid #e9ecef;
            
        }

     
        .sidebar-nav {
            list-style: none;
        }

       
        .sidebar-nav a {
            display: block;
            padding: 12px 20px;
            color: #6c757d;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .sidebar-nav a:hover {
            background-color: #e9ecef;
            color: #3BB44A;
        }

        .sidebar-nav a.active {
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
            font-weight: 600;
            color: black;
        }

        /* Controls Section */
        .controls-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .search-filter-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-box {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            width: 300px;
        }

        .filter-dropdown {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            background-color: white;
            cursor: pointer;
        }

        .add-btn {
            background-color: #3BB44A;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .add-btn:hover {
            background-color: #2ea83a;
        }

        /* Table Styles */
        .table-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            background-color: #f8f9fa;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .data-table th {
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .data-table tbody tr:nth-child(odd) {
            background-color: white;
        }

        .data-table tbody tr:hover {
            background-color: #e9ecef;
        }

        .data-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        /* Category Image Styles */
        .category-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }

        /* Status Badge */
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

        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Description truncation */
        .description-text {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background-color: #007bff;
            color: white;
        }

        .btn-edit:hover {
            background-color: #0056b3;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .btn-toggle {
            background-color: #6c757d;
            color: white;
        }

        .btn-toggle:hover {
            background-color: #545b62;
        }

        .btn-toggle.activate {
            background-color: #28a745;
        }

        .btn-toggle.activate:hover {
            background-color: #1e7e34;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            gap: 10px;
        }

        .pagination button {
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            background-color: white;
            cursor: pointer;
            border-radius: 4px;
        }

        .pagination button:hover {
            background-color: #f8f9fa;
        }

        .pagination button.active {
            background-color: #3BB44A;
            color: white;
            border-color: #3BB44A;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            width: 500px;
            max-width: 90vw;
        }

        .modal-header {
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            min-height: 100px;
            resize: vertical;
        }

        .form-file {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .status-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 24px;
            background-color: #ccc;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .toggle-switch.active {
            background-color: #3BB44A;
        }

        .toggle-slider {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background-color: white;
            border-radius: 50%;
            transition: transform 0.3s;
        }

        .toggle-switch.active .toggle-slider {
            transform: translateX(26px);
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #3BB44A;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background-color: #545b62;
        }

        .btn-primary:hover {
            background-color: #2ea83a;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main-content {
                padding: 0 20px;
            }

            .controls-section {
                flex-direction: column;
                align-items: stretch;
            }

            .search-filter-group {
                flex-direction: column;
            }

            .search-box {
                width: 100%;
            }

            .data-table {
                font-size: 12px;
            }

            .data-table th,
            .data-table td {
                padding: 8px 6px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php
        include "../includes/components/navbar.php";
        ?>
    <div class="admin-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <ul class="sidebar-nav">
                <li><a href="index.php">Users</a></li>
                <li><a href="category.php" class="active">Categories</a></li>
                <li><a href="#complaints">Complaints</a></li>
                <li><a href="#orders">Orders</a></li>
                <li><a href="#settings">Settings</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Categories</h1>
            </div>

            <!-- Controls Section -->
            <div class="controls-section">
                <div class="search-filter-group">
                    <input type="text" class="search-box" placeholder="Search by name or description...">
                    <select class="filter-dropdown">
                        <option value="">All Categories</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <button class="add-btn">Add New Category</button>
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

                <!-- Pagination -->
                <div class="pagination">
                    <button>&laquo; Previous</button>
                    <button class="active">1</button>
                    <button>2</button>
                    <button>3</button>
                    <button>Next &raquo;</button>
                </div>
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
