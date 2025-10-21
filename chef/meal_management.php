<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef's Meal Management</title>
    <link rel="stylesheet" href="../assets/css/chef/meal/meal_management.css">
</head>
<body>
    <?php include '../includes/components/navbar.php'; ?>
    <?php include '../includes/components/chef_sidebar.php'; ?>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1>Chef's Meal Management</h1>
            <p class="subtitle">Manage your homemade meals</p>
        </header>

        <!-- Create Meal Button -->
        <div class="create-meal-button-container">
            <a href="meal/add_meal.php">
                <button class="btn btn-primary btn-create">+ Add New Meal</button>
            </a>
        </div>

        <!-- Create Meal Form (Hidden by default) -->
        <section class="form-section" id="formSection" style="display: none;">
            <div class="form-header">
                <h2>Add New Meal</h2>
                <button class="btn-close" onclick="toggleForm()">✕</button>
            </div>
            <form action="handlers/create-meal.php" method="POST" class="meal-form">
                <div class="form-group">
                    <label for="meal-name">Meal Name</label>
                    <input type="text" id="meal-name" name="meal_name" required placeholder="Enter meal name">
                </div>

                <div class="form-group">
                    <label for="meal-description">Description</label>
                    <textarea id="meal-description" name="meal_description" rows="3" placeholder="Enter meal description"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="meal-price">Price ($)</label>
                        <input type="number" id="meal-price" name="meal_price" step="0.01" required placeholder="0.00">
                    </div>

                    <div class="form-group">
                        <label for="meal-category">Category</label>
                        <input type="text" id="meal-category" name="meal_category" placeholder="e.g., Appetizer, Main, Dessert">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Add Meal</button>
            </form>
        </section>

        <!-- Meals List -->
        <section class="meals-section">
            <h2>Your Meals</h2>
            <div class="meals-list">
                <?php
                // Sample meals data - Replace with database queries
                $meals = [
                    [
                        'id' => 1,
                        'name' => 'Grilled Salmon',
                        'description' => 'Fresh Atlantic salmon with lemon butter sauce',
                        'price' => 24.99,
                        'category' => 'Main Course',
                        'active' => true
                    ],
                    [
                        'id' => 2,
                        'name' => 'Caesar Salad',
                        'description' => 'Crisp romaine lettuce with homemade dressing',
                        'price' => 12.99,
                        'category' => 'Appetizer',
                        'active' => true
                    ],
                    [
                        'id' => 3,
                        'name' => 'Chocolate Cake',
                        'description' => 'Rich chocolate cake with ganache topping',
                        'price' => 8.99,
                        'category' => 'Dessert',
                        'active' => false
                    ]
                ];

                if (empty($meals)) {
                    echo '<p class="no-meals">No meals added yet. Click "Add New Meal" to create your first meal!</p>';
                } else {
                    foreach ($meals as $meal) {
                        $statusClass = $meal['active'] ? 'active' : 'inactive';
                        ?>
                        <div class="meal-row <?php echo $statusClass; ?>">
                            <div class="meal-info">
                                <h3><?php echo htmlspecialchars($meal['name']); ?></h3>
                                <p class="meal-category"><?php echo htmlspecialchars($meal['category']); ?></p>
                                <p class="meal-description"><?php echo htmlspecialchars($meal['description']); ?></p>
                            </div>

                            <div class="meal-details">
                                <span class="meal-price">$<?php echo number_format($meal['price'], 2); ?></span>
                            </div>

                            <div class="meal-actions">
                                <a href="meal/edit_meal.php?id=<?php echo $meal['id']; ?>" class="btn btn-edit">Edit</a>
                                <a href="handlers/delete-meal.php?id=<?php echo $meal['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                                <!-- Added slider toggle below buttons -->
                                <div class="toggle-container">
                                    <label class="toggle-switch">
                                        <input type="checkbox" class="toggle-input" <?php echo $meal['active'] ? 'checked' : ''; ?> onchange="toggleMeal(<?php echo $meal['id']; ?>, this)">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </section>
    </div>

    <script>
        function toggleForm() {
            const formSection = document.getElementById('formSection');
            formSection.style.display = formSection.style.display === 'none' ? 'block' : 'none';
        }

        function toggleMeal(mealId, checkbox) {
            window.location.href = 'handlers/toggle-meal.php?id=' + mealId;
        }
    </script>
</body>
</html>
