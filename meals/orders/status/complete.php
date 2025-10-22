<?php
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Delivered - HomeMade Eats</title>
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
            max-width: 800px;
            margin: 0 auto;
            padding: 20px 20px 40px;
        }

        @media (min-width: 768px) {
            .container {
                padding: 40px 60px 60px;
            }
        }

        /* Success Section */
        .success-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .checkmark {
            width: 80px;
            height: 80px;
            background-color: #3BB44A;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            animation: checkmarkPop 0.6s ease-out;
        }

        @keyframes checkmarkPop {
            0% { transform: scale(0); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .checkmark svg {
            width: 40px;
            height: 40px;
            stroke: white;
            stroke-width: 3;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .success-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .success-subtitle {
            font-size: 18px;
            color: #666;
        }

        @media (max-width: 767px) {
            .success-title {
                font-size: 28px;
            }
            .success-subtitle {
                font-size: 16px;
            }
        }

        /* Receipt Card */
        .receipt-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 32px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        @media (max-width: 767px) {
            .receipt-card {
                padding: 24px 20px;
            }
        }

        .receipt-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }

        .order-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        @media (max-width: 767px) {
            .order-info {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        /* Order Items */
        .order-items {
            margin-bottom: 24px;
        }

        .items-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #333;
        }

        .item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 16px;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .item-quantity {
            font-size: 14px;
            color: #666;
        }

        .item-price {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        /* Order Summary */
        .order-summary {
            border-top: 2px solid #f0f0f0;
            padding-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .summary-row:last-child {
            margin-bottom: 0;
        }

        .summary-label {
            font-size: 16px;
            color: #666;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .total-row {
            border-top: 1px solid #f0f0f0;
            padding-top: 16px;
            margin-top: 16px;
        }

        .total-row .summary-label,
        .total-row .summary-value {
            font-size: 20px;
            font-weight: 700;
            color: #3BB44A;
        }

        .payment-method {
            background: #f8f9fa;
            padding: 16px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }

        /* Feedback Section */
        .feedback-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 32px;
        }

        @media (max-width: 767px) {
            .feedback-section {
                grid-template-columns: 1fr;
            }
        }

        .feedback-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .feedback-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .feedback-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .star-rating {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }

        .star {
            width: 32px;
            height: 32px;
            cursor: pointer;
            fill: #e0e0e0;
            transition: fill 0.2s ease;
        }

        .star:hover,
        .star.active {
            fill: #ffc107;
        }

        .comment-box {
            width: 100%;
            min-height: 80px;
            padding: 12px;
            border: 2px solid #f0f0f0;
            border-radius: 8px;
            font-size: 14px;
            resize: vertical;
            font-family: inherit;
        }

        .comment-box:focus {
            outline: none;
            border-color: #3BB44A;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
        }

        @media (max-width: 767px) {
            .action-buttons {
                flex-direction: column;
            }
        }

        .btn {
            flex: 1;
            padding: 16px 24px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-primary {
            background-color: #3BB44A;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2a8f37;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: white;
            color: #3BB44A;
            border: 2px solid #3BB44A;
        }

        .btn-secondary:hover {
            background-color: #3BB44A;
            color: white;
            transform: translateY(-2px);
        }

        /* Extras */
        .extras {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-top: 1px solid #f0f0f0;
        }

        @media (max-width: 767px) {
            .extras {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
        }

        .loyalty-points {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #3BB44A;
            font-weight: 600;
        }

        .share-btn {
            background: none;
            border: 2px solid #e0e0e0;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            color: #666;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .share-btn:hover {
            border-color: #3BB44A;
            color: #3BB44A;
        }
    </style>
</head>
<body>
    <?php include '../../../includes/components/searchnav.php'; ?>
    <div class="container">
        <!-- Success Section -->
        <div class="success-section">
            <div class="checkmark">
                <svg viewBox="0 0 24 24">
                    <polyline points="20,6 9,17 4,12"></polyline>
                </svg>
            </div>
            <h1 class="success-title">Order Delivered</h1>
            <p class="success-subtitle">Enjoy your meal! Here's your receipt.</p>
        </div>

        <!-- Receipt Card -->
        <div class="receipt-card">
            <div class="receipt-header">
                <div class="order-info">
                    <div class="info-item">
                        <span class="info-label">Order ID</span>
                        <span class="info-value">#HM-2024-0892</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Delivered On</span>
                        <span class="info-value">Dec 15, 2024 at 7:32 PM</span>
                    </div>
                </div>
            </div>

            <div class="order-items">
                <h3 class="items-title">Your Order</h3>
                
                <div class="item">
                    <img src="/placeholder.svg?height=60&width=60" alt="Grandma's Pasta" class="item-image">
                    <div class="item-details">
                        <div class="item-name">Grandma's Pasta Special</div>
                        <div class="item-quantity">Quantity: 2</div>
                    </div>
                    <div class="item-price">$24.98</div>
                </div>

                <div class="item">
                    <img src="/placeholder.svg?height=60&width=60" alt="Garlic Bread" class="item-image">
                    <div class="item-details">
                        <div class="item-name">Homemade Garlic Bread</div>
                        <div class="item-quantity">Quantity: 1</div>
                    </div>
                    <div class="item-price">$6.99</div>
                </div>

                <div class="item">
                    <img src="/placeholder.svg?height=60&width=60" alt="Chocolate Brownie" class="item-image">
                    <div class="item-details">
                        <div class="item-name">Double Chocolate Brownie</div>
                        <div class="item-quantity">Quantity: 1</div>
                    </div>
                    <div class="item-price">$4.99</div>
                </div>
            </div>

            <div class="order-summary">
                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-value">$36.96</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Delivery Fee</span>
                    <span class="summary-value">$2.99</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Taxes</span>
                    <span class="summary-value">$3.19</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">First Order Discount</span>
                    <span class="summary-value">-$5.00</span>
                </div>
                <div class="summary-row total-row">
                    <span class="summary-label">Total</span>
                    <span class="summary-value">$38.14</span>
                </div>
            </div>

            <div class="payment-method">
                Paid with Card ending **** 1234
            </div>
        </div>

        <!-- Feedback Section -->
        <div class="feedback-section">
            <div class="feedback-card">
                <h3 class="feedback-title">Rate Your Chef</h3>
                <p class="feedback-subtitle">How was your experience?</p>
                <div class="star-rating" data-rating="chef">
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                </div>
                <textarea class="comment-box" placeholder="Tell us about the food quality..."></textarea>
            </div>

            <div class="feedback-card">
                <h3 class="feedback-title">Rate Your Driver</h3>
                <p class="feedback-subtitle">How was your experience?</p>
                <div class="star-rating" data-rating="driver">
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                    <svg class="star" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                    </svg>
                </div>
                <textarea class="comment-box" placeholder="Tell us about the delivery experience..."></textarea>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons" style="justify-content:center; width:100%;">
            <a href="../../explore/index.php">
                <button class="btn btn-primary">Reorder This Meal</button>
            </a>
            <a href="../../explore/index.php">
                <button class="btn btn-secondary">Browse More Meals</button>
            </a>
        </div>

        <!-- Extras -->
        <div class="extras">
            <div class="loyalty-points">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                You earned 38 points!
            </div>
            <button class="share-btn">Share Receipt</button>
        </div>
    </div>

    <script>
        // Star rating functionality
        document.querySelectorAll('.star-rating').forEach(rating => {
            const stars = rating.querySelectorAll('.star');
            
            stars.forEach((star, index) => {
                star.addEventListener('click', () => {
                    stars.forEach((s, i) => {
                        s.classList.toggle('active', i <= index);
                    });
                });
                
                star.addEventListener('mouseenter', () => {
                    stars.forEach((s, i) => {
                        s.style.fill = i <= index ? '#ffc107' : '#e0e0e0';
                    });
                });
            });
            
            rating.addEventListener('mouseleave', () => {
                stars.forEach(star => {
                    if (!star.classList.contains('active')) {
                        star.style.fill = '#e0e0e0';
                    }
                });
            });
        });

        // Button interactions
        // document.querySelector('.btn-primary').addEventListener('click', () => {
        //     alert('Redirecting to reorder...');
        // });

        // document.querySelector('.btn-secondary').addEventListener('click', () => {
        //     alert('Browsing more meals...');
        // });

        document.querySelector('.share-btn').addEventListener('click', () => {
            if (navigator.share) {
                navigator.share({
                    title: 'My HomeMade Eats Receipt',
                    text: 'Check out my delicious order from HomeMade Eats!',
                    url: window.location.href
                });
            } else {
                alert('Receipt link copied to clipboard!');
            }
        });
    </script>
</body>
</html>
<?php
ob_end_flush();
?>