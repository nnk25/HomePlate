<?php
require_once __DIR__ . '/../../includes/Users/vehicle.php';
require_once __DIR__ . '/../../includes/Auth.php';

// Basic JSON response helper
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$user_id = $_SESSION['user_id'];

// Accept POST as JSON or form-encoded
$input = $_POST;
if (empty($input)) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        $input = $decoded;
    }
}

$required = ['vehicle_type', 'vehicle_make', 'license_plate', 'insurance_number', 'insurance_expiry'];
foreach ($required as $r) {
    if (empty($input[$r])) {
        jsonResponse(['success' => false, 'message' => "Missing field: $r"], 400);
    }
}

$vehicleModel = new Vehicle();
try {
    $vehicleModel->addVehicle([
        'delivery_agent_id' => $user_id,
        'vehicle_type' => $input['vehicle_type'],
        'vehicle_make' => $input['vehicle_make'],
        'vehicle_model' => $input['vehicle_model'] ?? '',
        'license_plate' => $input['license_plate'],
        'insurance_number' => $input['insurance_number'],
        'insurance_expiry' => $input['insurance_expiry']
    ]);

    jsonResponse(['success' => true, 'message' => 'Vehicle added']);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
