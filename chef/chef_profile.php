<?php
    require_once __DIR__.'/../config.php';
    require_once __DIR__.'/../includes/Auth.php';

    /*$auth = new Auth();
    $user = $auth->isLoggedIn();

    if(!$user) {
        header("Location: ../login/index.php");
        exit;
    }*/
    
    $user_id = 13;

    $sql = "SELECT * FROM cook_profiles WHERE user_id = ?";
    $params = [$user['user_id']];
    $profileData = $this->conn->runQuery($sql, $params);

    $sql = "SELECT * FROM meals WHERE chef_id = ?";
    $mealsData = $this->conn->runQuery($sql, $params);

    
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Chef Profile - HomePlate</title>
        <link rel="stylesheet" href="../assets/css/chef/profile/chef_profile.css">
    </head>
    <body>
        <!-- Navigation Bar -->
        <?php include '../includes/components/navbar.php'; ?>

        <!-- Chef Profile Section -->
        <section class="chef-profile-section">
            <div class="chef-profile-container">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop" alt="Chef Avatar" class="chef-avatar">
                <div class="chef-info">
                    <h1 class="chef-name"><?php echo $profileData['name']; ?></h1>
                    <p class="chef-title">Professional Home Chef</p>
                    <p class="chef-about">
                        <?php echo $profileData['bio']; ?>
                    </p>
                    <div class="chef-stats">
                        <div class="stat">
                            <div class="stat-number"><?php echo $profileData['total_orders']; ?></div>
                            <div class="stat-label">Meals Cooked</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number"><?php echo $profileData['rating_average']; ?></div>
                            <div class="stat-label">Rating</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <div class="main-container">
            <div class="section-title">My Meals</div>

            <div class="meals-grid" id="mealsGrid">
                <!-- Meal cards will be generated here -->
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal" id="deleteModal">
            <div class="modal-content">
                <div class="modal-header">Delete Meal</div>
                <div class="modal-body">
                    <p>Are you sure you want to delete "<span id="mealNameToDelete"></span>"? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button class="modal-btn modal-btn-cancel" onclick="closeDeleteModal()">Cancel</button>
                    <button class="modal-btn modal-btn-confirm" onclick="confirmDelete()">Delete</button>
                </div>
            </div>
        </div>

        <?php if($mealData['success'] && $mealData['rowCount'] > 0): ?> 
            <?php foreach($mealData['data'] as $meal): ?> 
                

        <script>

            let mealToDelete = null;

            // Render meals
            function renderMeals() {
                const mealsGrid = document.getElementById('mealsGrid');
                mealsGrid.innerHTML = '';

                <?php if($mealData['success'] && $mealData['rowCount'] > 0): ?> 
                    <?php foreach($mealData['data'] as $meal): ?> 
                        const mealCard = document.createElement('div');
                        mealCard.className = 'meal-card';
                        mealCard.innerHTML = `
                            <img src="${meal.image}" alt="${meal.name}" class="meal-image">
                            <div class="meal-card-header">
                                <h3 class="meal-name"><?php echo $mealData['name']; ?></h3>
                                <button class="meal-menu-btn" onclick="toggleMenu(event, ${meal.id})">⋮</button>
                                <div class="dropdown-menu" id="menu-${meal.id}">
                                    <a href="#" onclick="editMeal(event, ${meal.id})">✏️ Edit Meal</a>
                                    <button onclick="openDeleteModal(event, ${meal.id}, '${meal.name}')">🗑️ Delete Meal</button>
                                </div>
                            </div>
                            <p class="meal-description"><?php echo $mealData['description']; ?></p>
                            <div class="meal-footer">
                                <span class="meal-price"><?php echo $mealData['price']; ?></span>
                                <div class="meal-rating">
                                    <span>⭐ <?php echo $mealData['rating_average']; ?></span>
                                </div>
                            </div>
                        `;
                        mealsGrid.appendChild(mealCard);

                    <?php endforeach; ?> 
                <?php else: ?>
                    const noMealsMessage = document.createElement('p');
                    noMealsMessage.textContent = 'You have not added any meals yet.';
                    mealsGrid.appendChild(noMealsMessage);
                <?php endif; ?>
            }

            // Toggle dropdown menu
            function toggleMenu(event, mealId) {
                event.stopPropagation();
                const menu = document.getElementById(`menu-${mealId}`);
                
                // Close all other menus
                document.querySelectorAll('.dropdown-menu').forEach(m => {
                    if (m.id !== `menu-${mealId}`) {
                        m.classList.remove('active');
                    }
                });

                menu.classList.toggle('active');
            }

            // Close menu when clicking outside
            document.addEventListener('click', function() {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('active');
                });
            });

            // Edit meal
            function editMeal(event, mealId) {
                event.preventDefault();
                const meal = meals.find(m => m.id === mealId);
                alert(`Edit meal: ${meal.name}\n\nThis would open an edit form in a real application.`);
            }

            // Open delete modal
            function openDeleteModal(event, mealId, mealName) {
                event.preventDefault();
                mealToDelete = mealId;
                document.getElementById('mealNameToDelete').textContent = mealName;
                document.getElementById('deleteModal').classList.add('active');
            }

            // Close delete modal
            function closeDeleteModal() {
                document.getElementById('deleteModal').classList.remove('active');
                mealToDelete = null;
            }

            // Confirm delete
            function confirmDelete() {
                const index = meals.findIndex(m => m.id === mealToDelete);
                if (index > -1) {
                    meals.splice(index, 1);
                    renderMeals();
                    closeDeleteModal();
                }
            }

            // Close modal when clicking outside
            document.getElementById('deleteModal').addEventListener('click', function(event) {
                if (event.target === this) {
                    closeDeleteModal();
                }
            });

            // Initial render
            renderMeals();
        </script>
    </body>
</html>