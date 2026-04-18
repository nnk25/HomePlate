<?php
session_start();

require_once '../../../includes/Auth.php';
require_once '../../../includes/Order.php';
require_once '../../../includes/Database.php';

$session = Auth::isLoggedIn('customer');
if (!$session) {
    header('Location: ../../login/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$customerId = (int) $session['user_id'];
$orderNumber = trim((string) ($_POST['order_id'] ?? ''));
$category = trim((string) ($_POST['category'] ?? ''));
$subject = trim((string) ($_POST['subject'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$priority = trim((string) ($_POST['priority'] ?? 'medium'));
$contactMethod = trim((string) ($_POST['contact_method'] ?? 'in_app'));
$termsAccepted = isset($_POST['terms']);

if ($orderNumber === '' || $category === '' || $subject === '' || $description === '' || !$termsAccepted) {
    header('Location: add.php?order_id=' . urlencode($orderNumber) . '&error=' . urlencode('Please fill all required fields.'));
    exit;
}

$db = new Database();
$orderLookup = $db->runQuery(
    "SELECT order_number, customer_id, cook_id, delivery_agent_id
     FROM orders
     WHERE order_number = ? LIMIT 1",
    [$orderNumber]
);

if (!$orderLookup['success'] || empty($orderLookup['data'])) {
    header('Location: add.php?order_id=' . urlencode($orderNumber) . '&error=' . urlencode('Order not found.'));
    exit;
}

$orderRow = $orderLookup['data'][0];
if ((int) ($orderRow['customer_id'] ?? 0) !== $customerId) {
    header('Location: add.php?order_id=' . urlencode($orderNumber) . '&error=' . urlencode('You can only complain about your own assigned orders.'));
    exit;
}

// $complaintAgainstType = 'driver';
// $complaintAgainstId = null;

if ($category === 'safety_concern' || $category === 'order_incorrect' || $category === 'chef_issue') {
    $complaintAgainstType = 'cook';
    $complaintAgainstId = !empty($orderRow['cook_id']) ? (int) $orderRow['cook_id'] : null;
} elseif ($category === 'driver_behavior') {
    $complaintAgainstType = 'driver';
    $complaintAgainstId = !empty($orderRow['delivery_agent_id']) ? (int) $orderRow['delivery_agent_id'] : null;
} else {
    $complaintAgainstType = 'system';
    $complaintAgainstId = 1;
}

$compiledDescription = "Category: {$category}\n"
    . "Priority: {$priority}\n"
    . "Contact method: {$contactMethod}\n"
    . "Subject: {$subject}\n\n"
    . $description;

try {
    $orderObj = new Order();
    $orderObj->fileComplaint($orderNumber, $customerId, $complaintAgainstType, $complaintAgainstId, $compiledDescription);
    header('Location: index.php?order_id=' . urlencode($orderNumber) . '&success=' . urlencode('Complaint submitted successfully.'));
    exit;
} catch (Exception $e) {
    header('Location: add.php?order_id=' . urlencode($orderNumber) . '&error=' . urlencode($e->getMessage()));
    exit;
}
?>
