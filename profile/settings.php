<?php
    require_once "../includes/Auth.php";
    $auth = new Auth();
    if(!$auth->isLoggedIn("customer")) {
        header('../login');
        exit;
    }
    require_once '../includes/User.php';
    $user = new User();
    $userInfo = $user->getCurrentUserInfo();
    print_r($userInfo);
    
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $fname = $_POST["fname"];
        $lname = $_POST["lname"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        if(isset($email)) {
            $data = ["email" => $email, "fname" => $fname, "lname" => $lname, "phone" => $phone];
            $user->editUser($_SESSION["user_id"], $data);
        }
        $userInfo = $user->getCurrentUserInfo();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile & Settings - HomeMade Delivery</title>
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
</head>
<body>
    <?php
        include '../includes/components/searchnav.php';
        ?>
        <link rel="stylesheet" href="../assets/css/customer/profile.css"/>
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
                <h1><?php echo "$userInfo[firstName] $userInfo[lastName]"; ?></h1>
                <p><?php echo $_SESSION["username"]; ?></p>
                <!-- <button class="btn" onclick="editProfile()">Edit Profile</button> -->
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
                        <form method="post">
                            <?php echo '
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="fname" class="form-input" value='.$userInfo["firstName"].'>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="lname"  class="form-input" value='.$userInfo["lastName"].'>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email"  class="form-input" value='.$userInfo["email"].'>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone"  class="form-input" value='.$userInfo["phone"].'>
                            </div>';
                                ?>
                            <input type="submit" class="btn" value="Save Changes"/>
                        </form>
                    </div>
                </div>

                <!-- Saved Addresses -->
                <div class="content-section" id="addresses">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Saved Addresses</h2>
                        </div>
                        <div class="address-list">
                    
                        <?php 
                            $db = new Database();
                            $addrs = $db->runQuery("SELECT address_line1, address_line2, city, state, postal_code, country, is_default FROM customer_addresses WHERE customer_id=:id", ["id"=>$userInfo["id"]]);
                            if($addrs["success"] && $addrs["rowCount"]) {
                                $addrs = $addrs["data"];
                                foreach($addrs as $row) {
                                        echo '
                                        <div class="address-card">
                                            <div class="address-info">
                                                <span class="address-label">Work</span>
                                                <h4>'.$row["address_line1"].'</h4>
                                                <p>'.$row["address_line2"].'<br>'.$row["state"].' '.$row["postal_code"].'<br>'.$row["country"].'</p>
                                            </div>
                                            <div class="address-actions">
                                                <button class="btn btn-secondary btn-small">Edit</button>
                                                <button class="btn btn-danger btn-small" onclick="confirmDelete("address")">Delete</button>
                                            </div>
                                        </div>';
                                }
                            }
                            ?>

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

                        <?php 
                            $payMethods = $db->runQuery("SELECT payment_type, card_last_four, card_brand, cardholder_name, expiry_month, expiry_year, billing_address, is_default FROM customer_payment_methods WHERE customer_id=:id", ["id"=>$userInfo["id"]]);
                            if($payMethods["success"] && $payMethods["rowCount"]) {
                                $payMethods = $payMethods["data"];
                                foreach($payMethods as $row) {
                                        echo '
                            <div class="payment-card">
                                <div class="payment-info">
                                    <div class="card-icon visa">'.$row["card_brand"].'</div>
                                    <div class="payment-details">
                                        <h4>•••• •••• •••• '.$row['card_last_four'].'</h4>
                                        <p>Expires '.$row["expiry_month"].'/'.$row["expiry_year"].'</p>
                                    </div>
                                </div>
                                <div class="address-actions">
                                    <button class="btn btn-secondary btn-small">Edit</button>
                                    <button class="btn btn-danger btn-small" onclick="confirmDelete("payment")">Delete</button>
                                </div>    
                            </div>';
                                }
                            }
                            ?>

                         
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


</body>
</html>
