<?php
require_once '../includes/Database.php'; // Include your DB connection
//session_start(); // To access logged-in user ID
// ------------------------------
// FUNCTION TO ADD PERSONAL INFO
// ------------------------------
function addPersonalInfo($userId, $firstName, $lastName, $phone, $profileImagePath = null) {
    $conn = Database::getConnection();

    // SQL query
    $sql = "INSERT INTO delivery_profiles (user_id, first_name, last_name, profile_image, phone)
            VALUES (:userId, :firstName, :lastName, :profileImage, :phone)";

    $stmt = $conn->prepare($sql);

    // Bind parameters
    $stmt->bindParam(':userId', $userId);
    $stmt->bindParam(':firstName', $firstName);
    $stmt->bindParam(':lastName', $lastName);
    $stmt->bindParam(':profileImage', $profileImagePath);
    $stmt->bindParam(':phone', $phone);

    // Execute the query
    if ($stmt->execute()) {
        echo "✅ Personal information added successfully!";
    } else {
        echo "❌ Failed to add personal information.";
    }
}

// ------------------------------
// CALL FUNCTION WHEN FORM SUBMITS
// ------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_SESSION['user_id'] ?? null;
    $userId = $_COOKIE['userid'] ?? null;
    

    if (!$userId) {
        echo "❌ User not logged in!";
        exit;
    }

    // Get form data
    $fullName = $_POST['fullName'];
    $phone = $_POST['phone'];

    // Split full name into first and last name
    $nameParts = explode(" ", trim($fullName), 2);
    $firstName = $nameParts[0];
    $lastName = $nameParts[1] ?? ''; // if no last name entered

    // Handle profile image upload (optional)
    $profileImagePath = null;
    if (isset($_FILES['photoInput']) && $_FILES['photoInput']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "../uploads/profile_images/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = basename($_FILES['photoInput']['name']);
        $targetFilePath = $uploadDir . time() . "_" . $fileName;

        if (move_uploaded_file($_FILES['photoInput']['tmp_name'], $targetFilePath)) {
            $profileImagePath = $targetFilePath;
        } else {
            echo "⚠️ Error uploading profile image.";
        }
    }

    // Call function
    addPersonalInfo($userId, $firstName, $lastName, $phone, $profileImagePath);
}
?>
