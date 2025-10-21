<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Maria Rodriguez - HomePlate</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fafafa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 60px;
        }

        /* Header Section */
        .chef-header {
            background: white;
            padding: 40px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }

        .chef-info {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
        }

        .chef-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #3BB44A;
        }

        .chef-details h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .chef-tagline {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 12px;
        }

        .chef-location {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            margin-bottom: 15px;
        }

        .rating-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stars {
            display: flex;
            gap: 2px;
        }

        .star {
            color: #ffc107;
            font-size: 1.2rem;
        }

        .rating-text {
            color: #666;
            font-weight: 500;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #3BB44A;
            color: white;
        }

        .btn-primary:hover {
            background: #2a8f37;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: white;
            color: #3BB44A;
            border: 2px solid #3BB44A;
        }

        .btn-secondary:hover {
            background: #3BB44A;
            color: white;
        }

        /* Stats Cards */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #3BB44A;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .content-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 8px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 20px;
            background: white;
            color: #666;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .filter-tab.active,
        .filter-tab:hover {
            border-color: #3BB44A;
            background: #3BB44A;
            color: white;
        }

        /* Meals Grid */
        .meals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .meal-card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            background: white;
        }

        .meal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .meal-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .meal-info {
            padding: 20px;
        }

        .meal-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .meal-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 10px;
        }

        .meal-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #3BB44A;
            margin-bottom: 15px;
        }

        .add-to-cart {
            width: 100%;
            padding: 10px;
            background: #3BB44A;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .add-to-cart:hover {
            background: #2a8f37;
        }

        /* Reviews Section */
        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .sort-dropdown {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: white;
            cursor: pointer;
        }

        .review-item {
            border-bottom: 1px solid #eee;
            padding: 20px 0;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .reviewer-name {
            font-weight: 600;
            color: #333;
        }

        .review-date {
            color: #666;
            font-size: 0.9rem;
        }

        .review-text {
            color: #555;
            line-height: 1.6;
        }

        /* About Section */
        .about-text {
            color: #555;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .specialties {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .specialty-tag {
            background: #f0f8f0;
            color: #3BB44A;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Messages Section */
        .message-preview {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: background 0.3s ease;
        }

        .message-preview:hover {
            background: #f9f9f9;
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .customer-name {
            font-weight: 600;
            color: #333;
        }

        .message-time {
            color: #666;
            font-size: 0.9rem;
        }

        .message-preview-text {
            color: #555;
            font-size: 0.9rem;
        }

        .view-all-messages {
            text-align: center;
            margin-top: 20px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }

            .chef-info {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .chef-avatar {
                width: 100px;
                height: 100px;
            }

            .chef-details h1 {
                font-size: 2rem;
            }

            .action-buttons {
                justify-content: center;
                flex-wrap: wrap;
            }

            .main-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .meals-grid {
                grid-template-columns: 1fr;
            }

            .stats-section {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-tabs {
                justify-content: center;
            }

            .reviews-header {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }

            .chef-header {
                padding: 20px 0;
            }

            .content-section {
                padding: 20px;
            }

            .stats-section {
                grid-template-columns: 1fr;
            }

            .btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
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
