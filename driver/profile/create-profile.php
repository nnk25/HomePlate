<!DOCTYPE html>
<?php require_once '../../includes/Auth.php'; ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Profile - HomeMade Delivery</title>
    <link rel="stylesheet" href="../../assets/css/driver/create-profile.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
     Header 
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">Create Driver Profile</h1>
                <div class="progress-indicator">
                    <span class="progress-text">Step 1 of 3</span>
                </div>
            </div>
        </div>
    </header>

     Main Content 
    <main class="main-content">
        <div class="container">
            <form class="profile-form" id="createProfileForm">
                
                 Step 1: Basic Information 
                <div class="form-step active" data-step="1">
                    <div class="card">
                        <h2 class="section-title">Basic Information</h2>
                        
                         Profile Photo Upload 
                        <div class="photo-upload-section">
                            <div class="photo-preview">
                                <img src="/assets/img/icons/user.png" alt="Profile" id="photoPreview">
                            </div>
                            <div class="upload-controls">
                                <label for="profilePhoto" class="upload-btn">
                                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/>
                                    </svg>
                                    Upload Photo
                                </label>
                                <input type="file" id="profilePhoto" accept="image/*" hidden>
                                <p class="upload-hint">JPG, PNG or GIF (Max 5MB)</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="fullName">Full Name *</label>
                            <input type="text" id="fullName" placeholder="Enter your full name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" placeholder="Enter your email address" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" placeholder="Enter your phone number" required>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of Birth *</label>
                            <input type="date" id="dob" required>
                        </div>

                        <div class="form-group">
                            <label for="address">Address *</label>
                            <input type="text" id="address" placeholder="Enter your full address" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" placeholder="Enter city" required>
                            </div>
                            <div class="form-group">
                                <label for="postalCode">Postal Code *</label>
                                <input type="text" id="postalCode" placeholder="Enter postal code" required>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn-next" onclick="nextStep(2)">Continue</button>
                </div>

                 Step 2: Vehicle & Documents 
                <div class="form-step" data-step="2">
                    <div class="card">
                        <h2 class="section-title">Vehicle Information</h2>
                        
                        <div class="form-group">
                            <label for="vehicleType">Vehicle Type *</label>
                            <select id="vehicleType" required>
                                <option value="">Select vehicle type</option>
                                <option value="car">Car</option>
                                <option value="motorcycle">Motorcycle</option>
                                <option value="bicycle">Bicycle</option>
                                <option value="scooter">Scooter</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="vehicleMake">Vehicle Make & Model *</label>
                            <input type="text" id="vehicleMake" placeholder="e.g., Honda Civic 2020" required>
                        </div>

                        <div class="form-group">
                            <label for="vehicleColor">Vehicle Color *</label>
                            <input type="text" id="vehicleColor" placeholder="Enter vehicle color" required>
                        </div>

                        <div class="form-group">
                            <label for="licensePlate">License Plate Number *</label>
                            <input type="text" id="licensePlate" placeholder="Enter license plate number" required>
                        </div>
                    </div>

                    <div class="card">
                        <h2 class="section-title">Driver's License</h2>
                        
                        <div class="form-group">
                            <label for="licenseNumber">License Number *</label>
                            <input type="text" id="licenseNumber" placeholder="Enter driver's license number" required>
                        </div>

                        <div class="form-group">
                            <label for="licenseExpiry">License Expiry Date *</label>
                            <input type="date" id="licenseExpiry" required>
                        </div>

                        <div class="upload-section">
                            <div class="upload-box">
                                <svg width="48" height="48" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                                </svg>
                                <p>Upload Driver's License</p>
                                <label for="licenseUpload" class="upload-btn-small">Choose File</label>
                                <input type="file" id="licenseUpload" accept="image/*,.pdf" hidden>
                                <span class="file-name" id="licenseFileName"></span>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <h2 class="section-title">Insurance Information</h2>
                        
                        <div class="form-group">
                            <label for="insuranceProvider">Insurance Provider *</label>
                            <input type="text" id="insuranceProvider" placeholder="Enter insurance company name" required>
                        </div>

                        <div class="form-group">
                            <label for="policyNumber">Policy Number *</label>
                            <input type="text" id="policyNumber" placeholder="Enter policy number" required>
                        </div>

                        <div class="form-group">
                            <label for="insuranceExpiry">Insurance Expiry Date *</label>
                            <input type="date" id="insuranceExpiry" required>
                        </div>

                        <div class="upload-section">
                            <div class="upload-box">
                                <svg width="48" height="48" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                                </svg>
                                <p>Upload Insurance Certificate</p>
                                <label for="insuranceUpload" class="upload-btn-small">Choose File</label>
                                <input type="file" id="insuranceUpload" accept="image/*,.pdf" hidden>
                                <span class="file-name" id="insuranceFileName"></span>
                            </div>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="button" class="btn-back" onclick="prevStep(1)">Back</button>
                        <button type="button" class="btn-next" onclick="nextStep(3)">Continue</button>
                    </div>
                </div>

                 Step 3: Emergency Contact & Availability 
                <div class="form-step" data-step="3">
                    <div class="card">
                        <h2 class="section-title">Emergency Contact</h2>
                        
                        <div class="form-group">
                            <label for="emergencyName">Contact Name *</label>
                            <input type="text" id="emergencyName" placeholder="Enter emergency contact name" required>
                        </div>

                        <div class="form-group">
                            <label for="emergencyPhone">Contact Phone *</label>
                            <input type="tel" id="emergencyPhone" placeholder="Enter emergency contact phone" required>
                        </div>

                        <div class="form-group">
                            <label for="relationship">Relationship *</label>
                            <input type="text" id="relationship" placeholder="e.g., Spouse, Parent, Friend" required>
                        </div>
                    </div>

                    <div class="card">
                        <h2 class="section-title">Availability</h2>
                        
                        <div class="availability-section">
                            <label class="checkbox-label">
                                <input type="checkbox" name="days" value="monday">
                                <span>Monday</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="days" value="tuesday">
                                <span>Tuesday</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="days" value="wednesday">
                                <span>Wednesday</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="days" value="thursday">
                                <span>Thursday</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="days" value="friday">
                                <span>Friday</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="days" value="saturday">
                                <span>Saturday</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="days" value="sunday">
                                <span>Sunday</span>
                            </label>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="startTime">Preferred Start Time</label>
                                <input type="time" id="startTime">
                            </div>
                            <div class="form-group">
                                <label for="endTime">Preferred End Time</label>
                                <input type="time" id="endTime">
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <h2 class="section-title">Terms & Conditions</h2>
                        
                        <div class="terms-section">
                            <label class="checkbox-label">
                                <input type="checkbox" id="termsAccept" required>
                                <span>I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a></span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="backgroundCheck" required>
                                <span>I consent to a background check</span>
                            </label>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="button" class="btn-back" onclick="prevStep(2)">Back</button>
                        <button type="submit" class="btn-submit">Create Profile</button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script src="create-profile.js"></script>
</body>
</html>
