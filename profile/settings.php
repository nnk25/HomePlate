<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate - Settings</title>
    
    <link rel="stylesheet" href="../assets/css/customer/profile.css"/>
    <script src="../assets/js/customer-settings-page.js" defer></script>
    <script>
        let tab = window.location.hash.substring(1);
        window.addEventListener('DOMContentLoaded', (event) => {
            if(tab) {
                showSection(tab, document.querySelector(`a[href="#${tab}"]`));
            }
        });
    </script>
</head>
<body>
        <?php
            include '../includes/components/searchnav.php';
            require_once '../includes/Auth.php';
            $user = Auth::isLoggedIn("customer");
            if(!$user) {
                header("Location: ../login");
                exit;
            }
        ?>
    <div class="container">
        <div class="header">
            <div class="profile-photo" onclick="changePhoto()">
                <img src="/placeholder.svg?height=100&width=100" alt="Profile Photo">
                <div class="photo-overlay">Change Photo</div>
            </div>
            <div class="profile-info">
                <?php
                    require_once '../includes/Users/Customer.php';
                    $customer = new Customer();
                    $userData = $customer->getById($user["user_id"])["data"][0];
                ?>
                <h1><?php echo $userData["first_name"]." ".$userData["last_name"] ?></h1>
                <p>@<?php echo $user["email"]; ?></p>
            </div>
        </div>

        <button class="sidebar-toggle" onclick="toggleSidebar()">☰ Settings Menu</button>
        <div class="sidebar-overlay" onclick="closeSidebar()"></div>

        <div class="layout">
            <div class="sidebar" id="sidebar">
                <ul class="sidebar-nav">
                    <li><a href="#personal" class="nav-link active" onclick="showSection('personal', this)">Personal Information</a></li>
                    <li><a href="#addresses" class="nav-link" onclick="showSection('addresses', this)">Saved Addresses</a></li>
                    <!-- <li><a href="#payments" class="nav-link" onclick="showSection('payments', this)">Payment Methods</a></li>
                    <li><a href="#preferences" class="nav-link" onclick="showSection('preferences', this)">Order Preferences</a></li> -->
                    <li><a href="#security" class="nav-link" onclick="showSection('security', this)">Security Settings</a></li>
                </ul>
            </div>

            <div class="content-area">

                <div class="content-section active" id="personal">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Personal Information</h2>
                        </div>
                        <form method="post" action="handleSettingsForms.php">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-input" name="first_name" value=<?php echo $userData["first_name"];?>>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-input" name="last_name" value=<?php echo $userData["last_name"];?>>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-input" name="email" value=<?php echo $user["email"];?>>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-input" name="phone" value=<?php echo $user["phone"];?>>
                            </div>
                            <input type="submit" class="btn" name="update_profile" value="Save Changes"/>
                        </form>
                    </div>
                </div>

                <div class="content-section" id="addresses">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Saved Addresses</h2>
                        </div>

                        <form method="post" action="handleSettingsForms.php" id="addressForm" style="border:1px solid #eee; border-radius:5px; padding: 20px; display: none;">
                            <div style="display: flex; margin:15px 0;">
                                Is Primary Address?
                                <input type="hidden" name="is_default" value="">
                                <div class="toggle-switch" style="margin-left:10px;" onclick="toggleSwitch(this)" name="default_switch">
                                        <div class="toggle-slider"></div>
                                    </div>
                            </div>
                            <input type="hidden" name="address_id" value="">
                            <div class="form-group">
                                <label class="form-label">Address Line 1</label>
                                <input type="text" class="form-input" name="addr_line_1" value="">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Address Line 2</label>
                                <input type="text" class="form-input" name="addr_line_2" value="">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-input" name="city" value="">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" class="form-input" name="postal_code" value="">
                                </div>                      
                            </div>
                            <div class="form-group">
                                <label class="form-label">State</label>
                                <input type="text" class="form-input" name="state" value="">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Country</label>
                                <input type="text" class="form-input" name="country" value="">
                            </div>
                            <input type="submit" class="btn" name="update_address" value="Save Changes"/>
                            <input type="button" class="btn btn-danger" name="discard_update" value="Discard Changes" onclick="discardChange('address')" />
                        </form>


                        <div class="address-list" >
                            <?php
                                require_once '../config.php';
                                global $db;
                                $address = new CustomerAddress($db);
                                $addressList = $address->getAddresses($userData["id"])["data"];
                                foreach($addressList as $addr) {
                                    echo '
                                    <div class="address-card">
                                        <div class="address-info" data-id="'.$addr["id"].'"
                                            data-line1="'.$addr["address_line1"].'"
                                            data-line2="'.$addr["address_line2"].'"
                                            data-city="'.$addr["city"].'"
                                            data-state="'.$addr["state"].'"
                                            data-postal="'.$addr["postal_code"].'"
                                            data-country="'.$addr["country"].'"data-isdefault="'.$addr["is_default"].'"    
                                        >
                                            <span class="address-label">'.($addr["is_default"] ? "Default" : "Secondary").'</span>
                                            <h4>'.$addr["address_line1"].'</h4>
                                            <p>'.$addr["address_line2"].'<br>'.$addr["city"].', '.$addr["state"].' '.$addr["postal_code"].'<br>'.$addr["country"].'</p>
                                        </div>
                                        <div class="address-actions">
                                            <button class="btn btn-secondary btn-small" onclick="edit(\'address\', this.parentElement.previousElementSibling)">Edit</button>
                                            <button class="btn btn-danger btn-small" onclick="confirmDelete(\'address\', '.$addr["id"].')">Delete</button>
                                        </div>
                                    </div>
                                    ';
                                }
                                ?>
                            
                            
                            <div class="add-new-btn" onclick="addNewAddress()">+ Add New Address</div>
                        </div>
                    </div>
                    
                </div>
<!-- 
                <div class="content-section" id="payments">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Payment Methods</h2>
                        </div>
                        <div class="payment-list">
                            <div class="payment-card">
                                <div class="payment-info">
                                    <div class="card-icon visa">Visa</div>
                                    <div class="payment-details">
                                        <h4>•••• •••• •••• 1234</h4>
                                        <p>Expires 07/28</p>
                                    </div>
                                </div>
                                <div class="address-actions">
                                    <button class="btn btn-secondary btn-small">Edit</button>
                                    <button class="btn btn-danger btn-small" onclick="confirmDelete('payment')">Delete</button>
                                </div>    
                            </div>
                            <div class="add-new-btn" onclick="addNewPayment()">+ Add New Payment Method</div>
                        </div>
                    </div>
                </div>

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
 -->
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
                    <a href="#" class="btn btn-danger">Log Out</a>
                    <a href="#" class="delete-account" onclick="confirmDelete('account')">Delete Account</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
