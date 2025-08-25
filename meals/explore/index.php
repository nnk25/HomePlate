<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Meals - HomeMade Delivery</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 60px;
        }

        /* Header */
        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 0;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #3BB44A;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #3BB44A;
        }

        /* Main Content */
        .main-content {
            display: flex;
            gap: 2rem;
            padding: 2rem 0;
        }

        .content-area {
            flex: 1;
        }

        /* Search Section */
        .search-section {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .search-bar {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .search-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid #e9ecef;
            border-radius: 50px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #3BB44A;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .filters-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-pills {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            flex: 1;
        }

        .filter-pill {
            padding: 0.5rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            background: white;
            color: #333;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .filter-pill:hover,
        .filter-pill.active {
            background: #3BB44A;
            color: white;
            border-color: #3BB44A;
        }

        .sort-dropdown {
            padding: 0.5rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            background: white;
            cursor: pointer;
        }

        /* Categories Bar */
        .categories-bar {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            overflow-x: auto;
        }

        .categories-scroll {
            display: flex;
            gap: 2rem;
            min-width: max-content;
        }

        .category-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: transform 0.3s;
            min-width: 80px;
        }

        .category-item:hover {
            transform: translateY(-2px);
        }

        .category-icon {
            width: 50px;
            height: 50px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: background-color 0.3s;
        }

        .category-item:hover .category-icon {
            background: #3BB44A;
            color: white;
        }

        .category-name {
            font-size: 0.8rem;
            font-weight: 500;
            text-align: center;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 2rem;
            height: fit-content;
            position: sticky;
            top: 120px;
        }

        .sidebar h3 {
            margin-bottom: 1.5rem;
            color: #333;
            font-size: 1.2rem;
        }

        .filter-section {
            margin-bottom: 2rem;
        }

        .filter-section h4 {
            margin-bottom: 1rem;
            color: #555;
            font-size: 1rem;
        }

        .price-range {
            margin-bottom: 1rem;
        }

        .range-slider {
            width: 100%;
            margin: 0.5rem 0;
        }

        .range-values {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: #666;
        }

        .checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkbox-item input[type="checkbox"] {
            accent-color: #3BB44A;
        }

        /* Meals Grid */
        .meals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .meal-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .meal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .meal-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .meal-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #3BB44A;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .meal-badge.new {
            background: #ff6b6b;
        }

        .meal-info {
            padding: 1.5rem;
        }

        .meal-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .chef-name {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .meal-details {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .stars {
            color: #ffc107;
        }

        .rating-text {
            font-size: 0.9rem;
            color: #666;
        }

        .price {
            font-size: 1.1rem;
            font-weight: 600;
            color: #3BB44A;
        }

        .add-to-cart {
            width: 100%;
            padding: 0.75rem;
            background: #3BB44A;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .add-to-cart:hover {
            background: #2a8f3a;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .empty-illustration {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-text {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .empty-subtext {
            color: #999;
        }

        /* Sticky Footer (Mobile) */
        .sticky-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            padding: 1rem;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            display: none;
            z-index: 50;
        }

        .view-cart-btn {
            width: 100%;
            padding: 1rem;
            background: #3BB44A;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }

        /* Mobile Sidebar Toggle */
        .sidebar-toggle {
            display: none;
            background: #3BB44A;
            color: white;
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 1rem;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 200;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .header-content {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .main-content {
                flex-direction: column;
                gap: 1rem;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                width: 280px;
                height: 100vh;
                z-index: 300;
                transition: left 0.3s;
                overflow-y: auto;
            }

            .sidebar.open {
                left: 0;
            }

            .sidebar-toggle {
                display: block;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .search-section {
                padding: 1rem;
            }

            .filters-row {
                flex-direction: column;
                align-items: stretch;
                gap: 1rem;
            }

            .filter-pills {
                justify-content: center;
            }

            .categories-bar {
                padding: 1rem;
            }

            .meals-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 1rem;
            }

            .sticky-footer {
                display: block;
            }

            .content-area {
                padding-bottom: 100px;
            }
        }

        @media (max-width: 480px) {
            .meals-grid {
                grid-template-columns: 1fr;
            }

            .categories-scroll {
                gap: 1rem;
            }

            .category-item {
                min-width: 60px;
            }

            .category-icon {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
        }
    </style>
    
</head>
<body>
    <!-- Header
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">HomeMade</div>
                <nav>
                    <ul class="nav-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#explore">Explore</a></li>
                        <li><a href="#orders">Orders</a></li>
                        <li><a href="#profile">Profile</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header> -->
    <?php
        include '../../includes/components/searchnav.php';
    ?>

    <!-- Main Content -->
    <div class="container">
        <div class="main-content">
            <!-- Content Area -->
            <div class="content-area">
                <!-- Search Section -->
                <div class="search-section">
                    <div class="search-bar">
                        <span class="search-icon">🔍</span>
                        <input type="text" class="search-input" placeholder="Search for meals or restaurants…">
                    </div>
                    
                    <div class="filters-row">
                        <div class="filter-pills">
                            <button class="filter-pill active">All</button>
                            <button class="filter-pill">Vegetarian</button>
                            <button class="filter-pill">Vegan</button>
                            <button class="filter-pill">Under 30 min</button>
                            <button class="filter-pill">Top Rated</button>
                            <button class="filter-pill">Budget Friendly</button>
                        </div>
                        
                        <select class="sort-dropdown">
                            <option>Relevance</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Delivery Time</option>
                        </select>
                    </div>
                </div>

                <!-- Categories Bar -->
                <div class="categories-bar">
                    <div class="categories-scroll">
                        <div class="category-item">
                            <div class="category-icon">🍕</div>
                            <div class="category-name">Pizza</div>
                        </div>
                        <div class="category-item">
                            <div class="category-icon">🍔</div>
                            <div class="category-name">Burgers</div>
                        </div>
                        <div class="category-item">
                            <div class="category-icon">🍰</div>
                            <div class="category-name">Desserts</div>
                        </div>
                        <div class="category-item">
                            <div class="category-icon">🥗</div>
                            <div class="category-name">Healthy</div>
                        </div>
                        <div class="category-item">
                            <div class="category-icon">🍜</div>
                            <div class="category-name">Asian</div>
                        </div>
                        <div class="category-item">
                            <div class="category-icon">🥤</div>
                            <div class="category-name">Drinks</div>
                        </div>
                        <div class="category-item">
                            <div class="category-icon">🌮</div>
                            <div class="category-name">Mexican</div>
                        </div>
                        <div class="category-item">
                            <div class="category-icon">🍝</div>
                            <div class="category-name">Italian</div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Sidebar Toggle -->
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    🔧 Filters
                </button>

                <!-- Meals Grid -->
                <div class="meals-grid" id="mealsGrid">
                    <!-- Meal Card 1 -->
                    <div class="meal-card">
                        <img src="/placeholder.svg?height=200&width=300" alt="Chicken Tikka Masala" class="meal-image">
                        <div class="meal-badge">Popular</div>
                        <div class="meal-info">
                            <h3 class="meal-name">Chicken Tikka Masala</h3>
                            <p class="chef-name">Priya's Kitchen</p>
                            <div class="meal-details">
                                <div class="rating">
                                    <span class="stars">⭐⭐⭐⭐⭐</span>
                                    <span class="rating-text">4.8 (124)</span>
                                </div>
                                <div class="price">$16.99</div>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>

                    <!-- Meal Card 2 -->
                    <div class="meal-card">
                        <img src="/placeholder.svg?height=200&width=300" alt="Margherita Pizza" class="meal-image">
                        <div class="meal-badge new">New</div>
                        <div class="meal-info">
                            <h3 class="meal-name">Margherita Pizza</h3>
                            <p class="chef-name">Tony's Pizzeria</p>
                            <div class="meal-details">
                                <div class="rating">
                                    <span class="stars">⭐⭐⭐⭐⭐</span>
                                    <span class="rating-text">4.6 (89)</span>
                                </div>
                                <div class="price">$14.50</div>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>

                    <!-- Meal Card 3 -->
                    <div class="meal-card">
                        <img src="/placeholder.svg?height=200&width=300" alt="Quinoa Buddha Bowl" class="meal-image">
                        <div class="meal-info">
                            <h3 class="meal-name">Quinoa Buddha Bowl</h3>
                            <p class="chef-name">Green Garden Cafe</p>
                            <div class="meal-details">
                                <div class="rating">
                                    <span class="stars">⭐⭐⭐⭐⭐</span>
                                    <span class="rating-text">4.7 (156)</span>
                                </div>
                                <div class="price">$12.99</div>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>

                    <!-- Meal Card 4 -->
                    <div class="meal-card">
                        <img src="/placeholder.svg?height=200&width=300" alt="Gourmet Beef Burger" class="meal-image">
                        <div class="meal-badge">Popular</div>
                        <div class="meal-info">
                            <h3 class="meal-name">Gourmet Beef Burger</h3>
                            <p class="chef-name">Burger Junction</p>
                            <div class="meal-details">
                                <div class="rating">
                                    <span class="stars">⭐⭐⭐⭐⭐</span>
                                    <span class="rating-text">4.5 (203)</span>
                                </div>
                                <div class="price">$18.99</div>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>

                    <!-- Meal Card 5 -->
                    <div class="meal-card">
                        <img src="/placeholder.svg?height=200&width=300" alt="Pasta Carbonara" class="meal-image">
                        <div class="meal-info">
                            <h3 class="meal-name">Pasta Carbonara</h3>
                            <p class="chef-name">Nonna's Kitchen</p>
                            <div class="meal-details">
                                <div class="rating">
                                    <span class="stars">⭐⭐⭐⭐⭐</span>
                                    <span class="rating-text">4.9 (87)</span>
                                </div>
                                <div class="price">$15.50</div>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>

                    <!-- Meal Card 6 -->
                    <div class="meal-card">
                        <img src="/placeholder.svg?height=200&width=300" alt="Sushi Platter" class="meal-image">
                        <div class="meal-badge new">New</div>
                        <div class="meal-info">
                            <h3 class="meal-name">Fresh Sushi Platter</h3>
                            <p class="chef-name">Sakura Sushi</p>
                            <div class="meal-details">
                                <div class="rating">
                                    <span class="stars">⭐⭐⭐⭐⭐</span>
                                    <span class="rating-text">4.8 (142)</span>
                                </div>
                                <div class="price">$24.99</div>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <!-- Empty State (hidden by default) -->
                <div class="empty-state" id="emptyState" style="display: none;">
                    <div class="empty-illustration">🍽️</div>
                    <div class="empty-text">No meals match your search</div>
                    <div class="empty-subtext">Try adjusting your filters or search terms</div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <h3>Filters</h3>
                
                <div class="filter-section">
                    <h4>Price Range</h4>
                    <div class="price-range">
                        <input type="range" class="range-slider" min="5" max="50" value="25">
                        <div class="range-values">
                            <span>$5</span>
                            <span>$50</span>
                        </div>
                    </div>
                </div>

                <div class="filter-section">
                    <h4>Delivery Time</h4>
                    <div class="price-range">
                        <input type="range" class="range-slider" min="15" max="90" value="45">
                        <div class="range-values">
                            <span>15 min</span>
                            <span>90 min</span>
                        </div>
                    </div>
                </div>

                <div class="filter-section">
                    <h4>Ratings</h4>
                    <div class="checkbox-group">
                        <label class="checkbox-item">
                            <input type="checkbox" checked>
                            <span>⭐⭐⭐⭐⭐ 4.5+</span>
                        </label>
                        <label class="checkbox-item">
                            <input type="checkbox">
                            <span>⭐⭐⭐⭐ 4.0+</span>
                        </label>
                        <label class="checkbox-item">
                            <input type="checkbox">
                            <span>⭐⭐⭐ 3.5+</span>
                        </label>
                    </div>
                </div>

                <div class="filter-section">
                    <h4>Dietary Preferences</h4>
                    <div class="checkbox-group">
                        <label class="checkbox-item">
                            <input type="checkbox">
                            <span>Vegetarian</span>
                        </label>
                        <label class="checkbox-item">
                            <input type="checkbox">
                            <span>Vegan</span>
                        </label>
                        <label class="checkbox-item">
                            <input type="checkbox">
                            <span>Gluten-Free</span>
                        </label>
                        <label class="checkbox-item">
                            <input type="checkbox">
                            <span>Dairy-Free</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sticky Footer (Mobile) -->
    <div class="sticky-footer">
        <button class="view-cart-btn">
            View Cart (3 items) - $42.48
        </button>
    </div>

    <script>
        // Filter Pills Functionality
        document.querySelectorAll('.filter-pill').forEach(pill => {
            pill.addEventListener('click', function() {
                document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                
                // Add smooth animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });
        });

        // Category Items Functionality
        document.querySelectorAll('.category-item').forEach(item => {
            item.addEventListener('click', function() {
                // Add selection effect
                document.querySelectorAll('.category-item').forEach(i => i.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        // Add to Cart Functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                
                // Add animation
                this.style.transform = 'scale(0.95)';
                this.textContent = 'Added!';
                this.style.background = '#2a8f3a';
                
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                    this.textContent = 'Add to Cart';
                    this.style.background = '#3BB44A';
                }, 1000);
            });
        });

        // Search Functionality
        document.querySelector('.search-input').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const mealCards = document.querySelectorAll('.meal-card');
            const mealsGrid = document.getElementById('mealsGrid');
            const emptyState = document.getElementById('emptyState');
            
            let visibleCards = 0;
            
            mealCards.forEach(card => {
                const mealName = card.querySelector('.meal-name').textContent.toLowerCase();
                const chefName = card.querySelector('.chef-name').textContent.toLowerCase();
                
                if (mealName.includes(searchTerm) || chefName.includes(searchTerm)) {
                    card.style.display = 'block';
                    visibleCards++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show/hide empty state
            if (visibleCards === 0 && searchTerm !== '') {
                mealsGrid.style.display = 'none';
                emptyState.style.display = 'block';
            } else {
                mealsGrid.style.display = 'grid';
                emptyState.style.display = 'none';
            }
        });

        // Sidebar Toggle for Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }

        // Infinite Scroll Simulation
        let page = 1;
        window.addEventListener('scroll', function() {
            if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 1000) {
                // Load more meals (simulation)
                console.log('Loading more meals...');
            }
        });

        // Smooth scroll for categories
        document.querySelector('.categories-scroll').addEventListener('wheel', function(e) {
            if (e.deltaY !== 0) {
                e.preventDefault();
                this.scrollLeft += e.deltaY;
            }
        });
    </script>
</body>
</html>
