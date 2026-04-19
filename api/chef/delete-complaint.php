<?php
session_start();

require_once '../../includes/Auth.php';
require_once '../../includes/Database.php';

$session = Auth::isLoggedIn('chef');
if (!$session) {
    header('Location: ../../login/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../chef/complaints.php');
    exit;
}

$chefId = (int) ($session['user_id'] ?? 0);
$complaintId = (int) ($_POST['complaint_id'] ?? 0);

if ($complaintId <= 0) {
    $_SESSION['flash_error'] = 'Invalid complaint selected.';
    header('Location: ../../chef/complaints.php');
    exit;
}

$db = new Database();
$lookup = $db->runQuery(
    "SELECT id, complainant_id, status FROM complaints WHERE id = ? LIMIT 1",
    [$complaintId]
);

if (!($lookup['success'] ?? false) || empty($lookup['data'])) {
    $_SESSION['flash_error'] = 'Complaint not found.';
    header('Location: ../../chef/complaints.php');
    exit;
}

$row = $lookup['data'][0];
if ((int) ($row['complainant_id'] ?? 0) !== $chefId) {
    $_SESSION['flash_error'] = 'You can only remove your own complaints.';
    header('Location: ../../chef/complaints.php');
    exit;
}

if (strtolower((string) ($row['status'] ?? '')) !== 'resolved') {
    $_SESSION['flash_error'] = 'Only resolved complaints can be removed.';
    header('Location: ../../chef/complaints.php');
    exit;
}

$deleteResult = $db->runQuery("DELETE FROM complaints WHERE id = ?", [$complaintId]);
if (!($deleteResult['success'] ?? false)) {
    $_SESSION['flash_error'] = 'Failed to remove complaint. Please try again.';
    header('Location: ../../chef/complaints.php');
    exit;
}

$_SESSION['flash_success'] = 'Resolved complaint removed successfully.';
header('Location: ../../chef/complaints.php');
exit;
