<?php
session_start();
require_once '../includes/Auth.php';

$session = Auth::isLoggedIn('delivery_agent');
if (!$session) {
    header('Location: ../login/index.php');
    exit;
}

$userEmail = $session['email'] ?? '';
$userPhone = $session['phone'] ?? '';

// Fetch vehicle type from database
require_once '../includes/Database.php';
$db = new Database();
$vehicleResult = $db->runQuery(
    "SELECT dv.vehicle_type FROM delivery_vehicles dv 
     INNER JOIN delivery_profiles dp ON dv.delivery_agent_id = dp.id 
     WHERE dp.user_id = ? LIMIT 1",
    [$session['user_id']]
);
$userVehicleType = ($vehicleResult['rowCount'] > 0) ? $vehicleResult['data'][0]['vehicle_type'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Updated title for delivery driver -->
    <title>Driver Profile Setup - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/driver/setup.css">
</head>
<body>
    <?php include("../includes/components/navbar.php"); ?>
     <link rel="stylesheet" href="../assets/css/styles.css">
    <div class="container">
        <div class="header">
            <!-- Updated header text for delivery driver -->
            <h1>Driver Profile Setup</h1>
            <p>Complete your profile to start delivering delicious meals to customers</p>
        </div>

        <div class="progress-section">
            <div class="progress-label">
                <span>Profile Completion</span>
                <span>20%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>

        <!-- Updated form ID for driver -->
        <form id="driverProfileForm">
            <!-- Basic Information -->
            <div class="form-section">
                <h2 class="section-title">Basic Information</h2>
                
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userEmail); ?>" readonly style="background-color: #f0f0f0; cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($userPhone); ?>" readonly style="background-color: #f0f0f0; cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <label>Upload Profile Photo</label>
                    <div class="upload-area" onclick="document.getElementById('profilePhoto').click()">
                        <div class="upload-icon">📷</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload Photo</button>
                    </div>
                    <input type="file" id="profilePhoto" name="profilePhoto" accept="image/*" style="display: none;">
                </div>
            </div>

            <!-- Location -->
            <div class="form-section">
                <!-- Updated section title for driver service area -->
                <h2 class="section-title">Service Area</h2>
                
                <div class="form-group">
                    <label for="address">Home Address</label>
                    <input type="text" id="address" name="address" placeholder="Enter your home address" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="Enter your city" required>
                    </div>
                    <div class="form-group">
                        <label for="state">Province</label>
                        <input type="text" id="state" name="state" placeholder="Enter your province" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="postalCode">Postal Code</label>
                        <input type="text" id="postalCode" name="postalCode" placeholder="Enter postal code" required>
                    </div>
                    <div class="form-group">
                        <!-- Updated label for driver service radius -->
                        <label for="serviceRadius">Service Radius (miles)</label>
                        <input type="number" id="serviceRadius" name="serviceRadius" placeholder="Enter service radius" min="1" max="50" required>
                    </div>
                </div>
            </div>

            <!-- About You -->
            <div class="form-section">
                <h2 class="section-title">About You</h2>
                
                <div class="form-group">
                    <label for="bio">Short Bio</label>
                    <!-- Updated placeholder for driver bio -->
                    <textarea id="bio" name="bio" placeholder="Tell customers about your delivery experience and commitment to service..."></textarea>
                </div>

                <div class="form-group">
                    <!-- Updated label for delivery experience -->
                    <label for="experience">Years of Delivery Experience</label>
                    <input type="number" id="experience" name="experience" placeholder="Enter your years of delivery experience" min="0" max="50">
                </div>

                <div class="form-group">
                    <!-- Updated field for vehicle type instead of cuisine -->
                    <label for="vehicleType">Vehicle Type</label>
                    <input type="text" id="vehicleType" name="vehicleType" value="<?php echo htmlspecialchars(ucfirst($userVehicleType)); ?>" readonly style="background-color: #f0f0f0; cursor: not-allowed;">
                </div>
            </div>

            <!-- Vehicle Information -->
            <div class="form-section">
                <!-- New section for vehicle information -->
                <h2 class="section-title">Vehicle Information</h2>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="vehicleMake">Vehicle Make</label>
                        <input type="text" id="vehicleMake" name="vehicleMake" placeholder="e.g., Toyota" required>
                    </div>
                    <div class="form-group">
                        <label for="vehicleModel">Vehicle Model</label>
                        <input type="text" id="vehicleModel" name="vehicleModel" placeholder="e.g., Camry" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="vehicleYear">Year</label>
                        <input type="number" id="vehicleYear" name="vehicleYear" placeholder="e.g., 2020" min="1990" max="2025" required>
                    </div>
                    <div class="form-group">
                        <label for="licensePlate">License Plate</label>
                        <input type="text" id="licensePlate" name="licensePlate" placeholder="Enter license plate" required>
                    </div>
                </div>

                <div class="form-group">
                    <!-- Vehicle photo upload instead of dish photo -->
                    <label>Upload Vehicle Photo</label>
                    <div class="upload-area" onclick="document.getElementById('vehiclePhoto').click()">
                        <div class="upload-icon">🚗</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload Photo</button>
                    </div>
                    <input type="file" id="vehiclePhoto" name="vehiclePhoto" accept="image/*" style="display: none;">
                </div>
            </div>

            <!-- Documents -->
            <div class="form-section">
                <!-- Updated section for driver documents -->
                <h2 class="section-title">Required Documents</h2>
                
                <div class="form-group">
                    <!-- Driver's license upload instead of food license -->
                    <label>Upload Driver's License</label>
                    <div class="upload-area" onclick="document.getElementById('driversLicense').click()">
                        <div class="upload-icon">📄</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload License</button>
                    </div>
                    <input type="file" id="driversLicense" name="driversLicense" accept=".pdf,.jpg,.jpeg,.png" style="display: none;" required>
                </div>

                <div class="form-group">
                    <!-- Insurance document upload -->
                    <label>Upload Vehicle Insurance</label>
                    <div class="upload-area" onclick="document.getElementById('insurance').click()">
                        <div class="upload-icon">📋</div>
                        <div class="upload-text">Drag and drop or click to upload</div>
                        <button type="button" class="upload-button">Upload Insurance</button>
                    </div>
                    <input type="file" id="insurance" name="insurance" accept=".pdf,.jpg,.jpeg,.png" style="display: none;" required>
                </div>
            </div>

            <!-- Available Working Days/Hours -->
            <div class="form-section">
                <h2 class="section-title">Available Working Days/Hours</h2>
                
                <div class="form-group">
                    <!-- Updated placeholder for driver availability -->
                    <label for="workingHours">Enter available days/hours</label>
                    <textarea id="workingHours" name="workingHours" placeholder="e.g., Monday-Friday: 11 AM - 9 PM, Saturday-Sunday: 10 AM - 10 PM"></textarea>
                </div>
            </div>

            <button type="submit" class="save-button"><a href= "profile/driver-profile.php">Save and Continue</a></button>
        </form>
    </div>

    <script>
        document.getElementById('driverProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Update progress
            const progressFill = document.querySelector('.progress-fill');
            const progressText = document.querySelector('.progress-label span:last-child');
            
            progressFill.style.width = '100%';
            progressText.textContent = '100%';
            
            // Show success message
            alert('Driver profile setup completed successfully!');
        });

    </script>
</body>
</html>
