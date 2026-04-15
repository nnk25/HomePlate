<?php
require_once __DIR__ . '/../../includes/Users/Vehicle.php';
require_once __DIR__ . '/../../includes/Auth.php';

function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$user_id = (int) $session['user_id'];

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

$vehicleData = [
    'vehicle_type' => $input['vehicle_type'],
    'vehicle_make' => $input['vehicle_make'],
    'vehicle_model' => $input['vehicle_model'] ?? '',
    'license_plate' => $input['license_plate'],
    'insurance_number' => $input['insurance_number'],
    'insurance_expiry' => $input['insurance_expiry'],
];

$vehicleModel = new Vehicle();
try {
    $vehicleModel->replaceVehicleForAgent($user_id, $vehicleData, null);
    jsonResponse(['success' => true, 'message' => 'Vehicle saved']);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
