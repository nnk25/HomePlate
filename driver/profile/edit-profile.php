<?php ob_start(); ?>
<?php
                        if(!isset($_SESSION) ) { 
                            session_start(); 
                        }
                        $driverId = $_SESSION['user_id'];
                        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - HomePlate</title>
    <link rel="stylesheet" href="edit-profile.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                    <span>←</span>
                </button>
                <h1 class="header-title">Edit Profile</h1>
                <div class="header-spacer"></div>
            </div>
        </header>

        <!-- Main Content -->
        
        <main class="main-content">
                <!-- Profile Photo Section -->
                <section class="form-section profile-photo-section">
                    <div class="profile-photo-container">
                        <img id="profileImage" src="https://via.placeholder.com/120" alt="Profile Photo" class="profile-photo">
                        <label for="photoInput" class="change-photo-btn">
                            <span>📷</span>
                            <span>Change Photo</span>
                        </label>
                        <input type="file" id="photoInput" accept="image/*" style="display: none;">
                    </div>
                </section>

                <!-- Personal Information Section -->
                <section class="form-section">
                    <h2 class="section-title">Personal Information</h2>
                    
                    <div class="form-group">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" id="fullName" class="form-input" placeholder="Enter your full name" value="John Anderson">
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" class="form-input" placeholder="Enter your email" value="john.anderson@homeplate.com">
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" id="phone" class="form-input" placeholder="Enter your phone number" value="+1 (555) 123-4567">
                    </div>

                    <div class="form-group">
                        <label for="dob" class="form-label">Date of Birth</label>
                        <input type="date" id="dob" class="form-input">
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" class="form-input form-textarea" placeholder="Enter your address">789 Main Street, San Francisco, California</textarea>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Information</button>
                    </div>
                </section>

                <!-- Vehicle Information Section -->
                <section class="form-section">
                    <div class="section-header">
                        <h2 class="section-title">Vehicle Information</h2>
                        <button type="button" class="add-vehicle-btn" onclick="showAddVehicleForm()">
                            <span>+</span> Add Vehicle
                        </button>
                    </div>
                    <?php
                          require_once '../../includes/Database.php'; // Adjusted path to include the correct directory
                          $db = new Database();
                    ?>
                    <div id="vehiclesList" class="vehicles-list">
                        <?php
                            $sql = "SELECT * FROM delivery_vehicles WHERE delivery_agent_id=?";
                            $result = $db->runQuery($sql, [$driverId]);
                            if($result["success"])  {
                                $data = $result["data"];
                                foreach($data as $vehicle) {
                                    echo "
                                <div class='vehicle-info' id='v{$vehicle['id']}'>
                                    <div class='vehicle-make'>{$vehicle['vehicle_make']}</div>
                                    <div class='vehicle-plate'>{$vehicle['license_plate']}</div>
                                    <div class='vehicle-plate'>{$vehicle['vehicle_type']}</div>
                                    <div class='vehicle-plate'>{$vehicle['insurance_number']}</div>
                                    <div class='vehicle-plate'>{$vehicle['insurance_expiry']}</div>
                                </div>
                                <div class='vehicle-actions'>
                                    <button type='button' class='vehicle-btn vehicle-edit-btn' onclick='editVehicle(${vehicle['id']})'>Edit</button>
                                    <button type='button' class='vehicle-btn vehicle-delete-btn' onclick='deleteVehicle(${vehicle['id']})'>Delete</button>
                                </div>";
                                }
                            }
                        ?>
                    <script>
                        function deleteVehicle(vehicleId) {
                            if (confirm("Are you sure you want to delete this vehicle?")) {
                                // Create a form to submit the deletion
                                const form = document.createElement('form');
                                form.method = 'POST';
                                form.action = '';

                                const vehicleIdInput = document.createElement('input');
                                vehicleIdInput.type = 'hidden';
                                vehicleIdInput.name = 'vehicleId';
                                vehicleIdInput.value = vehicleId;
                                form.appendChild(vehicleIdInput);

                                const deleteInput = document.createElement('input');
                                deleteInput.type = 'hidden';
                                deleteInput.name = 'delete_vehicle';
                                deleteInput.value = '1';
                                form.appendChild(deleteInput);

                                document.body.appendChild(form);
                                form.submit();
                            }
                        }
                        </script>

                    <!-- <div class="vehicle-info">
                <div class="vehicle-make">${vehicle.make}</div>
                <div class="vehicle-plate">${vehicle.plate}</div>
            </div>
            <div class="vehicle-actions">
                <button type="button" class="vehicle-btn vehicle-edit-btn" onclick="editVehicle(${index})">Edit</button>
                <button type="button" class="vehicle-btn vehicle-delete-btn" onclick="deleteVehicle(${index})">Delete</button>
            </div> -->
                    </div>
                    
                    <?php
                       
                        if($_SERVER["REQUEST_METHOD"] == "POST") {
                            if(isset($_POST['save_vehicle'])) {
                                $vehicle_type = $_POST['vehicle_type'];
                                $vehicle_make = $_POST['vehicle_make'];
                                $license_plate = $_POST['license_plate'];
                                $insurance_number = $_POST['insurance_number'];
                                $expiry_date = $_POST['expiry_date'];
    
                                $sql = "INSERT INTO delivery_vehicles (delivery_agent_id, vehicle_type, vehicle_make, license_plate, insurance_number, insurance_expiry) 
                                        VALUES ('$driverId','$vehicle_type', '$vehicle_make', '$license_plate', '$insurance_number', '$expiry_date')";
                              
                                $db->runQuery($sql, []);
    
    
                                echo "<div class='alert alert-success'>Vehicle added successfully: 
                                      Type: $vehicle_type, Make: $vehicle_make, Plate: $license_plate, 
                                      Insurance: $insurance_number, Expiry: $expiry_date</div>";
                            }
                            if(isset($_POST['update_vehicle'])) {
                                $vehicle_type = $_POST['vehicle_type'];
                                $vehicle_make = $_POST['vehicle_make'];
                                $license_plate = $_POST['license_plate'];
                                $insurance_number = $_POST['insurance_number'];
                                $expiry_date = $_POST['expiry_date'];
                                $vehicleId = $_POST['vehicleId'];
    // After updating the vehicle, redirect to the same page
    $sql = "UPDATE delivery_vehicles 
                                        SET vehicle_type='$vehicle_type', vehicle_make='$vehicle_make', 
                                            license_plate='$license_plate', insurance_number='$insurance_number', 
                                            insurance_expiry='$expiry_date' 
                                        WHERE delivery_agent_id='$driverId' AND id='$vehicleId'";
                              
                              $db->runQuery($sql, []);
                              
                              
                              echo "<div class='alert alert-success'>Vehicle updated successfully: 
                              Type: $vehicle_type, Make: $vehicle_make, Plate: $license_plate, 
                              Insurance: $insurance_number, Expiry: $expiry_date</div>";
                              header("Location: edit-profile.php");
                              exit();
                            }
                            
                            if(isset($_POST['delete_vehicle'])) {
                                $vehicleId = $_POST['vehicleId'];
                                
                                $sql = "DELETE FROM delivery_vehicles 
                                        WHERE delivery_agent_id='$driverId' AND id='$vehicleId'";
                              
                              print_r($db->runQuery($sql, []));
                              
                              
                              echo "<div class='alert alert-success'>Vehicle deleted successfully.</div>";
                              header("Location: edit-profile.php");
                              exit();
                            }
                        }
                    ?>

                    <!-- Add Vehicle Form (Hidden by default) -->
                    <div id="addVehicleForm" class="add-vehicle-form" style="display: none;">
                        <h3 class="form-subtitle">Add New Vehicle</h3>
                        
                        <form action="" method="post">
                        <div class="form-group">
                            <label for="newVehicleType" class="form-label">Vehicle Type</label>
                            <select id="newVehicleType" class="form-input" name="vehicle_type">
                                <option value="">Select vehicle type</option>
                                <option value="car">Car</option>
                                <option value="motorcycle">Motorcycle</option>
                                <option value="bicycle">Bicycle</option>
                                <option value="scooter">Scooter</option>
                            </select>
                        </div>
                        <input type="hidden" name="vehicleId" value="">
                        <div class="form-group">
                            <label for="newVehicleMake" class="form-label">Vehicle Make</label>
                            <input type="text" id="newVehicleMake" class="form-input" name="vehicle_make" placeholder="e.g., 2020 Honda Civic">
                        </div>

                        <div class="form-group">
                            <label for="newLicensePlate" class="form-label">License Plate</label>
                            <input type="text" id="newLicensePlate" class="form-input" name="license_plate" placeholder="e.g., ABC-1234">
                        </div>

                        <div class="form-group">
                            <label for="newInsuranceNumber" class="form-label">Insurance Number</label>
                            <input type="text" id="newInsuranceNumber" class="form-input" name="insurance_number" placeholder="Enter insurance number">
                        </div>
                        
                        <div class="form-group">
                            <label for="newInsuranceExpiry" class="form-label">Insurance Expiry Date</label>
                            <input type="date" id="newInsuranceExpiry" name="expiry_date" class="form-input">
                        </div>

                        <div class="form-actions">
                            <button type="reset" class="btn btn-secondary" onclick="cancelAddVehicle()">Cancel</button>
                            <input type="submit" class="btn btn-primary" name="save_vehicle" value="Save vehicle"/>
                        </div>
                    </form>
                    </div>
                </section>

                <!-- Emergency Contact Section -->
                <section class="form-section">
                    <h2 class="section-title">Emergency Contact</h2>
                    
                    <div class="form-group">
                        <label for="contactName" class="form-label">Contact Name</label>
                        <input type="text" id="contactName" class="form-input" placeholder="Enter contact name">
                    </div>

                    <div class="form-group">
                        <label for="contactPhone" class="form-label">Contact Phone</label>
                        <input type="tel" id="contactPhone" class="form-input" placeholder="Enter contact phone number">
                    </div>

                    <div class="form-group">
                        <label for="relationship" class="form-label">Relationship</label>
                        <input type="text" id="relationship" class="form-input" placeholder="e.g., Mother, Brother, Friend">
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </section>
        </main>

        <!-- Footer Navigation
        <footer class="footer-nav">
            <a href="#" class="nav-item">
                <span class="nav-icon">📊</span>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">📦</span>
                <span class="nav-label">Orders</span>
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">💳</span>
                <span class="nav-label">Earnings</span>
            </a>
            <a href="#" class="nav-item active">
                <span class="nav-icon">👤</span>
                <span class="nav-label">Profile</span>
            </a>
        </footer>
    </div>

    <script src="edit-profile.js"></script> -->
</body>
</html>
<script>
    // Handle photo upload preview
document.getElementById("photoInput").addEventListener("change", (e) => {
  const file = e.target.files[0]
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => {
      document.getElementById("profileImage").src = e.target.result
    }
    reader.readAsDataURL(file)
  }
})

// Handle form submission
// document.getElementById("editProfileForm").addEventListener("submit", (e) => {
//   e.preventDefault()
//   alert("Profile updated successfully!")
//   // Redirect back to profile page
// })

// const vehicles = [
//   { type: "car", make: "2020 Honda Civic", plate: "ABC-1234", insurance: "INS-123456", expiry: "2025-12-31" },
// ]

function showAddVehicleForm() {
  document.getElementById("addVehicleForm").style.display = "block"
  document.querySelector(".add-vehicle-btn").style.display = "none"
  const submitButton = document.querySelector("#addVehicleForm .form-actions .btn-primary")
  submitButton.name = "save_vehicle"
    submitButton.value = "Save Vehicle"
}

function cancelAddVehicle() {
  document.getElementById("addVehicleForm").style.display = "none"
  document.querySelector(".add-vehicle-btn").style.display = "inline-flex"
  clearVehicleForm()
}

function clearVehicleForm() {
  document.getElementById("newVehicleType").value = ""
  document.getElementById("newVehicleMake").value = ""
  document.getElementById("newLicensePlate").value = ""
  document.getElementById("newInsuranceNumber").value = ""
  document.getElementById("newInsuranceExpiry").value = ""
}

function saveNewVehicle() {
  const type = document.getElementById("newVehicleType").value
  const make = document.getElementById("newVehicleMake").value
  const plate = document.getElementById("newLicensePlate").value
  const insurance = document.getElementById("newInsuranceNumber").value
  const expiry = document.getElementById("newInsuranceExpiry").value

  if (!type || !make || !plate || !insurance || !expiry) {
    alert("Please fill in all vehicle information")
    return
  }

    // POST to server endpoint
    fetch('save_vehicle.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            vehicle_type: type,
            vehicle_make: make,
            vehicle_model: '',
            license_plate: plate,
            insurance_number: insurance,
            insurance_expiry: expiry
        })
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Vehicle added');
                // add to local list for immediate UI update
                vehicles.push({ type, make, plate, insurance, expiry })
                renderVehicles()
                cancelAddVehicle()
            } else {
                alert('Error: ' + (data.message || 'Unable to add vehicle'))
            }
        })
        .catch(err => {
            console.error(err)
            alert('Network error')
        })
}

function editVehicle(index) {
  const vehicleElem = document.getElementById("v" + index).children
  const vehicle = {
    type: vehicleElem[2].innerText,
    make: vehicleElem[0].innerText,
    plate: vehicleElem[1].innerText,
    insurance: vehicleElem[3].innerText,
    expiry: vehicleElem[4].innerText,
  }
  document.querySelector("#addVehicleForm form input[name='vehicleId']").value = index
  document.getElementById("newVehicleType").value = vehicle.type
  document.getElementById("newVehicleMake").value = vehicle.make
  document.getElementById("newLicensePlate").value = vehicle.plate
  document.getElementById("newInsuranceNumber").value = vehicle.insurance
  document.getElementById("newInsuranceExpiry").value = vehicle.expiry
  showAddVehicleForm()
  const submitButton = document.querySelector("#addVehicleForm .form-actions .btn-primary")
  submitButton.name = "update_vehicle"
    submitButton.value = "Update Vehicle"
}




// function renderVehicles() {
//   const vehiclesList = document.getElementById("vehiclesList")
//   vehiclesList.innerHTML = ""

//   vehicles.forEach((vehicle, index) => {
//     const vehicleItem = document.createElement("div")
//     vehicleItem.className = "vehicle-item"
//     vehicleItem.innerHTML = `
//             <div class="vehicle-info">
//                 <div class="vehicle-make">${vehicle.make}</div>
//                 <div class="vehicle-plate">${vehicle.plate}</div>
//             </div>
//             <div class="vehicle-actions">
//                 <button type="button" class="vehicle-btn vehicle-edit-btn" onclick="editVehicle(${index})">Edit</button>
//                 <button type="button" class="vehicle-btn vehicle-delete-btn" onclick="deleteVehicle(${index})">Delete</button>
//             </div>
//         `
//     vehiclesList.appendChild(vehicleItem)
//   })
// }

// Initial render of vehicles
// renderVehicles()
</script>

<?php ob_end_flush(); ?>