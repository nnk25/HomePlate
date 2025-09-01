<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile & Settings - HomeMade Delivery</title>
    <link rel="stylesheet" href="../assets/css/customer/profile.css"/>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <div class="profile-photo" onclick="changePhoto()">
                <img src="/placeholder.svg?height=100&width=100" alt="Profile Photo">
                <div class="photo-overlay">
                    Change Photo
                </div>
            </div>
            <div class="profile-info">
                <h1>Sarah Johnson</h1>
                <p>sarah.johnson@email.com</p>
                <button class="btn" onclick="editProfile()">Edit Profile</button>
            </div>
        </div>

        <!-- Added mobile sidebar toggle button -->
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰ Settings Menu</button>

        <!-- Added sidebar overlay for mobile -->
        <div class="sidebar-overlay" onclick="closeSidebar()"></div>

        <!-- New layout with sidebar and content area -->
        <div class="layout">
            <!-- Sidebar Navigation -->
            <div class="sidebar" id="sidebar">
                <ul class="sidebar-nav">
                    <li><a href="#" class="nav-link active" data-section="personal" onclick="showSection('personal', this)">
                        <span class="icon">👤</span>
                        Personal Information
                    </a></li>
                    <li><a href="#" class="nav-link" data-section="addresses" onclick="showSection('addresses', this)">
                        <span class="icon">📍</span>
                        Saved Addresses
                    </a></li>
                    <li><a href="#" class="nav-link" data-section="payments" onclick="showSection('payments', this)">
                        <span class="icon">💳</span>
                        Payment Methods
                    </a></li>
                    <li><a href="#" class="nav-link" data-section="preferences" onclick="showSection('preferences', this)">
                        <span class="icon">⚙️</span>
                        Order Preferences
                    </a></li>
                    <li><a href="#" class="nav-link" data-section="security" onclick="showSection('security', this)">
                        <span class="icon">🔒</span>
                        Security Settings
                    </a></li>
                </ul>
            </div>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Wrapped each section in content-section divs -->
                <!-- Personal Information -->
                <div class="content-section active" id="personal">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Personal Information</h2>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-input" value="Sarah" readonly>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-input" value="Johnson" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-input" value="sarah.johnson@email.com" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-input" value="+1 (555) 123-4567" readonly>
                        </div>
                        <button class="btn btn-secondary" onclick="enableEditing(this)">Edit Information</button>
                    </div>
                </div>

                <!-- Saved Addresses -->
                <div class="content-section" id="addresses">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Saved Addresses</h2>
                        </div>
                        <div class="address-list">
                            <div class="address-card">
                                <div class="address-info">
                                    <span class="address-label">Home</span>
                                    <h4>123 Main Street</h4>
                                    <p>Apartment 4B<br>New York, NY 10001<br>United States</p>
                                </div>
                                <div class="address-actions">
                                    <button class="btn btn-secondary btn-small">Edit</button>
                                    <button class="btn btn-danger btn-small" onclick="confirmDelete('address')">Delete</button>
                                </div>
                            </div>
                            <div class="address-card">
                                <div class="address-info">
                                    <span class="address-label">Work</span>
                                    <h4>456 Business Ave</h4>
                                    <p>Suite 200<br>New York, NY 10002<br>United States</p>
                                </div>
                                <div class="address-actions">
                                    <button class="btn btn-secondary btn-small">Edit</button>
                                    <button class="btn btn-danger btn-small" onclick="confirmDelete('address')">Delete</button>
                                </div>
                            </div>
                            <div class="add-new-btn" onclick="addNewAddress()">
                                + Add New Address
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="content-section" id="payments">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Payment Methods</h2>
                        </div>
                        <div class="payment-list">
                            <div class="payment-card">
                                <div class="payment-info">
                                    <div class="card-icon visa">VISA</div>
                                    <div class="payment-details">
                                        <h4>•••• •••• •••• 4242</h4>
                                        <p>Expires 12/26</p>
                                    </div>
                                </div>
                                <div class="address-actions">
                                    <button class="btn btn-secondary btn-small">Edit</button>
                                    <button class="btn btn-danger btn-small" onclick="confirmDelete('payment')">Delete</button>
                                </div>
                            </div>
                            <div class="payment-card">
                                <div class="payment-info">
                                    <div class="card-icon mastercard">MC</div>
                                    <div class="payment-details">
                                        <h4>•••• •••• •••• 8888</h4>
                                        <p>Expires 08/27</p>
                                    </div>
                                </div>
                                <div class="address-actions">
                                    <button class="btn btn-secondary btn-small">Edit</button>
                                    <button class="btn btn-danger btn-small" onclick="confirmDelete('payment')">Delete</button>
                                </div>
                            </div>
                            <div class="payment-card">
                                <div class="payment-info">
                                    <div class="card-icon paypal">PP</div>
                                    <div class="payment-details">
                                        <h4>PayPal Account</h4>
                                        <p>sarah.johnson@email.com</p>
                                    </div>
                                </div>
                                <div class="address-actions">
                                    <button class="btn btn-secondary btn-small">Edit</button>
                                    <button class="btn btn-danger btn-small" onclick="confirmDelete('payment')">Delete</button>
                                </div>
                            </div>
                            <div class="add-new-btn" onclick="addNewPayment()">
                                + Add New Payment Method
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Preferences -->
                <div class="content-section" id="preferences">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Order Preferences</h2>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h4>Contactless Delivery</h4>
                                <p>Leave orders at the door without contact</p>
                            </div>
                            <div class="toggle-switch active" onclick="toggleSwitch(this)">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h4>Save Receipts via Email</h4>
                                <p>Automatically email receipts after each order</p>
                            </div>
                            <div class="toggle-switch active" onclick="toggleSwitch(this)">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h4>Receive Promo Notifications</h4>
                                <p>Get notified about deals and special offers</p>
                            </div>
                            <div class="toggle-switch" onclick="toggleSwitch(this)">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h4>Order Updates via SMS</h4>
                                <p>Receive text messages about order status</p>
                            </div>
                            <div class="toggle-switch active" onclick="toggleSwitch(this)">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Settings -->
                <div class="content-section" id="security">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Security Settings</h2>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h4>Change Password</h4>
                                <p>Update your account password</p>
                            </div>
                            <button class="btn btn-secondary btn-small" onclick="changePassword()">Change</button>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h4>Two-Factor Authentication</h4>
                                <p>Add an extra layer of security to your account</p>
                            </div>
                            <div class="toggle-switch" onclick="toggleSwitch(this)">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="footer">
                    <button class="btn btn-danger" onclick="logout()">Log Out</button>
                    <a href="#" class="delete-account" onclick="confirmDelete('account')">Delete Account</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentAction = null;

        function showSection(sectionId, linkElement) {
            // Hide all sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => section.classList.remove('active'));
            
            // Show selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Update active nav link
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => link.classList.remove('active'));
            linkElement.classList.add('active');
            
            // Close sidebar on mobile after selection
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        }

        function changePhoto() {
            alert('Photo upload functionality would be implemented here');
        }

        function editProfile() {
            alert('Profile editing modal would open here');
        }

        function enableEditing(button) {
            const card = button.closest('.card');
            const inputs = card.querySelectorAll('.form-input');
            
            if (button.textContent === 'Edit Information') {
                inputs.forEach(input => input.removeAttribute('readonly'));
                button.textContent = 'Save Changes';
                button.className = 'btn';
            } else {
                inputs.forEach(input => input.setAttribute('readonly', true));
                button.textContent = 'Edit Information';
                button.className = 'btn btn-secondary';
                alert('Changes saved successfully!');
            }
        }

        function toggleSwitch(element) {
            element.classList.toggle('active');
        }

        function addNewAddress() {
            alert('Add new address form would open here');
        }

        function addNewPayment() {
            alert('Add new payment method form would open here');
        }

        function changePassword() {
            alert('Change password form would open here');
        }

        function confirmDelete(type) {
            const modal = document.getElementById('confirmModal');
            const title = document.getElementById('modalTitle');
            const message = document.getElementById('modalMessage');
            
            currentAction = type;
            
            switch(type) {
                case 'address':
                    title.textContent = 'Delete Address';
                    message.textContent = 'Are you sure you want to delete this address? This action cannot be undone.';
                    break;
                case 'payment':
                    title.textContent = 'Delete Payment Method';
                    message.textContent = 'Are you sure you want to delete this payment method? This action cannot be undone.';
                    break;
                case 'account':
                    title.textContent = 'Delete Account';
                    message.textContent = 'Are you sure you want to delete your account? This will permanently remove all your data and cannot be undone.';
                    break;
            }
            
            modal.classList.add('active');
        }

        function closeModal() {
            document.getElementById('confirmModal').classList.remove('active');
            currentAction = null;
        }

        function confirmAction() {
            if (currentAction) {
                alert(`${currentAction} deleted successfully!`);
                closeModal();
            }
        }

        function logout() {
            if (confirm('Are you sure you want to log out?')) {
                alert('Logging out...');
            }
        }

        // Close modal when clicking outside
        document.getElementById('confirmModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
