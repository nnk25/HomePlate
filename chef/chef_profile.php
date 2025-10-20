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
    <?php include '../includes/components/chef_sidebar.php'; ?>

    <!-- Chef Profile Section -->
    <section class="chef-profile-section">
        <div class="chef-profile-container">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop" alt="Chef Avatar" class="chef-avatar">
            <div class="chef-info">
                <h1 class="chef-name">Marco Rossi</h1>
                <p class="chef-title">Professional Home Chef</p>
                <p class="chef-about">
                    Passionate about creating authentic Italian and Mediterranean cuisine. With 10+ years of culinary experience, I bring traditional recipes and modern techniques to your table. Every meal is prepared with love and the finest ingredients.
                </p>
                <div class="chef-stats">
                    <div class="stat">
                        <div class="stat-number">45</div>
                        <div class="stat-label">Meals Cooked</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">4.8</div>
                        <div class="stat-label">Rating</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">320</div>
                        <div class="stat-label">Customers</div>
                    </div>
                </div>
                <div class="chef-action-buttons">
                    <a href="edit_profile.php" class="action-btn action-btn-secondary">Edit Profile</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="main-container">
        <div class="section-title">My Meals</div>

        <!-- Removed JavaScript meal generation - PHP loop will populate this -->
        <div class="meals-grid" id="mealsGrid">
            <!-- PHP loop will generate meal cards here -->
            <!-- Example meal card structure for PHP:
            <div class="meal-card">
                <img src="<?php echo $meal['image']; ?>" alt="<?php echo $meal['name']; ?>" class="meal-image">
                <div class="meal-card-header">
                    <h3 class="meal-name"><?php echo $meal['name']; ?></h3>
                    <button class="meal-menu-btn" onclick="toggleMenu(event, <?php echo $meal['id']; ?>)">⋮</button>
                    <div class="dropdown-menu" id="menu-<?php echo $meal['id']; ?>">
                        <a href="edit-meal.php?id=<?php echo $meal['id']; ?>">✏️ Edit Meal</a>
                        <button onclick="openDeleteModal(event, <?php echo $meal['id']; ?>, '<?php echo $meal['name']; ?>')">🗑️ Delete Meal</button>
                    </div>
                </div>
                <p class="meal-description"><?php echo $meal['description']; ?></p>
                <div class="meal-footer">
                    <span class="meal-price"><?php echo $meal['price']; ?></span>
                    <div class="meal-rating">
                        <span>⭐ <?php echo $meal['rating']; ?></span>
                    </div>
                </div>
            </div>
            -->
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

    <script>
        let mealToDelete = null;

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

        // Confirm delete - sends request to PHP backend
        function confirmDelete() {
            if (mealToDelete) {
                // Send delete request to PHP backend
                fetch('delete-meal.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'meal_id=' + mealToDelete
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reload page to show updated meals
                        location.reload();
                    } else {
                        alert('Error deleting meal: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting meal');
                });
            }
            closeDeleteModal();
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteModal();
            }
        });

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }
    </script>

    <?php include '../includes/components/footer.php'; ?>
</body>
</html>
