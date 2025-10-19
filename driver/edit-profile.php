<?php
    setcookie("userid", "1", time()+3600, "/");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - HomeMade Delivery</title>
    <link rel="stylesheet" href="../assets/css/driver/edit-profile.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
     
    <header class="header">
        <div class="container">
            <div class="header-content">
                <button class="back-btn" onclick="history.back()">
                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
                    </svg>
                </button>
                <h1 class="page-title">Edit Profile</h1>
                <div class="header-spacer"></div>
            </div>
        </div>
    </header>

 
    <main class="main-content">
        <div class="container">
            <form class="edit-form" id="editProfileForm" method="post" action="/HomePlate/driver/addpersonal-info-function.php" enctype="multipart/form-data">
                 
                <div class="card photo-section">
                    <div class="photo-container">
                        <img src="/assets/img/icons/user.png" alt="Profile" class="profile-avatar" id="profileImage">
                        <button type="button" class="change-photo-btn" onclick="document.getElementById('photoInput').click()">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                            </svg>
                            Change Photo
                        </button>
                        <input type="file" id="photoInput" accept="image/*" style="display: none;">
                    </div>
                </div>

               
                <div class="card">
                    <h3 class="section-title">Personal Information</h3>
                    
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Radeesh Migara" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="kasunnuwantha423@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" name="phone" id="phone" placeholder="+94 77 123 4567" required>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob" name="dob" placeholder="2025-03-15" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="3" required>789 Main Street, Kaluthara</textarea>
                    </div>

                    <div class="form-actions">
                            <button type="button" class="btn-secondary" onclick="cancelAddVehicle()">Cancel</button>
                            <button type="submit" class="btn-primary" >Save  Information</button>
                        </div>
                </div>

                 
                <div class="card">
                    <div class="section-header">
                        <h3 class="section-title">Vehicle Information</h3>
                        <button type="button" class="add-vehicle-btn" onclick="showAddVehicleForm()">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                            </svg>
                            Add Vehicle
                        </button>
                    </div>

                    <div class="vehicles-list" id="vehiclesList">
                        <div class="vehicle-item">
                            <div class="vehicle-info">
                                <div class="vehicle-name">2020 Honda Civic</div>
                                <div class="vehicle-plate">ABC-1234</div>
                            </div>
                            <div class="vehicle-actions">
                                <button type="button" class="edit-vehicle-btn" onclick="editVehicle(0)">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                    </svg>
                                </button>
                                <button type="button" class="delete-vehicle-btn" onclick="deleteVehicle(0)">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
</form>

                    <form class="add-vehicle-form" action="addnew-vehicle-function.php" method="post" id="addVehicleForm" style="display: none;">
                        <h4 class="form-subtitle">Add New Vehicle</h4>
                    
                        <div class="form-group">
                            <label for="newVehicleType">Vehicle Type</label>
                            <select name="newVehicleType" id="newVehicleType">
                                <option value="">Select vehicle type</option>
                                <option value="car">Car</option>
                                <option value="motorcycle">Motorcycle</option>
                                <option value="bicycle">Bicycle</option>
                                <option value="scooter">Scooter</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="newVehicleMake">Vehicle Make</label>
                            <input type="text" id="newVehicleMake" name="newVehicleMake" placeholder="e.g., Honda">
                        </div>

                        <div class="form-group">
                            <label for="newVehicleModel">Vehicle Model</label>
                            <input type="text" id="newVehicleModel" name="newVehicleModel" placeholder="e.g., Civic">
                        </div>        

                        <div class="form-group">
                            <label for="newLicensePlate">License Plate</label>
                            <input type="text" id="newLicensePlate" name="newLicensePlate" placeholder="e.g., ABC-1234">
                        </div>

                        <div class="form-group">
                            <label for="insuranceNumber">Insurance Number</label>
                            <input type="text" id="insuranceNumber" name="insuranceNumber" placeholder="e.g., INS-123456">
                        </div>

                        <div class="form-group">
                            <label for="insuranceExpiry">Insurance Expiry Date</label>
                            <input type="date" id="insuranceExpiry" name="insuranceExpiry">
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-secondary" onclick="cancelAddVehicle()">Cancel</button>
                            <button type="submit" class="btn-primary" >Save Vehicle</button>
                        </div>
</form>>
                </div>
    <form action="">

       
        <div class="card">
            <h3 class="section-title">Emergency Contact</h3>
            
            <div class="form-group">
                <label for="emergencyName">Contact Name</label>
                <input type="text" id="emergencyName" placeholder="Enter emergency contact name">
            </div>
            
            <div class="form-group">
                <label for="emergencyPhone">Contact Phone</label>
                <input type="tel" id="emergencyPhone" placeholder="Enter emergency contact phone">
            </div>
            
            <div class="form-group">
                <label for="relationship">Relationship</label>
                <input type="text" id="relationship" placeholder="e.g., Spouse, Parent, Friend">
            </div>
        </div>
        
        
        <div class="action-buttons">
            <button type="button" class="btn btn-cancel" onclick="history.back()">Cancel</button>
            <button type="submit" class="btn btn-save">Save Changes</button>
        </div>
    </form>
        </div>
    </main>

     
    <nav class="footer-nav">
        <div class="nav-items">
            <a href="dashboard.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="orders.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 15a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v12z"/>
                </svg>
                <span class="nav-text">Orders</span>
            </a>
            <a href="earnings.php" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                </svg>
                <span class="nav-text">Earnings</span>
            </a>
            <a href="profile.php" class="nav-item active">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <span class="nav-text">Profile</span>
            </a>
        </div>
    </nav>

    <script>
        // Handle photo upload preview
        document.getElementById('photoInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Handle form submission
        document.getElementById('editProfileForm').addEventListener('submit', function(e) {
            // e.preventDefault();
            
            // Show success message
            // alert('Profile updated successfully!');
            
            // Redirect back to profile page
            window.location.href = 'profile.php';
        });

        let vehicles = [
            { type: 'car', make: '2020 Honda Civic', plate: 'ABC-1234', color: 'Blue' }
        ];

        function showAddVehicleForm() {
            document.getElementById('addVehicleForm').style.display = 'block';
            document.querySelector('.add-vehicle-btn').style.display = 'none';
        }

        function cancelAddVehicle() {
            document.getElementById('addVehicleForm').style.display = 'none';
            document.querySelector('.add-vehicle-btn').style.display = 'flex';
            clearVehicleForm();
        }

        function clearVehicleForm() {
            document.getElementById('newVehicleType').value = '';
            document.getElementById('newVehicleMake').value = '';
            document.getElementById('newLicensePlate').value = '';
            document.getElementById('newVehicleColor').value = '';
        }

        function saveNewVehicle() {
            const type = document.getElementById('newVehicleType').value;
            const make = document.getElementById('newVehicleMake').value;
            const plate = document.getElementById('newLicensePlate').value;
            const color = document.getElementById('newVehicleColor').value;

            if (!type || !make || !plate || !color) {
                alert('Please fill in all vehicle information');
                return;
            }

            vehicles.push({ type, make, plate, color });
            renderVehicles();
            cancelAddVehicle();
        }

        function editVehicle(index) {
            const vehicle = vehicles[index];
            document.getElementById('newVehicleType').value = vehicle.type;
            document.getElementById('newVehicleMake').value = vehicle.make;
            document.getElementById('newLicensePlate').value = vehicle.plate;
            document.getElementById('newVehicleColor').value = vehicle.color;
            
            showAddVehicleForm();
            vehicles.splice(index, 1);
            renderVehicles();
        }

        function deleteVehicle(index) {
            if (confirm('Are you sure you want to delete this vehicle?')) {
                vehicles.splice(index, 1);
                renderVehicles();
            }
        }

        function renderVehicles() {
            const vehiclesList = document.getElementById('vehiclesList');
            vehiclesList.innerHTML = '';

            vehicles.forEach((vehicle, index) => {
                const vehicleItem = document.createElement('div');
                vehicleItem.className = 'vehicle-item';
                vehicleItem.innerHTML = `
                    <div class="vehicle-info">
                        <div class="vehicle-name">${vehicle.make}</div>
                        <div class="vehicle-plate">${vehicle.plate}</div>
                    </div>
                    <div class="vehicle-actions">
                        <button type="button" class="edit-vehicle-btn" onclick="editVehicle(${index})">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                            </svg>
                        </button>
                        <button type="button" class="delete-vehicle-btn" onclick="deleteVehicle(${index})">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                            </svg>
                        </button>
                    </div>
                `;
                vehiclesList.appendChild(vehicleItem);
            });
        }

        // Initial render of vehicles
        renderVehicles();
    </script>
</body>
</html>
