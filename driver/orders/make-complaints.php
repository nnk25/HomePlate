<!DOCTYPE html>
<?php
session_start();
require_once '../../includes/Auth.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    header('Location: ../../login/index.php');
    exit;
}

$prefillOrderId = trim((string) ($_GET['order_id'] ?? ''));
$flashError = $_GET['error'] ?? '';
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Complaint - HomeMade Delivery</title>
    <link rel="stylesheet" href="../../assets/css/driver/make-complaints.css" />
    <link rel="stylesheet" href="../../assets/css/driver/driver_sidebar.css" />
</head>

<body>
    <?php include "../../includes/components/navbar.php"; ?>

    <div style="display: flex;">
        <?php include '../../includes/components/driver_sidebar.php'; ?>

        <div style="flex-grow:1;">
            <div class="main-container">
                <div class="content-wrapper">
                    <!-- Header -->
                    <header class="header">
                        <div class="container">
                            <div class="header-content">
                                <a href="driver-orders.php" class="back-link">
                                    <svg class="back-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Back to Orders
                                </a>
                            </div>
                            <h1 class="page-title">Make a Complaint</h1>
                        </div>
                    </header>

                    <!-- Main Content -->
                    <main class="main-content">
                        <div class="container">
                            <div class="complaint-card">
                                <div class="card-header">
                                    <svg class="header-icon" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                    </svg>
                                    <div class="header-text">
                                        <h2 class="card-title">Submit Your Complaint</h2>
                                        <p class="card-subtitle">We take your concerns seriously and will address them promptly</p>
                                    </div>
                                </div>

                                <?php if ($flashError !== ''): ?>
                                    <div style="margin-bottom: 16px; color: #b42318; background: #fee4e2; border: 1px solid #fda29b; padding: 12px; border-radius: 8px;">
                                        <?php echo htmlspecialchars($flashError); ?>
                                    </div>
                                <?php endif; ?>

                                <form id="complaintForm" method="POST" action="submit-complaint.php" class="complaint-form">
                                    
                                    <!-- Order Reference -->
                                    <div class="form-group">
                                        <label for="order_id" class="form-label">
                                            Order Reference <span class="required">*</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            id="order_id" 
                                            name="order_id" 
                                            class="form-input" 
                                            placeholder="e.g., ORD-0001"
                                            value="<?php echo htmlspecialchars($prefillOrderId); ?>"
                                            required
                                        >
                                        <small class="form-hint">Enter the exact order number related to your complaint</small>
                                    </div>

                                    <!-- Complaint Category -->
                                    <div class="form-group">
                                        <label for="category" class="form-label">
                                            Complaint Category <span class="required">*</span>
                                        </label>
                                        <select id="category" name="category" class="form-select" required>
                                            <option value="">Select a category</option>
                                            <option value="customer_behavior">Customer Behavior</option>
                                            <option value="payment_issue">Payment Issue</option>
                                            <option value="restaurant_issue">Restaurant Issue</option>
                                            <option value="order_incorrect">Incorrect Order Details</option>
                                            <option value="safety_concern">Safety Concern</option>
                                            <option value="app_technical">App Technical Issue</option>
                                            <option value="earnings">Earnings/Payment Concern</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    <!-- Subject -->
                                    <div class="form-group">
                                        <label for="subject" class="form-label">
                                            Subject <span class="required">*</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            id="subject" 
                                            name="subject" 
                                            class="form-input" 
                                            placeholder="Brief description of your complaint"
                                            required
                                            maxlength="100"
                                        >
                                    </div>

                                    <!-- Detailed Description -->
                                    <div class="form-group">
                                        <label for="description" class="form-label">
                                            Detailed Description <span class="required">*</span>
                                        </label>
                                        <textarea 
                                            id="description" 
                                            name="description" 
                                            class="form-textarea" 
                                            rows="6"
                                            placeholder="Please provide detailed information about your complaint. Include dates, times, and any relevant details..."
                                            required
                                            maxlength="1000"
                                        ></textarea>
                                        <small class="form-hint character-count">
                                            <span id="charCount">0</span>/1000 characters
                                        </small>
                                    </div>

                                    <!-- Priority Level -->
                                    <div class="form-group">
                                        <label class="form-label">
                                            Priority Level <span class="required">*</span>
                                        </label>
                                        <div class="radio-group">
                                            <label class="radio-option">
                                                <input type="radio" name="priority" value="low" required>
                                                <span class="radio-label">
                                                    <span class="priority-badge low">Low</span>
                                                    <span class="priority-desc">Minor issue, no immediate action required</span>
                                                </span>
                                            </label>
                                            <label class="radio-option">
                                                <input type="radio" name="priority" value="medium" checked required>
                                                <span class="radio-label">
                                                    <span class="priority-badge medium">Medium</span>
                                                    <span class="priority-desc">Needs attention but not urgent</span>
                                                </span>
                                            </label>
                                            <label class="radio-option">
                                                <input type="radio" name="priority" value="high" required>
                                                <span class="radio-label">
                                                    <span class="priority-badge high">High</span>
                                                    <span class="priority-desc">Urgent issue requiring immediate attention</span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Contact Preference -->
                                    <div class="form-group">
                                        <label for="contact_method" class="form-label">
                                            Preferred Contact Method
                                        </label>
                                        <select id="contact_method" name="contact_method" class="form-select">
                                            <option value="email">Email</option>
                                            <option value="phone">Phone Call</option>
                                            <option value="sms">SMS</option>
                                            <option value="in_app">In-App Notification</option>
                                        </select>
                                    </div>

                                    <!-- Terms Agreement -->
                                    <div class="form-group">
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="terms" required>
                                            <span class="checkbox-text">
                                                I confirm that the information provided is accurate and I understand that false complaints may result in account suspension.
                                            </span>
                                        </label>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="form-actions">
                                        <button type="button" class="btn-cancel" onclick="window.history.back()">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn-submit">
                                            <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                            </svg>
                                            Submit Complaint
                                        </button>
                                    </div>
                                </form>

                                <!-- Help Section -->
                                <div class="help-section">
                                    <h3 class="help-title">Need Immediate Assistance?</h3>
                                    <p class="help-text">For urgent matters, please contact our driver support team:</p>
                                    <div class="contact-options">
                                        <a href="tel:+94712345678" class="contact-btn">
                                            <svg class="contact-icon" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                            </svg>
                                            Call Support
                                        </a>
                                        <a href="mailto:support@homeplate.com" class="contact-btn">
                                            <svg class="contact-icon" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                                            </svg>
                                            Email Support
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Navigation -->
    <?php include '../../includes/components/footer.php'; ?>

    <script>
        // Character counter for description
        const descriptionField = document.getElementById('description');
        const charCount = document.getElementById('charCount');

        descriptionField.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Form validation and submission
        document.getElementById('complaintForm').addEventListener('submit', function(e) {
            // Basic validation
            const category = document.getElementById('category').value;
            const subject = document.getElementById('subject').value;
            const description = document.getElementById('description').value;
            const orderId = document.getElementById('order_id').value;
            const terms = document.querySelector('input[name="terms"]').checked;

            if (!orderId || !category || !subject || !description || !terms) {
                e.preventDefault();
                alert('Please fill in all required fields and accept the terms.');
                return;
            }

            // Show confirmation
            if (!confirm('Are you sure you want to submit this complaint?')) {
                e.preventDefault();
            }
        });
    </script>
</body>

</html>
