<?php
session_start();
require_once __DIR__ . '/../includes/Auth.php';

if (!Auth::isLoggedIn('driver')) {
    header('Location: ../login/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Profile Setup - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/driver/setup.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/components/navbar.php'; ?>
    <div class="container">
        <div class="header">
            <h1>Complete your delivery profile</h1>
            <p>Add your details and one vehicle to start accepting orders.</p>
        </div>

        <form id="driverSetupForm" class="form-section">
            <h2 class="section-title" id="stepTitle">Step 1 of 2: Basic information</h2>

            <div id="step1Fields">
                <div class="form-group">
                    <label for="first_name">First name</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last name</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
            </div>

            <div id="step2Fields" style="display:none;">
                <div class="form-group">
                    <label for="vehicle_type">Vehicle type</label>
                    <select id="vehicle_type" name="vehicle_type" required>
                        <option value="">Select</option>
                        <option value="car">Car</option>
                        <option value="motorcycle">Motorcycle</option>
                        <option value="bicycle">Bicycle</option>
                        <option value="scooter">Scooter</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="license_plate">Vehicle plate number</label>
                    <input type="text" id="license_plate" name="license_plate" required>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-top: 16px;">
                <button type="button" id="backBtn" class="save-button" style="display:none;">Back</button>
                <button type="button" id="nextBtn" class="save-button">Next</button>
                <button type="submit" id="saveBtn" class="save-button" style="display:none;">Save and continue</button>
            </div>
        </form>
    </div>

    <script>
        const API = '../api/driver';
        const stepTitle = document.getElementById('stepTitle');
        const step1Fields = document.getElementById('step1Fields');
        const step2Fields = document.getElementById('step2Fields');
        const nextBtn = document.getElementById('nextBtn');
        const backBtn = document.getElementById('backBtn');
        const saveBtn = document.getElementById('saveBtn');
        let currentStep = 1;

        function showStep(step) {
            currentStep = step;
            const inStep1 = step === 1;
            stepTitle.textContent = inStep1 ? 'Step 1 of 2: Basic information' : 'Step 2 of 2: Vehicle information';
            step1Fields.style.display = inStep1 ? 'block' : 'none';
            step2Fields.style.display = inStep1 ? 'none' : 'block';
            nextBtn.style.display = inStep1 ? 'inline-block' : 'none';
            backBtn.style.display = inStep1 ? 'none' : 'inline-block';
            saveBtn.style.display = inStep1 ? 'none' : 'inline-block';
        }

        function validateStep1() {
            const firstName = document.getElementById('first_name').value.trim();
            const lastName = document.getElementById('last_name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            if (!firstName || !lastName || !phone) {
                alert('Please complete first name, last name and phone before continuing.');
                return false;
            }
            // simple phone validation: digits, spaces, +, -, min 7 chars
            const phoneRe = /^[0-9+\-\s()]{7,20}$/;
            if (!phoneRe.test(phone)) {
                alert('Please enter a valid phone number (digits, spaces, +, - allowed).');
                return false;
            }
            return true;
        }

        nextBtn.addEventListener('click', function () {
            if (!validateStep1()) return;
            showStep(2);
        });

        backBtn.addEventListener('click', function () {
            showStep(1);
        });

        showStep(1);

        document.getElementById('driverSetupForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            if (currentStep !== 2) return;

            const vehicleType = document.getElementById('vehicle_type').value.trim();
            const vehiclePlate = document.getElementById('license_plate').value.trim();
            // validate vehicle type against allowed set
            const allowed = ['car','motorcycle','bicycle','scooter'];
            if (!vehicleType || allowed.indexOf(vehicleType) === -1) {
                alert('Please select a valid vehicle type.');
                return;
            }
            // license plate: allow alnum, spaces, hyphens, 2-12 chars
            const plateRe = /^[A-Za-z0-9\-\s]{2,12}$/;
            if (!vehiclePlate || !plateRe.test(vehiclePlate)) {
                alert('Please enter a valid vehicle plate (2-12 alphanumeric characters).');
                return;
            }

            const profileBody = {
                first_name: document.getElementById('first_name').value.trim(),
                last_name: document.getElementById('last_name').value.trim(),
                phone: document.getElementById('phone').value.trim(),
            };
            try {
                const pr = await fetch(API + '/profile.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(profileBody),
                });
                const pj = await pr.json();
                if (!pj.success) {
                    alert(pj.message || 'Could not save profile');
                    return;
                }
                const fd = new FormData();
                fd.append('vehicle_type', document.getElementById('vehicle_type').value);
                fd.append('license_plate', document.getElementById('license_plate').value.trim());
                const vr = await fetch(API + '/vehicle.php', { method: 'POST', body: fd });
                const vj = await vr.json();
                if (!vj.success) {
                    alert(vj.message || 'Could not save vehicle');
                    return;
                }
                window.location.href = 'orders/driver-orders.php';
            } catch (err) {
                alert('Network error. Please try again.');
            }
        });
    </script>
</body>
</html>
