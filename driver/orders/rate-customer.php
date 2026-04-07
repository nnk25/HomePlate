<!DOCTYPE html>
<?php
// ===================================
// STEP 1: Include database connection
// ===================================
require_once '../../includes/Database.php';

// ===================================
// STEP 2: Get order ID from URL
// ===================================
// Check if order_id exists in URL
if (isset($_GET['order_id'])) {
    // Convert to integer number
    $order_id = (int) $_GET['order_id'];
} else {
    // If no order_id, set to 0
    $order_id = 0;
}

// If order_id is 0, go back to deliveries page
if ($order_id == 0) {
    header('Location: view-deliveries.php');
    exit;
}

// ===================================
// STEP 3: Connect to database
// ===================================
$db = new Database();
$conn = $db->getConnection();

// ===================================
// STEP 4: Get order details from database
// ===================================
// SQL query to get order with customer info
$sql = "SELECT o.*, 
        cp.first_name, cp.last_name,
        ca.address_line1, ca.address_line2, ca.city
        FROM orders o
        LEFT JOIN customer_profiles cp ON o.customer_id = cp.user_id
        LEFT JOIN customer_addresses ca ON o.delivery_address_id = ca.id
        WHERE o.id = :order_id";

// Prepare the SQL statement
$stmt = $conn->prepare($sql);

// Bind the order_id value
$stmt->bindParam(':order_id', $order_id);

// Execute the query
$stmt->execute();

// Get the result
$order = $stmt->fetch(PDO::FETCH_ASSOC);

// If order not found, go back to deliveries page
if (!$order) {
    header('Location: view-deliveries.php');
    exit;
}

// ===================================
// STEP 5: Check if already rated
// ===================================
// SQL to check if rating exists (ratings table uses order_number, not order_id)
$order_number = $order['order_number'];
$check_sql = "SELECT * FROM ratings WHERE order_number = :order_number AND reviewer_type = 'delivery_agent'";

// Prepare the statement
$check_stmt = $conn->prepare($check_sql);

// Bind order_number
$check_stmt->bindParam(':order_number', $order_number);

// Execute query
$check_stmt->execute();

// Get existing rating if any
$existing_rating = $check_stmt->fetch(PDO::FETCH_ASSOC);

// ===================================
// STEP 6: Prepare customer name
// ===================================
// Combine first name and last name
$customer_name = $order['first_name'] . ' ' . $order['last_name'];

// Remove extra spaces
$customer_name = trim($customer_name);

// If name is empty, use default
if ($customer_name == '') {
    $customer_name = 'Customer';
}

// ===================================
// STEP 7: Prepare delivery address
// ===================================
// Start with address line 1
$delivery_address = $order['address_line1'];

// Add address line 2 if exists
if ($order['address_line2'] != '' && $order['address_line2'] != null) {
    $delivery_address = $delivery_address . ', ' . $order['address_line2'];
}

// Add city if exists
if ($order['city'] != '' && $order['city'] != null) {
    $delivery_address = $delivery_address . ', ' . $order['city'];
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Customer - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/driver/rate-customer.css">
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <?php include "../../includes/components/navbar.php"; ?>
</head>
<body>
    <div style="display: flex;">
        <?php include '../../includes/components/driver_sidebar.php'; ?>
        
        <div class="main-container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="header-left">
                    <a href="view-deliveries.php" class="back-btn">
                        <i class="fas fa-arrow-left"></i> Back to Deliveries
                    </a>
                    <h1 class="page-title">Rate Customer</h1>
                </div>
            </div>

            <div class="content-wrapper">
                <!-- Order Summary Card -->
                <div class="order-summary-card">
                    <h2 class="section-title">Order Details</h2>
                    <div class="order-info">
                        <div class="info-item">
                            <span class="info-label">Order Number:</span>
                            <span class="info-value">#<?php echo htmlspecialchars($order['order_number']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Customer Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($customer_name); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Delivery Address:</span>
                            <span class="info-value"><?php echo htmlspecialchars($delivery_address); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Delivery Fee:</span>
                            <span class="info-value">$<?php echo number_format($order['delivery_fee'], 2); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Delivered At:</span>
                            <span class="info-value"><?php echo date('M d, Y g:i A', strtotime($order['updated_at'])); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Rating Form -->
                <?php if ($existing_rating): ?>
                    <div class="rating-card">
                        <div class="already-rated">
                            <i class="fas fa-check-circle"></i>
                            <h2>You have already rated this customer</h2>
                            <div class="existing-rating">
                                <div class="stars-display">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $existing_rating['rating'] ? 'filled' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="rating-number"><?php echo $existing_rating['rating']; ?> out of 5</p>
                                <?php if (!empty($existing_rating['review_text'])): ?>
                                    <div class="review-text">
                                        <strong>Your Review:</strong>
                                        <p><?php echo htmlspecialchars($existing_rating['review_text']); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="rating-card">
                        <h2 class="section-title">Rate Your Experience</h2>
                        <form id="ratingForm" class="rating-form">
                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            <input type="hidden" name="order_number" value="<?php echo htmlspecialchars($order['order_number']); ?>">
                            <input type="hidden" name="customer_id" value="<?php echo $order['customer_id']; ?>">
                            
                            <!-- Star Rating -->
                            <div class="form-group">
                                <label class="form-label">How was your delivery experience?</label>
                                <div class="star-rating">
                                    <input type="radio" id="star5" name="rating" value="5" required>
                                    <label for="star5" title="5 stars"><i class="fas fa-star"></i></label>
                                    
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label for="star4" title="4 stars"><i class="fas fa-star"></i></label>
                                    
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label for="star3" title="3 stars"><i class="fas fa-star"></i></label>
                                    
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label for="star2" title="2 stars"><i class="fas fa-star"></i></label>
                                    
                                    <input type="radio" id="star1" name="rating" value="1">
                                    <label for="star1" title="1 star"><i class="fas fa-star"></i></label>
                                </div>
                                <div class="rating-description"></div>
                            </div>

                            <!-- Quick Rating Options -->
                            <div class="form-group">
                                <label class="form-label">Quick Feedback (Optional)</label>
                                <div class="quick-tags">
                                    <button type="button" class="tag-btn" data-tag="Friendly">😊 Friendly</button>
                                    <button type="button" class="tag-btn" data-tag="On Time">⏰ On Time</button>
                                    <button type="button" class="tag-btn" data-tag="Clear Instructions">📍 Clear Instructions</button>
                                    <button type="button" class="tag-btn" data-tag="Respectful">🤝 Respectful</button>
                                    <button type="button" class="tag-btn" data-tag="Good Communication">💬 Good Communication</button>
                                    <button type="button" class="tag-btn" data-tag="Safe Location">🏠 Safe Location</button>
                                </div>
                            </div>

                            <!-- Review Text -->
                            <div class="form-group">
                                <label class="form-label" for="review">Additional Comments (Optional)</label>
                                <textarea 
                                    id="review" 
                                    name="review" 
                                    class="form-textarea" 
                                    rows="4" 
                                    placeholder="Share more details about your delivery experience..."
                                    maxlength="500"
                                ></textarea>
                                <div class="char-counter">
                                    <span id="charCount">0</span>/500 characters
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-actions">
                                <button type="button" class="btn-secondary" onclick="window.location.href='view-deliveries.php'">
                                    Cancel
                                </button>
                                <button type="submit" class="btn-primary">
                                    <i class="fas fa-paper-plane"></i> Submit Rating
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../../includes/components/footer.php'; ?>

    <script>
        // Star rating functionality
        const starRating = document.querySelector('.star-rating');
        const ratingDescription = document.querySelector('.rating-description');
        const descriptions = {
            1: 'Poor - Very unsatisfied',
            2: 'Fair - Below expectations',
            3: 'Good - Met expectations',
            4: 'Very Good - Exceeded expectations',
            5: 'Excellent - Outstanding experience!'
        };

        if (starRating) {
            const stars = starRating.querySelectorAll('label');
            const inputs = starRating.querySelectorAll('input');

            stars.forEach((star, index) => {
                star.addEventListener('mouseenter', () => {
                    const rating = 5 - index;
                    highlightStars(rating);
                    ratingDescription.textContent = descriptions[rating];
                    ratingDescription.style.display = 'block';
                });
            });

            starRating.addEventListener('mouseleave', () => {
                const checkedInput = starRating.querySelector('input:checked');
                if (checkedInput) {
                    highlightStars(parseInt(checkedInput.value));
                    ratingDescription.textContent = descriptions[checkedInput.value];
                } else {
                    highlightStars(0);
                    ratingDescription.style.display = 'none';
                }
            });

            inputs.forEach(input => {
                input.addEventListener('change', () => {
                    highlightStars(parseInt(input.value));
                    ratingDescription.textContent = descriptions[input.value];
                    ratingDescription.style.display = 'block';
                });
            });
        }

        function highlightStars(rating) {
            const labels = starRating.querySelectorAll('label');
            labels.forEach((label, index) => {
                if (5 - index <= rating) {
                    label.classList.add('active');
                } else {
                    label.classList.remove('active');
                }
            });
        }

        // Quick tags functionality
        const tagButtons = document.querySelectorAll('.tag-btn');
        const selectedTags = new Set();

        tagButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                btn.classList.toggle('active');
                const tag = btn.dataset.tag;
                
                if (selectedTags.has(tag)) {
                    selectedTags.delete(tag);
                } else {
                    selectedTags.add(tag);
                }
            });
        });

        // Character counter
        const textarea = document.getElementById('review');
        const charCount = document.getElementById('charCount');

        if (textarea) {
            textarea.addEventListener('input', () => {
                charCount.textContent = textarea.value.length;
            });
        }

        // Form submission
        const ratingForm = document.getElementById('ratingForm');
        if (ratingForm) {
            ratingForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const formData = new FormData(ratingForm);
                const rating = formData.get('rating');

                if (!rating) {
                    alert('Please select a star rating');
                    return;
                }

                // Add selected tags to review
                let review = formData.get('review') || '';
                if (selectedTags.size > 0) {
                    const tagsText = '\n\nTags: ' + Array.from(selectedTags).join(', ');
                    review += tagsText;
                }

                const data = {
                    order_id: formData.get('order_id'),
                    order_number: formData.get('order_number'),
                    customer_id: formData.get('customer_id'),
                    rating: parseInt(rating),
                    review: review.trim()
                };

                try {
                    const response = await fetch('submit-rating.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data)
                    });

                    const result = await response.json();

                    if (result.success) {
                        alert('Thank you for your rating!');
                        window.location.reload();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    alert('Error submitting rating. Please try again.');
                    console.error(error);
                }
            });
        }
    </script>
</body>
</html>
