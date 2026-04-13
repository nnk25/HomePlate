<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Users/Vehicle.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$userId = (int) $session['user_id'];

$input = $_POST;
if (empty($input)) {
    $decoded = json_decode(file_get_contents('php://input'), true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $input = $decoded;
    }
}

$required = ['vehicle_type', 'license_plate'];
foreach ($required as $r) {
    if (empty($input[$r])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Missing field: $r"]);
        exit;
    }
}

$vehicleData = [
    'vehicle_type' => $input['vehicle_type'],
    'vehicle_make' => $input['vehicle_make'] ?? '',
    'vehicle_model' => $input['vehicle_model'] ?? '',
    'license_plate' => $input['license_plate'],
    'insurance_number' => $input['insurance_number'] ?? '',
    'insurance_expiry' => $input['insurance_expiry'] ?? null,
];

$photoRelative = null;
if (!empty($_FILES['vehicle_photo']['tmp_name']) && is_uploaded_file($_FILES['vehicle_photo']['tmp_name'])) {
    $uploadDir = __DIR__ . '/../../uploads/drivers/vehicles/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $ext = pathinfo($_FILES['vehicle_photo']['name'], PATHINFO_EXTENSION);
    $ext = $ext ? preg_replace('/[^a-zA-Z0-9]/', '', $ext) : 'jpg';
    $newName = 'v_' . $userId . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest = $uploadDir . $newName;
    if (!move_uploaded_file($_FILES['vehicle_photo']['tmp_name'], $dest)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to save vehicle photo']);
        exit;
    }
    $photoRelative = 'uploads/drivers/vehicles/' . $newName;
}

try {
    $vehicle = new Vehicle();
    try {
        $vehicle->replaceVehicleForAgent($userId, $vehicleData, $photoRelative);
    } catch (Exception $e) {
        if ($photoRelative !== null && strpos($e->getMessage(), 'vehicle_photo') !== false) {
            $vehicle->replaceVehicleForAgent($userId, $vehicleData, null);
            echo json_encode([
                'success' => true,
                'message' => 'Vehicle saved (add vehicle_photo column via sql_files/add_vehicle_photo_delivery_vehicles.sql to enable photo storage)',
            ]);
            exit;
        }
        throw $e;
    }
    echo json_encode(['success' => true, 'message' => 'Vehicle saved', 'vehicle_photo' => $photoRelative]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
