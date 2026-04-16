<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meals - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/meals.css">
   
</head>
<body>
     <?php
          require_once __DIR__ . '/../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("admin")) {
            header("Location: login.php");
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
                <h1 class="page-title">Meals Management</h1>
            </div>

            
            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-row">
                    <div class="search-box">
                        <input type="text" id="searchMeals" placeholder="Search by meal name or description...">
                    </div>
                    <div class="filter-group">
                        <label>Category:</label>
                        <select id="filterCategory">
                            <option value="">All Categories</option>
                            <?php
                                require_once __DIR__ . '/../includes/Meal.php';
                                $meal = new Meal();
                                $categories = $meal->getMealCategories();
                                if ($categories && !empty($categories['data'])) {
                                    foreach ($categories['data'] as $category) {
                                        echo "<option value='{$category['id']}'>{$category['name']}</option>";
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select id="filterStatus">
                            <option value="">All</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Featured:</label>
                        <select id="filterFeatured">
                            <option value="">All</option>
                            <option value="1">Featured</option>
                            <option value="0">Not Featured</option>
                        </select>
                    </div>
                    <button class="add-btn" type="button" id="btnAddMeal">Add New Meal</button>
                    
                </div>
            </div>
          
            

            <!-- Meals Table -->
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Cook</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Prep Time</th>
                            <th>Rating</th>
                            <th>Orders</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                         <?php
                                require_once __DIR__ . '/../config.php';
                                require_once __DIR__ . '/../includes/Meal.php';
                                require_once __DIR__ . '/../includes/Users/Chef.php';
                                
                                $mealObj = new Meal();
                                $chefObj = new Chef();
                                
                                $result = $mealObj->getMeals();
                                
                                if ($result && !empty($result['data'])) {
                                    foreach($result['data'] as $row) {
                                        // Get cook name
                                        $cookName = 'Unknown';
                                        if ($row['cook_id']) {
                                            $cookData = $chefObj->getChefById($row['cook_id']);
                                            if ($cookData && !empty($cookData['data'])) {
                                                $cookName = $cookData['data'][0]['first_name'] . ' ' . $cookData['data'][0]['last_name'];
                                            }
                                        }
                                        
                                        // Get category name
                                        $categoryName = $mealObj->getCategoryByCategoryId($row['category_id']);
                                        
                                        // Get meal image
                                        $mealImage = $mealObj->getMealImageByMealId($row['id']);
                                        $imageHtml = $mealImage 
                                            ? "<img src='../uploads/meal_images/{$mealImage}' alt='{$row['name']}' class='meal-image' style='width: 60px; height: 60px; object-fit: cover; border-radius: 4px;'/>" 
                                            : "<div style='width: 60px; height: 60px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #999;'>No Image</div>";
                                        
                                        // Active status
                                        $statusClass = $row['is_active'] ? 'status-active' : 'status-inactive';
                                        $statusText = $row['is_active'] ? 'Active' : 'Inactive';
                                        $toggleText = $row['is_active'] ? 'Deactivate' : 'Activate';
                                        
                                        // Featured status
                                        $featuredBadge = '';
                                        if ($row['is_featured']) {
                                            $featuredClass = 'status-featured';
                                            if ($row['featured_until']) {
                                                $expiryDate = date('M d', strtotime($row['featured_until']));
                                                $featuredBadge = "<span class='status-badge $featuredClass'>Until {$expiryDate}</span>";
                                            } else {
                                                $featuredBadge = "<span class='status-badge $featuredClass'>Featured</span>";
                                            }
                                        } else {
                                            $featuredBadge = "<span class='status-badge status-not-featured'>-</span>";
                                        }
                                        
                                        echo "
                                        <tr data-meal-id='{$row['id']}'>
                                            <td>{$row['id']}</td>
                                            <td>$imageHtml</td>
                                            <td>{$row['name']}</td>
                                            <td>{$cookName}</td>
                                            <td>{$categoryName}</td>
                                            <td>Rs. {$row['price']}</td>
                                            <td>{$row['prep_start_time']} min</td>
                                            <td><span class='rating'>{$row['rating_average']}</span></td>
                                            <td>{$row['total_orders']}</td>
                                            <td><span class='status-badge $statusClass status-toggle-btn' data-id='{$row['id']}' data-active='{$row['is_active']}' style='cursor: pointer;'>$statusText</span></td>
                                            <td><span class='featured-toggle-btn' data-id='{$row['id']}' data-featured='{$row['is_featured']}' style='cursor: pointer;'>$featuredBadge</span></td>
                                            <td>
                                                <div class='action-buttons'>
                                                    <button class='btn btn-edit'>Edit</button>
                                                    <button class='btn btn-delete'>Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                        ";
                                    }
                                } else {
                                    echo "<tr><td colspan='12'>No meals found.</td></tr>";
                                }
                         ?> 
                    </tbody>
                </table>

            </div>
        </main>
    </div>

    <script src="../assets/js/admin/handle-meals.js"></script>
</body>
</html>
