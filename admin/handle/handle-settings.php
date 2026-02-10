<?php
session_start();
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/Settings.php';

// Check if user is admin
$auth = new Auth();
if(!$auth->isLoggedIn("admin")) {
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'message' => 'Unauthorized access']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $settings = new Settings();
    
    if ($action === 'update_delivery_fee') {
        $baseFee = $_POST['base_fee'] ?? '';
        
        // Get admin user ID from session
        $adminId = $_SESSION['user_id'] ?? null;
        
        $result = $settings->updateDeliveryFee($baseFee, $adminId);
        
        header('Content-Type: application/json');
        echo json_encode([
            'ok' => $result['success'],
            'message' => $result['message']
        ]);
        exit;
    }
    
    if ($action === 'update_setting') {
        $key = $_POST['setting_key'] ?? '';
        $value = $_POST['setting_value'] ?? '';
        
        // Get admin user ID from session
        $adminId = $_SESSION['user_id'] ?? null;
        
        $result = $settings->updateSetting($key, $value, $adminId);
        
        header('Content-Type: application/json');
        echo json_encode([
            'ok' => $result['success'],
            'message' => $result['message']
        ]);
        exit;
    }
}

// If no valid action
header('Content-Type: application/json');
echo json_encode(['ok' => false, 'message' => 'Invalid action']);
?>
