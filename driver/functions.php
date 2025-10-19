<?php
require_once '../includes/Database.php';


function addVehicle($userId, $type, $make, $model, $licensePlate, $insuranceNumber, $insuranceExpiry) {
$conn = Database::getConnection();

$sql ="INSERT INTO delivery_vehicles(delivery_agent_id, vehicle_type,vehicle_make, vehicle_model, license_plate, insurance_number, insurance_expiry) VALUES (:userId, :vehicleType, :vehicleMake, :vehicleModel, :licensePlate, :insuranceNumber, :insuranceExpiry)";
$params = [
    'userId' => $userId,
    'vehicleType' => $type,
    'vehicleMake' => $make,
    'vehicleModel' => $model,
    'licensePlate' => $licensePlate,
    'insuranceNumber' => $insuranceNumber,
    'insuranceExpiry' => $insuranceExpiry
];

$result =$conn->runquery($sql, $params);

if ($result['success']){
    echo "<script>alert('Vehicle added successfully!');</script>";
}else{
    echo "<script>alert('Failed to add vehicle. Please try again.');</script>";
}
}
header("Location:edit-profile.php");
exit;

?>