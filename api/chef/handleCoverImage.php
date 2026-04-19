<?php
header('Content-Type: application/json');

require_once '../../includes/Users/Chef.php';
require_once '../../includes/Auth.php';

$user = Auth::isLoggedIn('chef');
if (!$user) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$cook_id = (int) $_SESSION['user_id'];

$action = trim((string) ($_POST['action'] ?? 'upload_cover_image'));

if ($action === 'remove_cover_image') {
    try {
        $chef = new Chef();
        $chef->removeCoverImage($cook_id);
        echo json_encode(['status' => 'success', 'message' => 'Cover image removed successfully']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

if (empty($_FILES['cover_image']) || !isset($_FILES['cover_image']['error']) || $_FILES['cover_image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'Image upload error']);
    exit;
}

$image = $_FILES['cover_image'];
$allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
if (!in_array($image['type'], $allowedTypes, true)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid image type']);
    exit;
}

try {
    $chef = new Chef();
    $chef->addCoverImage($cook_id, $image);
    echo json_encode(['status' => 'success', 'message' => 'Cover image uploaded successfully']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
