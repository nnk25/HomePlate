<?php include '../../includes/Users/vehicle.php'; ?>
<?php include '../../includes/Database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/driver/profile/edit-profile.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                <button class="back-btn" onclick="window.location.href='driver-profile.php'">
                    <span>←</span>
                </button>
                <h1 class="header-title">Edit Profile</h1>
                <div class="header-spacer"></div>
            </div>
        </header>

        <!-- Main Content -->
        
        <main class="main-content">
            <form id="editProfileForm" action="driver-profile.php" method="POST">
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

                    <div id="vehiclesList" class="vehicles-list"></div>

                    <!-- Add Vehicle Form (Hidden by default) -->
                    <div id="addVehicleForm" class="add-vehicle-form" style="display: none;">
                        <h3 class="form-subtitle">Add New Vehicle</h3>

                        <div class="form-group">
                            <label for="newVehicleType" class="form-label">Vehicle Type</label>
                            <select id="newVehicleType" class="form-input">
                                <option value="">Select vehicle type</option>
                                <option value="car">Car</option>
                                <option value="motorcycle">Motorcycle</option>
                                <option value="bicycle">Bicycle</option>
                                <option value="scooter">Scooter</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="newVehicleMake" class="form-label">Vehicle Make</label>
                            <input type="text" id="newVehicleMake" class="form-input" placeholder="e.g., 2020 Honda Civic">
                        </div>

                        <div class="form-group">
                            <label for="newLicensePlate" class="form-label">License Plate</label>
                            <input type="text" id="newLicensePlate" class="form-input" placeholder="e.g., ABC-1234">
                        </div>

                        <div class="form-group">
                            <label for="newInsuranceNumber" class="form-label">Insurance Number</label>
                            <input type="text" id="newInsuranceNumber" class="form-input" placeholder="Enter insurance number">
                        </div>

                        <div class="form-group">
                            <label for="newInsuranceExpiry" class="form-label">Insurance Expiry Date</label>
                            <input type="date" id="newInsuranceExpiry" class="form-input">
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" onclick="cancelAddVehicle()">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="saveNewVehicle()">Save Vehicle</button>
                        </div>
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
            </form>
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
document.getElementById("editProfileForm").addEventListener("submit", (e) => {
  e.preventDefault()
  alert("Profile updated successfully!")
  // Redirect back to profile page
  // window.location.href = 'profile.html';
})

const vehicles = [
  { type: "car", make: "2020 Honda Civic", plate: "ABC-1234", insurance: "INS-123456", expiry: "2025-12-31" },
]

function showAddVehicleForm() {
  document.getElementById("addVehicleForm").style.display = "block"
  document.querySelector(".add-vehicle-btn").style.display = "none"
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
  const vehicle = vehicles[index]
  document.getElementById("newVehicleType").value = vehicle.type
  document.getElementById("newVehicleMake").value = vehicle.make
  document.getElementById("newLicensePlate").value = vehicle.plate
  document.getElementById("newInsuranceNumber").value = vehicle.insurance
  document.getElementById("newInsuranceExpiry").value = vehicle.expiry

  showAddVehicleForm()
  vehicles.splice(index, 1)
  renderVehicles()
}

function deleteVehicle(index) {
  if (confirm("Are you sure you want to delete this vehicle?")) {
    vehicles.splice(index, 1)
    renderVehicles()
  }
}

function renderVehicles() {
  const vehiclesList = document.getElementById("vehiclesList")
  vehiclesList.innerHTML = ""

  vehicles.forEach((vehicle, index) => {
    const vehicleItem = document.createElement("div")
    vehicleItem.className = "vehicle-item"
    vehicleItem.innerHTML = `
            <div class="vehicle-info">
                <div class="vehicle-make">${vehicle.make}</div>
                <div class="vehicle-plate">${vehicle.plate}</div>
            </div>
            <div class="vehicle-actions">
                <button type="button" class="vehicle-btn vehicle-edit-btn" onclick="editVehicle(${index})">Edit</button>
                <button type="button" class="vehicle-btn vehicle-delete-btn" onclick="deleteVehicle(${index})">Delete</button>
            </div>
        `
    vehiclesList.appendChild(vehicleItem)
  })
}

// Initial render of vehicles
renderVehicles()
</script>