<?php
session_start();

require_once '../../includes/Auth.php';
require_once '../../includes/Database.php';
require_once '../../includes/Order.php';

$session = Auth::isLoggedIn('chef');
if (!$session) {
    header('Location: ../../login/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location:../../chef/complaints.php');
    exit;
}

$chefId = (int) ($session['user_id'] ?? 0);
$orderNumber = trim((string) ($_POST['order_id'] ?? ''));
$complaintAgainstType = trim((string) ($_POST['complaint_against_type'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$termsAccepted = isset($_POST['terms']);

$redirectWithError = function (string $message, string $orderNumber = '', string $against = ''): void {
    $_SESSION['flash_error'] = $message;
    header('Location: ../../chef/complaints.php?order_id=' . urlencode($orderNumber) . '&against=' . urlencode($against));
    exit;
};

$validAgainstTypes = ['customer', 'driver', 'system'];
if ($orderNumber === '' || $description === '' || !$termsAccepted || !in_array($complaintAgainstType, $validAgainstTypes, true)) {
    $redirectWithError('Please fill all required fields.', $orderNumber, $complaintAgainstType);
}

$db = new Database();
$orderLookup = $db->runQuery(
    "SELECT order_number, customer_id, delivery_agent_id, cook_id, order_status
     FROM orders
     WHERE order_number = ? LIMIT 1",
    [$orderNumber]
);

if (!($orderLookup['success'] ?? false) || empty($orderLookup['data'])) {
    $redirectWithError('Order not found.', $orderNumber, $complaintAgainstType);
}

$orderRow = $orderLookup['data'][0];
if ((int) ($orderRow['cook_id'] ?? 0) !== $chefId) {
    $redirectWithError('You can only complain about your own orders.', $orderNumber, $complaintAgainstType);
}

if (($orderRow['order_status'] ?? '') !== 'delivered') {
    $redirectWithError('Complaints can only be made for delivered orders.', $orderNumber, $complaintAgainstType);
}

$complaintAgainstId = null;
if ($complaintAgainstType === 'customer') {
    $complaintAgainstId = (int) ($orderRow['customer_id'] ?? 0);
    if ($complaintAgainstId <= 0) {
        $redirectWithError('Customer not found for this order.', $orderNumber, 'customer');
    }
}

if ($complaintAgainstType === 'driver') {
    $complaintAgainstId = (int) ($orderRow['delivery_agent_id'] ?? 0);
    if ($complaintAgainstId <= 0) {
        $redirectWithError('No assigned driver found for this order.', $orderNumber, 'driver');
    }
}

$compiledDescription = $description;

try {
    $orderObj = new Order();
    $orderObj->fileComplaint($orderNumber, $chefId, $complaintAgainstType, $complaintAgainstId, $compiledDescription);

    $_SESSION['flash_success'] = 'Complaint submitted successfully.';
    header('Location:../../chef/complaints.php');
    exit;
} catch (Exception $e) {
    $redirectWithError('Failed to submit complaint. Please try again.', $orderNumber, $complaintAgainstType);
}
