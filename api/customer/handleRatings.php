<?php
require_once '../../includes/Rate.php';
require_once '../../includes/Auth.php';

$auth = new Auth();
$userSession = $auth->isLoggedIn("customer");

if (!$userSession) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $orderId = $input['orderId'] ?? null;
    $ratingType = $input['ratingType'] ?? null;
    $ratedId = $input['ratedId'] ?? null;
    $ratingValue = $input['ratingValue'] ?? null;
    $reviewText = isset($input['reviewText']) ? trim((string)$input['reviewText']) : '';
    if (!$orderId || !$ratingType || !$ratedId || !$ratingValue) {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
        exit();
    }

    try {
        $rating = new Rating();

        $revieweeType = null;

        switch ($ratingType) {
            case 'chef':
                $revieweeType = 'cook';
                break;
            case 'driver':
                $revieweeType = 'driver';
                break;
            case 'meal':
                $revieweeType = 'meal';
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid rating type']);
                exit();
        }

        $reviewerId = $userSession['user_id'];
        $reviewerType = 'customer';; 
        // Pass review text when available (e.g., chef review)
        $rating->addRating($orderId, $reviewerId, $reviewerType, $ratedId, $revieweeType, $ratingValue, $reviewText);
        $rating->modifyAverageRating($ratedId, $revieweeType, $ratingValue);

        echo json_encode(['success' => true, 'message' => 'Rating submitted successfully']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>