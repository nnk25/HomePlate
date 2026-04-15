<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Users/Driver.php';
require_once __DIR__ . '/../../includes/Users/Vehicle.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = (int) $session['user_id'];
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $conn = $db->getConnection();
        $stmt = $conn->prepare(
            "SELECT dp.first_name, dp.last_name, dp.phone, dp.is_online, u.email
             FROM delivery_profiles dp
             INNER JOIN users u ON u.id = dp.user_id
             WHERE dp.user_id = ? LIMIT 1"
        );
        $stmt->execute([$userId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);

        $veh = new Vehicle();
        $vehRes = $veh->getVehiclesByAgentId($userId);
        $vehicle = ($vehRes['success'] && !empty($vehRes['data'])) ? $vehRes['data'][0] : null;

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
    $driver = new Driver();
    $driver->updateBasicProfile($userId, [
        'first_name' => $first,
        'last_name' => $last,
        'phone' => $phone,
    ]);

    if (array_key_exists('email', $raw)) {
        $emailTrim = trim((string) $raw['email']);
        if ($emailTrim !== '') {
            $db->runQuery('UPDATE users SET email = ? WHERE id = ?', [$emailTrim, $userId]);
        }
    }

    echo json_encode(['success' => true, 'message' => 'Profile updated']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
