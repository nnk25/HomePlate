<?php
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Database.php';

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

$required = ['vehicle_type', 'license_plate'];
foreach ($required as $r) {
    if (empty($input[$r])) {
        jsonResponse(['success' => false, 'message' => "Missing field: $r"], 400);
    }
}
try {
    $db = new Database();
    $db->runQuery(
        "UPDATE delivery_profiles SET vehicle_type = ?, vehicle_plate = ? WHERE user_id = ?",
        [$input['vehicle_type'], trim((string) $input['license_plate']), $user_id]
    );
    jsonResponse(['success' => true, 'message' => 'Vehicle saved']);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
