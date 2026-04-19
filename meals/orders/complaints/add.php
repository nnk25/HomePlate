<!DOCTYPE html>
<?php
session_start();
require_once '../../../includes/Auth.php';

$session = Auth::isLoggedIn('customer');
if (!$session) {
    header('Location: ../../../login/index.php');
    exit;
}

$prefillOrderId = trim((string) ($_GET['order_id'] ?? ''));
$flashError = $_GET['error'] ?? '';
// Determine whether to show driver option based on order attributes
$showDriverOption = true;
if ($prefillOrderId !== '') {
    require_once '../../../includes/Order.php';
    $orderObj = new Order();
    try {
        $r = $orderObj->getOrderByOrderId($prefillOrderId);
        if (!empty($r) && !empty($r['success']) && !empty($r['data'])) {
            $orderRow = $r['data'][0];
            $deliveryMethod = strtolower((string)($orderRow['delivery_method'] ?? ''));
            $orderStatus = strtolower((string)($orderRow['order_status'] ?? ''));
            // hide driver option if delivery_method is pickup OR order_status is not picked_up/delivered
            if ($deliveryMethod === 'pickup' || !in_array($orderStatus, ['picked_up', 'delivered'], true)) {
                $showDriverOption = false;
            }
        }
    } catch (Exception $e) {
        // on error, keep driver option visible by default
        $showDriverOption = true;
    }
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Complaint - HomePlate</title>
    <link rel="stylesheet" href="../../../assets/css/driver/make-complaints.css" />
    <link rel="stylesheet" href="../../../assets/css/driver/driver_sidebar.css" />
</head>

<body>
    <?php include "../../../includes/components/navbar.php"; ?>

    <div style="display: flex;">

        <div style="flex-grow:1;">
            <div class="main-container">
                <div class="content-wrapper">
                    <!-- Header -->
                    <header class="header">
                        <div class="container">
                            <div class="header-content">
                                <a href="index.php" class="back-link">
                                    <svg class="back-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Back to Complaints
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
                                            <?php if ($showDriverOption): ?>
                                                <option value="driver_behavior">Driver Behavior</option>
                                            <?php endif; ?>
                                            <option value="payment_issue">Payment Issue</option>
                                            <option value="chef_issue">Chef Issue</option>
                                            <option value="order_incorrect">Incorrect Order Details</option>
                                            <option value="safety_concern">Safety Concern</option>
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

                                    Contact Preference
                                    <div class="form-group">
                                        <label for="contact_method" class="form-label">
                                            Preferred Contact Method
                                        </label>
                                        <select id="contact_method" name="contact_method" class="form-select">
                                            <option value="email">Email</option>
                                            <option value="phone">Phone Call</option>
                                            <option value="sms">SMS</option>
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
                             
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Navigation -->
    <?php include "../../../includes/components/footer.php"; ?>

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
