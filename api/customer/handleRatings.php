<?php
require_once '../../includes/Rate.php';
require_once '../../includes/Auth.php';

// Initialize authentication
$auth = new Auth();
$userSession = $auth->isLoggedIn("customer");

if (!$userSession) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate input
    $orderId = $input['orderId'] ?? null;
    $ratingType = $input['ratingType'] ?? null;
    $ratedId = $input['ratedId'] ?? null;
    $ratingValue = $input['ratingValue'] ?? null;

    if (!$ratingType || !$ratedId || !$ratingValue) {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
        exit();
    }

    try {
        $rating = new Rating();

        // Determine the reviewee type and ID based on the rating type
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

        // Add the rating
        $reviewerId = $userSession['user_id'];
        $reviewerType = 'customer';
        $reviewText = ''; // Optional, can be extended to include review text
        $rating->addRating($orderId, $reviewerId, $reviewerType, $ratedId, $revieweeType, $ratingValue, $reviewText);

        // Update the average rating
        $rating->modifyAverageRating($ratedId, $revieweeType, $ratingValue);

        echo json_encode(['success' => true, 'message' => 'Rating submitted successfully']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>