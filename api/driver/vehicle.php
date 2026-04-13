<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Database.php';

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

try {
    $db = new Database();
    $db->runQuery(
        "UPDATE delivery_profiles SET vehicle_type = ?, vehicle_plate = ? WHERE user_id = ?",
        [$input['vehicle_type'], trim((string) $input['license_plate']), $userId]
    );
    echo json_encode(['success' => true, 'message' => 'Vehicle saved']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
