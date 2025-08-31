<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Maria Rodriguez - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/chef/profile.css">
</head>
<body>
    <?php include '../includes/components/navbar.php'; ?>
    <div class="chef-header">
        <div class="container">
            <div class="chef-info">
                <img src="/placeholder.svg?height=120&width=120" alt="Chef Maria Rodriguez" class="chef-avatar">
                <div class="chef-details">
                    <h1>Chef Maria Rodriguez</h1>
                    <p class="chef-tagline">Authentic Mexican & Latin American Cuisine</p>
                    <div class="chef-location">
                        <span>📍</span>
                        <span>Downtown Los Angeles, CA</span>
                    </div>
                    <div class="rating-section">
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <span class="rating-text">4.9 (247 reviews)</span>
                    </div>
                </div>
            </div>
            <div class="action-buttons">
                <button class="btn btn-primary">💬 Message Chef</button>
                <button class="btn btn-secondary">❤️ Follow</button>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-number">1,247</div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">4.9</div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">892</div>
                <div class="stat-label">Followers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">8</div>
                <div class="stat-label">Years Experience</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Left Column -->
            <div class="left-column">
                <!-- Meals Gallery -->
                <div class="content-section">
                    <h2 class="section-title">🍽️ Meals Gallery</h2>
                    
                    <div class="filter-tabs">
                        <div class="filter-tab active">All</div>
                        <div class="filter-tab">Popular</div>
                        <div class="filter-tab">New</div>
                        <div class="filter-tab">Vegetarian</div>
                        <div class="filter-tab">Spicy</div>
                    </div>

                    <div class="meals-grid">
                        <div class="meal-card">
                            <img src="/placeholder.svg?height=200&width=280" alt="Tacos Al Pastor" class="meal-image">
                            <div class="meal-info">
                                <h3 class="meal-name">Tacos Al Pastor</h3>
                                <div class="meal-rating">
                                    <div class="stars">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                    </div>
                                    <span>(89)</span>
                                </div>
                                <div class="meal-price">$12.99</div>
                                <button class="add-to-cart">Add to Cart</button>
                            </div>
                        </div>

                        <div class="meal-card">
                            <img src="/placeholder.svg?height=200&width=280" alt="Enchiladas Verdes" class="meal-image">
                            <div class="meal-info">
                                <h3 class="meal-name">Enchiladas Verdes</h3>
                                <div class="meal-rating">
                                    <div class="stars">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                    </div>
                                    <span>(67)</span>
                                </div>
                                <div class="meal-price">$15.99</div>
                                <button class="add-to-cart">Add to Cart</button>
                            </div>
                        </div>

                        <div class="meal-card">
                            <img src="/placeholder.svg?height=200&width=280" alt="Mole Poblano" class="meal-image">
                            <div class="meal-info">
                                <h3 class="meal-name">Mole Poblano</h3>
                                <div class="meal-rating">
                                    <div class="stars">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                    </div>
                                    <span>(124)</span>
                                </div>
                                <div class="meal-price">$18.99</div>
                                <button class="add-to-cart">Add to Cart</button>
                            </div>
                        </div>

                        <div class="meal-card">
                            <img src="/placeholder.svg?height=200&width=280" alt="Ceviche de Camarones" class="meal-image">
                            <div class="meal-info">
                                <h3 class="meal-name">Ceviche de Camarones</h3>
                                <div class="meal-rating">
                                    <div class="stars">
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                        <span class="star">★</span>
                                    </div>
                                    <span>(45)</span>
                                </div>
                                <div class="meal-price">$16.99</div>
                                <button class="add-to-cart">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ratings & Reviews -->
                <div class="content-section">
                    <div class="reviews-header">
                        <h2 class="section-title">⭐ Ratings & Reviews</h2>
                        <select class="sort-dropdown">
                            <option>Newest First</option>
                            <option>Highest Rated</option>
                            <option>Lowest Rated</option>
                        </select>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <div>
                                <div class="reviewer-name">Sarah Johnson</div>
                                <div class="stars">
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                </div>
                            </div>
                            <div class="review-date">2 days ago</div>
                        </div>
                        <p class="review-text">Absolutely incredible! The tacos al pastor were authentic and flavorful. Maria's attention to detail and traditional cooking methods really shine through. Will definitely order again!</p>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <div>
                                <div class="reviewer-name">Mike Chen</div>
                                <div class="stars">
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                </div>
                            </div>
                            <div class="review-date">1 week ago</div>
                        </div>
                        <p class="review-text">The mole poblano was outstanding - complex flavors and perfectly balanced. You can taste the love and tradition in every bite. Highly recommend!</p>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <div>
                                <div class="reviewer-name">Lisa Rodriguez</div>
                                <div class="stars">
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                    <span class="star">★</span>
                                </div>
                            </div>
                            <div class="review-date">2 weeks ago</div>
                        </div>
                        <p class="review-text">Fresh, authentic, and delicious! The ceviche was perfectly prepared and the enchiladas verdes reminded me of my grandmother's cooking. Five stars!</p>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="right-column">
                <!-- About Chef -->
                <div class="content-section">
                    <h2 class="section-title">👩‍🍳 About Chef</h2>
                    <p class="about-text">
                        Born and raised in Guadalajara, Mexico, I bring over 8 years of culinary experience and a deep passion for authentic Mexican cuisine. My recipes have been passed down through generations, and I take pride in using traditional cooking methods and the freshest ingredients.
                    </p>
                    <p class="about-text">
                        I specialize in regional Mexican dishes, with a focus on complex moles, fresh ceviches, and perfectly seasoned tacos. Every dish is prepared with love and respect for the culinary traditions of my homeland.
                    </p>
                    <div class="specialties">
                        <span class="specialty-tag">Traditional Moles</span>
                        <span class="specialty-tag">Fresh Ceviches</span>
                        <span class="specialty-tag">Authentic Tacos</span>
                        <span class="specialty-tag">Vegetarian Options</span>
                        <span class="specialty-tag">Gluten-Free Available</span>
                    </div>
                </div>

                <!-- Messages -->
                <div class="content-section">
                    <h2 class="section-title">💬 Recent Messages</h2>
                    
                    <div class="message-preview">
                        <div class="message-header">
                            <span class="customer-name">David Kim</span>
                            <span class="message-time">2 hours ago</span>
                        </div>
                        <p class="message-preview-text">Hi Maria! Can you make the enchiladas extra spicy for my order tomorrow?</p>
                    </div>

                    <div class="message-preview">
                        <div class="message-header">
                            <span class="customer-name">Emma Wilson</span>
                            <span class="message-time">1 day ago</span>
                        </div>
                        <p class="message-preview-text">Thank you for the amazing meal! Do you have any vegetarian mole options?</p>
                    </div>

                    <div class="message-preview">
                        <div class="message-header">
                            <span class="customer-name">Carlos Martinez</span>
                            <span class="message-time">3 days ago</span>
                        </div>
                        <p class="message-preview-text">Could you prepare a large order for 15 people for this weekend?</p>
                    </div>

                    <div class="view-all-messages">
                        <button class="btn btn-secondary">View All Messages</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Filter tabs functionality
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Add to cart functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                this.textContent = 'Added!';
                this.style.background = '#2a8f37';
                setTimeout(() => {
                    this.textContent = 'Add to Cart';
                    this.style.background = '#3BB44A';
                }, 2000);
            });
        });

        // Message Chef functionality
        document.querySelector('.btn-primary').addEventListener('click', function() {
            alert('Opening chat with Chef Maria Rodriguez...');
        });

        // Follow functionality
        document.querySelector('.btn-secondary').addEventListener('click', function() {
            if (this.textContent.includes('Follow')) {
                this.innerHTML = '✓ Following';
                this.style.background = '#3BB44A';
                this.style.color = 'white';
            } else {
                this.innerHTML = '❤️ Follow';
                this.style.background = 'white';
                this.style.color = '#3BB44A';
            }
        });
    </script>
</body>
</html>
