<?php
require_once '../../../includes/Auth.php';
require_once '../../../includes/Complaints.php';

$session = Auth::isLoggedIn('customer');
if (!$session) {
    http_response_code(401);
    echo '<div style="color:#b42318">Unauthorized</div>';
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo '<div style="color:#b42318">Invalid complaint id</div>';
    exit;
}

$complaints = new Complaint();
$res = $complaints->getById($id);
if (!($res['success'] ?? false) || empty($res['data'])) {
    echo '<div style="color:#b42318">Complaint not found</div>';
    exit;
}
$complaint = $res['data'][0];
// Ensure this user owns the complaint
if ((int) ($complaint['complainant_id'] ?? 0) !== (int) $session['user_id']) {
    echo '<div style="color:#b42318">Forbidden</div>';
    exit;
}

// Render details
?>
<div style="padding:2rem;display: flex; flex-direction:column; gap:12px;">
    <h2 style="margin:1rem 0;">Complaint #<?php echo htmlspecialchars($complaint['id']); ?></h2>
    <p><strong>Order:</strong> <?php echo htmlspecialchars($complaint['order_id'] ?? ''); ?></p>
    <p><strong>Against:</strong> <?php echo htmlspecialchars(ucfirst($complaint['complaint_against_type'] ?? '')); ?> <?php echo !empty($complaint['complaint_against_id']) ? '(' . htmlspecialchars($complaint['complaint_against_id']) . ')' : ''; ?></p>
    <p><strong>Description:</strong></p>
    <div style="padding:8px; background:#fafafa; border-radius:6px;"><?php echo nl2br(htmlspecialchars($complaint['description'] ?? '')); ?></div>
    <p style="margin-top:0.75rem;"><strong>Status:</strong> <span style="font-weight:700;"><?php echo htmlspecialchars(ucfirst($complaint['status'] ?? 'pending')); ?></span></p>
    <?php if (!empty($complaint['admin_notes'])): ?>
        <p><strong>Admin Notes:</strong></p>
        <div style="padding:8px; background:#fff8e1; border-radius:6px; white-space:pre-wrap;"><?php echo nl2br(htmlspecialchars($complaint['admin_notes'])); ?></div>
    <?php endif; ?>
    <p><strong>Submitted:</strong> <?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($complaint['created_at'] ?? ''))); ?></p>
    <p><strong>Resolved:</strong> <?php echo !empty($complaint['resolved_at']) ? htmlspecialchars(date('Y-m-d H:i', strtotime($complaint['resolved_at']))) : '-'; ?></p>
</div>
