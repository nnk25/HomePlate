<?php
require_once '../includes/Database.php';
session_start();

function addVehicle($userId, $type, $make, $model, $licensePlate, $insuranceNumber, $insuranceExpiry) {
    try {
        // Connect to the database
        $conn = Database::getConnection();

        // SQL query with placeholders
        $sql = "INSERT INTO delivery_vehicles(
                    delivery_agent_id, 
                    vehicle_type,
                    vehicle_make, 
                    vehicle_model, 
                    license_plate, 
                    insurance_number, 
                    insurance_expiry
                ) VALUES (
                    :userId, 
                    :vehicleType, 
                    :vehicleMake, 
                    :vehicleModel, 
                    :licensePlate, 
                    :insuranceNumber, 
                    :insuranceExpiry
                )";

        // Prepare statement
        $stmt = $conn->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':vehicleType', $type);
        $stmt->bindParam(':vehicleMake', $make);
        $stmt->bindParam(':vehicleModel', $model);
        $stmt->bindParam(':licensePlate', $licensePlate);
        $stmt->bindParam(':insuranceNumber', $insuranceNumber);
        $stmt->bindParam(':insuranceExpiry', $insuranceExpiry);

        echo $userId;

        // Execute and return result
        return $stmt->execute();

    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
        return false;
    }
}

// ------------------------------------------------------------------
// Call the function when the form is submitted
// ------------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user ID from session (the logged-in delivery agent)
    $userId = $_SESSION['user_id'];

    // Get values from HTML form
    $type = $_POST['newVehicleType'];
    $make = $_POST['newVehicleMake'];
    $model = $_POST['newVehicleModel'];
    $licensePlate = $_POST['newLicensePlate'];
    $insuranceNumber = $_POST['insuranceNumber'];
    $insuranceExpiry = $_POST['insuranceExpiry'];
    echo  $type;
    // Call the function
    $result = addVehicle(1, $type, $make, $model, $licensePlate, $insuranceNumber, $insuranceExpiry);

    // Show result
    if ($result) {
        echo "✅ Vehicle added successfully!";
    } else {
        echo "❌ Failed to add vehicle.";
    }
}
//header("Location: edit-profile.php");
?>
