<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Users/Driver.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = (int) $session['user_id'];
$driver = new Driver();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $result = $driver->getProfileWithUser($userId);
        $profile = $result['data'] ?? null;

        $vehicle = [
            'vehicle_type' => $profile['vehicle_type'] ?? null,
            'license_plate' => $profile['vehicle_plate'] ?? null,
        ];

        echo json_encode([
            'success' => true,
            'profile' => $profile,
            'vehicle' => $vehicle,
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$raw = json_decode(file_get_contents('php://input'), true) ?: [];
$first = trim($raw['first_name'] ?? '');
$last = trim($raw['last_name'] ?? '');
$phone = trim($raw['phone'] ?? '');
if ($first === '' || $last === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'first_name and last_name are required']);
    exit;
}

try {
    $result = $driver->updateProfileAndEmail($userId, [
        'first_name' => $first,
        'last_name' => $last,
        'phone' => $phone,
        'email' => $raw['email'] ?? '',
    ]);
    if (!$result['success']) {
        http_response_code(400);
        echo json_encode($result);
        exit;
    }
    echo json_encode(['success' => true, 'message' => 'Profile updated']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
