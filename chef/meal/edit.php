<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Menu - Chef Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/chef/meal/edit.css">
</head>
<body>
    <!-- Header -->
    <?php include '../../includes/components/navbar.php'; ?>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">My Menu</h1>
                <div class="header-actions">
                    <div class="search-bar">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Search your dishes..." id="searchInput">
                    </div>
                    <select class="filter-dropdown" id="filterDropdown">
                        <option value="all">All Meals</option>
                        <option value="available">Available</option>
                        <option value="unavailable">Not Available</option>
                        <option value="draft">Drafts</option>
                    </select>
                    <button class="add-meal-btn" onclick="addNewMeal()">
                        <span>+</span>
                        Add New Meal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Controls -->
        <div class="controls">
            <div class="sort-controls">
                <span style="color: #6c757d; font-size: 14px; margin-right: 10px;">Sort by:</span>
                <button class="sort-btn active" onclick="sortMeals('name')">Name</button>
                <button class="sort-btn" onclick="sortMeals('price')">Price</button>
                <button class="sort-btn" onclick="sortMeals('popularity')">Popularity</button>
            </div>
            <div class="bulk-actions">
                <button class="sort-btn" onclick="toggleBulkSelect()">Select Multiple</button>
                <div class="bulk-select" id="bulkActions">
                    <span style="color: #6c757d; font-size: 14px;">2 selected</span>
                    <button class="bulk-btn" onclick="bulkDelete()">Delete Selected</button>
                    <button class="bulk-btn" onclick="bulkToggleAvailability()">Toggle Availability</button>
                </div>
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="menu-grid" id="menuGrid">
            <!-- Meal Card 1 -->
            <div class="meal-card" data-status="available" data-name="Chicken Tikka Masala" data-price="18.99" data-popularity="high">
                <input type="checkbox" class="card-checkbox" onchange="toggleCardSelection(this)">
                <img src="/placeholder.svg?height=200&width=300" alt="Chicken Tikka Masala" class="meal-image">
                <div class="meal-content">
                    <div class="meal-header">
                        <div>
                            <h3 class="meal-title">Chicken Tikka Masala</h3>
                        </div>
                        <div class="popular-badge">
                            🔥 Popular
                        </div>
                    </div>
                    <p class="meal-description">Tender chicken in a rich, creamy tomato-based sauce with aromatic spices. Served with basmati rice.</p>
                    <div class="meal-price">$18.99</div>
                    <div class="meal-status">
                        <span class="status-badge status-available">Available</span>
                        <label class="availability-toggle">
                            <input type="checkbox" checked onchange="toggleAvailability(this)">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="meal-actions">
                        <button class="action-btn edit-btn" onclick="editMeal(this)">
                            ✏️ Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteMeal(this)">
                            🗑️ Delete
                        </button>
                    </div>
                </div>
                <div class="swipe-actions" onclick="deleteMeal(this)">
                    🗑️
                </div>
            </div>

            <!-- Meal Card 2 -->
            <div class="meal-card" data-status="available" data-name="Margherita Pizza" data-price="16.50" data-popularity="high">
                <input type="checkbox" class="card-checkbox" onchange="toggleCardSelection(this)">
                <img src="/placeholder.svg?height=200&width=300" alt="Margherita Pizza" class="meal-image">
                <div class="meal-content">
                    <div class="meal-header">
                        <div>
                            <h3 class="meal-title">Margherita Pizza</h3>
                        </div>
                        <div class="popular-badge">
                            🔥 Popular
                        </div>
                    </div>
                    <p class="meal-description">Classic Italian pizza with fresh mozzarella, tomato sauce, and basil leaves on a crispy thin crust.</p>
                    <div class="meal-price">$16.50</div>
                    <div class="meal-status">
                        <span class="status-badge status-available">Available</span>
                        <label class="availability-toggle">
                            <input type="checkbox" checked onchange="toggleAvailability(this)">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="meal-actions">
                        <button class="action-btn edit-btn" onclick="editMeal(this)">
                            ✏️ Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteMeal(this)">
                            🗑️ Delete
                        </button>
                    </div>
                </div>
                <div class="swipe-actions" onclick="deleteMeal(this)">
                    🗑️
                </div>
            </div>

            <!-- Meal Card 3 -->
            <div class="meal-card" data-status="unavailable" data-name="Quinoa Buddha Bowl" data-price="14.99" data-popularity="medium">
                <input type="checkbox" class="card-checkbox" onchange="toggleCardSelection(this)">
                <img src="/placeholder.svg?height=200&width=300" alt="Quinoa Buddha Bowl" class="meal-image">
                <div class="meal-content">
                    <div class="meal-header">
                        <div>
                            <h3 class="meal-title">Quinoa Buddha Bowl</h3>
                        </div>
                    </div>
                    <p class="meal-description">Nutritious bowl with quinoa, roasted vegetables, avocado, and tahini dressing. Perfect for healthy eating.</p>
                    <div class="meal-price">$14.99</div>
                    <div class="meal-status">
                        <span class="status-badge status-unavailable">Not Available</span>
                        <label class="availability-toggle">
                            <input type="checkbox" onchange="toggleAvailability(this)">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="meal-actions">
                        <button class="action-btn edit-btn" onclick="editMeal(this)">
                            ✏️ Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteMeal(this)">
                            🗑️ Delete
                        </button>
                    </div>
                </div>
                <div class="swipe-actions" onclick="deleteMeal(this)">
                    🗑️
                </div>
            </div>

            <!-- Meal Card 4 -->
            <div class="meal-card" data-status="draft" data-name="Beef Tacos" data-price="12.99" data-popularity="low">
                <input type="checkbox" class="card-checkbox" onchange="toggleCardSelection(this)">
                <img src="/placeholder.svg?height=200&width=300" alt="Beef Tacos" class="meal-image">
                <div class="meal-content">
                    <div class="meal-header">
                        <div>
                            <h3 class="meal-title">Beef Tacos</h3>
                        </div>
                    </div>
                    <p class="meal-description">Three soft tacos filled with seasoned ground beef, lettuce, tomatoes, cheese, and sour cream.</p>
                    <div class="meal-price">$12.99</div>
                    <div class="meal-status">
                        <span class="status-badge status-draft">Draft</span>
                        <label class="availability-toggle">
                            <input type="checkbox" onchange="toggleAvailability(this)">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="meal-actions">
                        <button class="action-btn edit-btn" onclick="editMeal(this)">
                            ✏️ Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteMeal(this)">
                            🗑️ Delete
                        </button>
                    </div>
                </div>
                <div class="swipe-actions" onclick="deleteMeal(this)">
                    🗑️
                </div>
            </div>
        </div>

        <!-- Empty State (hidden by default) -->
        <div class="empty-state" id="emptyState" style="display: none;">
            <div class="empty-illustration">
                🍽️
            </div>
            <h2 class="empty-title">No meals yet</h2>
            <p class="empty-description">Start by adding your first dish to showcase your culinary skills!</p>
            <button class="empty-cta" onclick="addNewMeal()">Add New Meal</button>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h3 class="modal-title">Delete Meal</h3>
            <p class="modal-text">Are you sure you want to delete this meal? This action cannot be undone.</p>
            <div class="modal-actions">
                <button class="modal-btn cancel" onclick="closeModal()">Cancel</button>
                <button class="modal-btn confirm" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>

    <script>
        let currentDeleteTarget = null;
        let bulkSelectMode = false;
        let selectedCards = [];

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.meal-card');
            
            cards.forEach(card => {
                const title = card.querySelector('.meal-title').textContent.toLowerCase();
                const description = card.querySelector('.meal-description').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
            
            checkEmptyState();
        });

        // Filter functionality
        document.getElementById('filterDropdown').addEventListener('change', function(e) {
            const filterValue = e.target.value;
            const cards = document.querySelectorAll('.meal-card');
            
            cards.forEach(card => {
                const status = card.dataset.status;
                
                if (filterValue === 'all' || status === filterValue) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
            
            checkEmptyState();
        });

        // Sort functionality
        function sortMeals(criteria) {
            const buttons = document.querySelectorAll('.sort-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            const grid = document.getElementById('menuGrid');
            const cards = Array.from(grid.querySelectorAll('.meal-card'));
            
            cards.sort((a, b) => {
                switch(criteria) {
                    case 'name':
                        return a.dataset.name.localeCompare(b.dataset.name);
                    case 'price':
                        return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                    case 'popularity':
                        const popularityOrder = { high: 3, medium: 2, low: 1 };
                        return popularityOrder[b.dataset.popularity] - popularityOrder[a.dataset.popularity];
                    default:
                        return 0;
                }
            });
            
            cards.forEach(card => grid.appendChild(card));
        }

        // Bulk selection
        function toggleBulkSelect() {
            bulkSelectMode = !bulkSelectMode;
            const checkboxes = document.querySelectorAll('.card-checkbox');
            const bulkActions = document.getElementById('bulkActions');
            
            if (bulkSelectMode) {
                checkboxes.forEach(cb => cb.style.display = 'block');
                event.target.textContent = 'Cancel Selection';
                event.target.style.background = '#dc3545';
                event.target.style.color = 'white';
            } else {
                checkboxes.forEach(cb => {
                    cb.style.display = 'none';
                    cb.checked = false;
                });
                bulkActions.classList.remove('show');
                selectedCards = [];
                event.target.textContent = 'Select Multiple';
                event.target.style.background = 'white';
                event.target.style.color = '#333';
                
                // Remove selection styling
                document.querySelectorAll('.meal-card').forEach(card => {
                    card.classList.remove('selected');
                });
            }
        }

        function toggleCardSelection(checkbox) {
            const card = checkbox.closest('.meal-card');
            const bulkActions = document.getElementById('bulkActions');
            
            if (checkbox.checked) {
                selectedCards.push(card);
                card.classList.add('selected');
            } else {
                selectedCards = selectedCards.filter(c => c !== card);
                card.classList.remove('selected');
            }
            
            if (selectedCards.length > 0) {
                bulkActions.classList.add('show');
                bulkActions.querySelector('span').textContent = `${selectedCards.length} selected`;
            } else {
                bulkActions.classList.remove('show');
            }
        }

        function bulkDelete() {
            if (selectedCards.length === 0) return;
            
            if (confirm(`Are you sure you want to delete ${selectedCards.length} selected meals?`)) {
                selectedCards.forEach(card => card.remove());
                selectedCards = [];
                document.getElementById('bulkActions').classList.remove('show');
                checkEmptyState();
            }
        }

        function bulkToggleAvailability() {
            selectedCards.forEach(card => {
                const toggle = card.querySelector('.availability-toggle input');
                const badge = card.querySelector('.status-badge');
                
                toggle.checked = !toggle.checked;
                
                if (toggle.checked) {
                    badge.textContent = 'Available';
                    badge.className = 'status-badge status-available';
                    card.dataset.status = 'available';
                } else {
                    badge.textContent = 'Not Available';
                    badge.className = 'status-badge status-unavailable';
                    card.dataset.status = 'unavailable';
                }
            });
        }

        // Toggle availability
        function toggleAvailability(toggle) {
            const card = toggle.closest('.meal-card');
            const badge = card.querySelector('.status-badge');
            
            if (toggle.checked) {
                badge.textContent = 'Available';
                badge.className = 'status-badge status-available';
                card.dataset.status = 'available';
            } else {
                badge.textContent = 'Not Available';
                badge.className = 'status-badge status-unavailable';
                card.dataset.status = 'unavailable';
            }
        }

        // Edit meal
        function editMeal(button) {
            const card = button.closest('.meal-card');
            const mealName = card.querySelector('.meal-title').textContent;
            alert(`Edit functionality for "${mealName}" would open the edit form here.`);
        }

        // Delete meal
        function deleteMeal(button) {
            currentDeleteTarget = button.closest('.meal-card');
            document.getElementById('deleteModal').classList.add('show');
        }

        function confirmDelete() {
            if (currentDeleteTarget) {
                currentDeleteTarget.remove();
                currentDeleteTarget = null;
                closeModal();
                checkEmptyState();
            }
        }

        function closeModal() {
            document.getElementById('deleteModal').classList.remove('show');
            currentDeleteTarget = null;
        }

        // Add new meal
        function addNewMeal() {
            alert('Add New Meal functionality would open the meal creation form here.');
        }

        // Check empty state
        function checkEmptyState() {
            const visibleCards = document.querySelectorAll('.meal-card[style*="display: block"], .meal-card:not([style*="display: none"])');
            const emptyState = document.getElementById('emptyState');
            const menuGrid = document.getElementById('menuGrid');
            
            if (visibleCards.length === 0) {
                emptyState.style.display = 'block';
                menuGrid.style.display = 'none';
            } else {
                emptyState.style.display = 'none';
                menuGrid.style.display = 'grid';
            }
        }

        // Mobile swipe functionality
        let startX = 0;
        let currentX = 0;
        let cardBeingSwiped = null;

        document.addEventListener('touchstart', function(e) {
            if (window.innerWidth <= 768) {
                const card = e.target.closest('.meal-card');
                if (card) {
                    startX = e.touches[0].clientX;
                    cardBeingSwiped = card;
                }
            }
        });

        document.addEventListener('touchmove', function(e) {
            if (cardBeingSwiped && window.innerWidth <= 768) {
                currentX = e.touches[0].clientX;
                const diffX = startX - currentX;
                
                if (diffX > 50) {
                    cardBeingSwiped.classList.add('swiping');
                } else {
                    cardBeingSwiped.classList.remove('swiping');
                }
            }
        });

        document.addEventListener('touchend', function(e) {
            if (cardBeingSwiped && window.innerWidth <= 768) {
                const diffX = startX - currentX;
                
                if (diffX < 50) {
                    cardBeingSwiped.classList.remove('swiping');
                }
                
                cardBeingSwiped = null;
                startX = 0;
                currentX = 0;
            }
        });

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            checkEmptyState();
        });
    </script>
</body>
</html>
