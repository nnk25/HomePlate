<!DOCTYPE html>
<?php
session_start();
require_once '../includes/Auth.php';
require_once '../includes/Database.php';
require_once '../includes/Order.php';
require_once '../includes/Complaints.php';

$session = Auth::isLoggedIn('chef');
if (!$session) {
    header('Location: ../login/index.php');
    exit;
}

// $auth = new Auth();
// $isSetupComplete = $auth->isChefSetupComplete($_SESSION['user_id'] ?? 0);
// if(!$isSetupComplete) {
//     header("Location: setup.php");
//     exit();
// }

$chefId = (int) ($session['user_id'] ?? 0);
$prefillOrderId = trim((int) ($_GET['order_id'] ?? ''));
$prefillAgainstType = trim((string) ($_GET['against'] ?? 'customer'));
$allowedAgainstTypes = ['customer', 'driver', 'system'];
if (!in_array($prefillAgainstType, $allowedAgainstTypes, true)) {
    $prefillAgainstType = 'customer';
}

$flashError = (string) ($_SESSION['flash_error'] ?? '');
$flashSuccess = (string) ($_SESSION['flash_success'] ?? '');
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
$showForm = isset($_GET['make']) || $flashError !== '';

$db = new Database();
$orderObj = new Order($db);
$complaintObj = new Complaint($db);
$deliveredOrdersResult = $orderObj->getDeliveredOrderResultsByCookId($chefId);
$myComplaintsResult = $complaintObj->getComplaintsByUserId($chefId);

$deliveredOrders = [];
if (($deliveredOrdersResult['success'] ?? false) && !empty($deliveredOrdersResult['data'])) {
    $deliveredOrders = $deliveredOrdersResult['data'];
}

$myComplaints = [];
if (($myComplaintsResult['success'] ?? false) && !empty($myComplaintsResult['data'])) {
    $myComplaints = $myComplaintsResult['data'];
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints</title>
    <link rel="stylesheet" href="../assets/css/chef/complaints.css" />
    <link rel="stylesheet" href="../assets/css/chef/chef_sidebar.css" />
</head>

<body>
    <?php include "../includes/components/navbar.php"; ?>
 
        
    <div class="main-container">
        <?php include '../includes/components/chef_sidebar.php'; ?>
        <div class="content-wrapper">

            <!-- Main Content -->
            <div class="main-content">
                <div class="page-title-description">
                    <div class="page-title">Complaints</div>
                    <div class="page-description">Track complaints you submitted and their current status</div>
                </div>
                <div class="container">

                    <div class="complaints-layout">
                        <div>
                            <div class="complaint-card table-card">
                                <div class="card-header table-header-row">
                                    <button id="openComplaintFormBtn" type="button" class="make-btn table-make-btn">Make Complaint</button>
                                </div>

                                <div class="status-table-wrap">
                                    <table class="status-table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Order Reference</th>
                                                <th>Against</th>
                                                <th>Description</th>
                                                <th>Status</th>
                                                <th>Submitted At</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($myComplaints)): ?>
                                                <?php foreach ($myComplaints as $complaint): ?>
                                                    <?php
                                                    $status = strtolower((string) ($complaint['status'] ?? 'open'));
                                                    $allowedStatuses = ['open', 'resolved'];
                                                    if (!in_array($status, $allowedStatuses, true)) {
                                                        $status = 'open';
                                                    }
                                                    $submittedAt = (string) ($complaint['created_at'] ?? '');
                                                    ?>
                                                    <tr>
                                                        <td>#<?php echo (int) ($complaint['id'] ?? 0); ?></td>
                                                        <td><?php echo htmlspecialchars((string) ($complaint['order_id'] ?? '')); ?></td>
                                                        <td><?php echo htmlspecialchars(ucfirst((string) ($complaint['complaint_against_type'] ?? ''))); ?></td>
                                                        <td><?php echo nl2br(htmlspecialchars((string) ($complaint['description'] ?? ''))); ?></td>
                                                        <td><span class="status-pill status-<?php echo htmlspecialchars($status); ?>"><?php echo htmlspecialchars($status); ?></span></td>
                                                        <td><?php echo htmlspecialchars($submittedAt !== '' ? $submittedAt : '-'); ?></td>
                                                        <td>
                                                            <?php if ($status === 'resolved'): ?>
                                                                <form method="POST" action="../api/chef/delete-complaint.php" onsubmit="return confirm('Remove this resolved complaint from your table?');">
                                                                    <input type="hidden" name="complaint_id" value="<?php echo (int) ($complaint['id'] ?? 0); ?>">
                                                                    <button type="submit" class="row-remove-btn">Remove</button>
                                                                </form>
                                                            <?php else: ?>
                                                                <span class="action-disabled">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="7" style="text-align: center; color: #667085;">No complaints submitted yet.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div id="complaintFormPanel" class="complaint-card <?php echo $showForm ? 'form-panel-visible' : 'form-panel-hidden'; ?>">
                                <div class="card-header">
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

                                <?php if ($flashSuccess !== ''): ?>
                                    <div style="margin-bottom: 16px; color: #067647; background: #ecfdf3; border: 1px solid #abefc6; padding: 12px; border-radius: 8px;">
                                        <?php echo htmlspecialchars($flashSuccess); ?>
                                    </div>
                                <?php endif; ?>

                                <form id="complaintForm" method="POST" action="../api/chef/submit-complaint.php" class="complaint-form">
                            
                                    <!-- Order Reference -->
                                    <div class="form-group">
                                        <label for="order_id" class="form-label">
                                            Order Reference <span class="required">*</span>
                                        </label>
                                        <select id="order_id" name="order_id" class="form-select" required>
                                            <option value="">Select a delivered order</option>
                                            <?php foreach ($deliveredOrders as $order): ?>
                                                <?php $orderNumber = (string) ($order['order_number'] ?? ''); ?>
                                                <option value="<?php echo htmlspecialchars($orderNumber); ?>" <?php echo ($orderNumber === $prefillOrderId) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($orderNumber); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="form-hint">Only your delivered orders are shown here.</small>
                                    </div>

                                    <!-- Complaint Against -->
                                    <div class="form-group">
                                        <label for="complaint_against_type" class="form-label">
                                            Complaint Against <span class="required">*</span>
                                        </label>
                                        <select id="complaint_against_type" name="complaint_against_type" class="form-select" required>
                                            <option value="customer" <?php echo $prefillAgainstType === 'customer' ? 'selected' : ''; ?>>Customer</option>
                                            <option value="driver" <?php echo $prefillAgainstType === 'driver' ? 'selected' : ''; ?>>Driver</option>
                                            <option value="system" <?php echo $prefillAgainstType === 'system' ? 'selected' : ''; ?>>System</option>
                                        </select>
                                        <small class="form-hint">You can submit complaints against the customer or assigned driver for the selected order.</small>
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
                                        <button type="button" id="cancelComplaintFormBtn" class="btn-cancel">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn-submit">
                                            Submit Complaint
                                        </button>
                                    </div>
                                </form>

                                <?php if (empty($deliveredOrders)): ?>
                                    <p style="margin-top: 14px; color: #667085;">No delivered orders found yet. Complaints can be submitted after an order is delivered.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Footer Navigation -->
    <?php include '../includes/components/footer.php'; ?>

    <script>
        // Character counter for description
        const descriptionField = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        const formPanel = document.getElementById('complaintFormPanel');
        const openComplaintFormBtn = document.getElementById('openComplaintFormBtn');
        const cancelComplaintFormBtn = document.getElementById('cancelComplaintFormBtn');

        openComplaintFormBtn.addEventListener('click', function() {
            formPanel.classList.remove('form-panel-hidden');
            formPanel.classList.add('form-panel-visible');
            formPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        cancelComplaintFormBtn.addEventListener('click', function() {
            formPanel.classList.remove('form-panel-visible');
            formPanel.classList.add('form-panel-hidden');
        });

        descriptionField.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Form validation and submission
        document.getElementById('complaintForm').addEventListener('submit', function(e) {
            // Basic validation
            const description = document.getElementById('description').value;
            const orderId = document.getElementById('order_id').value;
            const complaintAgainstType = document.getElementById('complaint_against_type').value;
            const terms = document.querySelector('input[name="terms"]').checked;

            if (!orderId || !complaintAgainstType || !description || !terms) {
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
