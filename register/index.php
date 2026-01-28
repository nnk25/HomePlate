<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/newregister.css">
</head>

<body>
    <?php
        include "../includes/components/searchnav.php";
    ?>
    <div>


<?php
    require_once '../includes/Auth.php';
    $auth = new Auth();
    if($auth->isLoggedIn()) {
        header("Location: ../index.php");
        exit;
    } else {
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            if(!empty($_POST["username"]) && !empty($_POST["password"]) && !empty($_POST["cpassword"]) && isset($_POST["role"])) {
                if($_POST["password"] !== $_POST["cpassword"]) {
                    $result["error"] = "Passwords don't match";
                } else {
                    if($_POST["role"] != "customer" && $_POST["role"] != "chef" && $_POST["role"] != "driver") {
                        $result["error"] = "Invalid role";
                    } else {
                        try {
                            $result = $auth->createLogin($_POST["username"], $_POST["password"], $_POST["role"], $additionalData = $_POST);
                            if(isset($result)) {
                                switch($_POST["role"]) {
                                    case 'customer':
                                        header("Location: ../meals/explore/index.php");
                                        break;
    
                                    case 'chef':
                                        header("Location: ../chef/setup1.php");
                                        break;
    
                                    case 'driver':
                                        header("Location: ../driver/driver-setup.php");
                                        break;
    
                                    default:
                                        $result["error"] = "Invalid role";
                                        break;
                                }
                                exit;
                            } else {
                                $result = ["error" => "sdfs"];
                            }
                        } catch (Exception $e) {
                            $result = ["error"=>$e->getMessage()];
                        }
                    }
                }
            }
        }
    }
?>

        <div class="register-container">
            <div class="register-card">
                <div class="register-header">
                    <h1>Create Account</h1>
                    <p>Join HomePlate and start your journey</p>
                </div>


                <form id="registerForm" class="register-form" method="post" action="">
                    <div class="role-selection">
                        <label class="role-option">
                            <input type="radio" name="role" value="customer"
                                <?php echo (!isset($_GET["role"]) || $_GET["role"] === "customer") ? "checked" : ""; ?>>
                            <div class="role-content">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                <span>Customer</span>
                            </div>
                        </label>
                        <label class="role-option">
                            <input type="radio" name="role" value="chef"
                                <?php echo (isset($_GET["role"]) && $_GET["role"] === "chef") ? "checked" : ""; ?>>
                            <div class="role-content">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"></path>
                                    <path d="M12 6v6l4 2"></path>
                                </svg>
                                <span>Chef</span>
                            </div>
                        </label>
                        <label class="role-option">
                            <input type="radio" name="role" value="driver"
                                <?php echo (isset($_GET["role"]) && $_GET["role"] === "driver") ? "checked" : ""; ?>>
                            <div class="role-content">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="12" cy="13" r="9"></circle>
                                    <path d="M12 9v4m-4 0h8"></path>
                                </svg>
                                <span>Driver</span>
                            </div>
                        </label>
                    </div>
                    <div class="form-group">
                        <label for="username">Email Address</label>
                        <input type="email" id="username" name="username" placeholder="Enter your email" required
                            value="" autofocus>
                        <span class="error-message" id="usernameError"></span>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="password" name="password" placeholder="Create a password"
                                required value="">
                            <button type="button" class="toggle-password" id="togglePassword">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        <span class="error-message" id="passwordError"></span>
                    </div>

                    <div class="form-group">
                        <label for="cpassword">Confirm Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="cpassword" name="cpassword" placeholder="Confirm your password"
                                required value="">
                            <button type="button" class="toggle-password" id="toggleCPassword">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        <span class="error-message" id="cpasswordError"></span>
                    </div>

                    <?php if(isset($result["error"])): ?>
                    <div class="error-message show" style="display: block; margin-bottom: 15px; color: #dc3545;">
                        <?php echo $result["error"]; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Chef-specific fields -->
                    <div id="chefFields" class="role-fields" style="display: none;">
                        <div class="form-group">
                            <label for="kitchenName">Kitchen Name</label>
                            <input type="text" id="kitchenName" name="kitchenName"
                                placeholder="Enter your kitchen name">
                        </div>
                        <!-- <div class="form-group">
                        <label for="cuisine">Specialty Cuisine</label>
                        <select id="cuisine" name="cuisine">
                            <option value="">Select cuisine type</option>
                            <option value="indian">Indian</option>
                            <option value="italian">Italian</option>
                            <option value="mexican">Mexican</option>
                            <option value="asian">Asian</option>
                            <option value="other">Other</option>
                        </select>
                    </div> -->
                    </div>

                    <!-- Driver-specific fields -->
                    <div id="driverFields" class="role-fields" style="display: none;">
                        <div class="form-group">
                            <label for="vehicleType">Vehicle Type</label>
                            <select id="vehicleType" name="vehicleType">
                                <option value="">Select vehicle type</option>
                                <option value="bike">Bike</option>
                                <option value="scooter">Scooter</option>
                                <option value="car">Car</option>
                                <option value="van">Van</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="licensePlate">License Plate</label>
                            <input type="text" id="licensePlate" name="licensePlate"
                                placeholder="Enter license plate number">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" placeholder="Enter phone number">
                        </div>
                    </div>

                    <label class="terms-checkbox">
                        <!-- <input type="checkbox" name="terms" checked> -->
                        <!-- <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span> -->
                    </label>

                    <button type="submit" class="register-button">Create Account</button>
                </form>

                <div class="register-footer">
                    <p>Already have an account? <a href="../login" class="login-link">Sign in here</a></p>
                </div>
            </div>
        </div>

        <?php
    include "../includes/components/footer.php";
    ?>
    </div>


    <script>
    const registerForm = document.getElementById("registerForm")
    const roleRadios = document.querySelectorAll('input[name="role"]')
    const chefFields = document.getElementById("chefFields")
    const driverFields = document.getElementById("driverFields")
    const togglePasswordBtn = document.getElementById("togglePassword")
    const toggleCPasswordBtn = document.getElementById("toggleCPassword")
    const passwordInput = document.getElementById("password")
    const cpasswordInput = document.getElementById("cpassword")

    // Initialize role-specific fields based on selected role on page load
    document.addEventListener("DOMContentLoaded", () => {
        const selectedRole = document.querySelector('input[name="role"]:checked').value
        chefFields.style.display = selectedRole === "chef" ? "flex" : "none"
        driverFields.style.display = selectedRole === "driver" ? "flex" : "none"
    })

    // Role selection handler
    roleRadios.forEach((radio) => {
        radio.addEventListener("change", (e) => {
            const role = e.target.value

            chefFields.style.display = role === "chef" ? "flex" : "none"
            driverFields.style.display = role === "driver" ? "flex" : "none"

            // Clear role-specific fields when switching roles
            if (role !== "chef") {
                document.getElementById("kitchenName").value = ""
                document.getElementById("cuisine").value = ""
            }
            if (role !== "driver") {
                document.getElementById("vehicleType").value = ""
                document.getElementById("licensePlate").value = ""
            }
        })
    })

    // Toggle password visibility
    togglePasswordBtn.addEventListener("click", (e) => {
        e.preventDefault()
        const type = passwordInput.type === "password" ? "text" : "password"
        passwordInput.type = type
    })

    toggleCPasswordBtn.addEventListener("click", (e) => {
        e.preventDefault()
        const type = cpasswordInput.type === "password" ? "text" : "password"
        cpasswordInput.type = type
    })

    // Validation functions
    function validateUsername() {
        const username = document.getElementById("username").value.trim()
        const usernameError = document.getElementById("usernameError")
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

        if (!username) {
            showError(usernameError, "Email is required")
            return false
        } else if (!emailRegex.test(username)) {
            showError(usernameError, "Please enter a valid email")
            return false
        } else {
            hideError(usernameError)
            return true
        }
    }

    function validatePassword() {
        const password = passwordInput.value
        const passwordError = document.getElementById("passwordError")

        if (!password) {
            showError(passwordError, "Password is required")
            return false
        } else if (password.length < 1) {
            showError(passwordError, "Password must be at least 6 characters")
            return false
        } else {
            hideError(passwordError)
            return true
        }
    }

    function validateCPassword() {
        const password = passwordInput.value
        const cpassword = cpasswordInput.value
        const cpasswordError = document.getElementById("cpasswordError")

        if (!cpassword) {
            showError(cpasswordError, "Please confirm your password")
            return false
        } else if (password !== cpassword) {
            showError(cpasswordError, "Passwords don't match")
            return false
        } else {
            hideError(cpasswordError)
            return true
        }
    }

    function showError(element, message) {
        element.textContent = message
        element.classList.add("show")
    }

    function hideError(element) {
        element.textContent = ""
        element.classList.remove("show")
    }

    // Add blur event listeners for real-time validation
    document.getElementById("username").addEventListener("blur", validateUsername)
    passwordInput.addEventListener("blur", validatePassword)
    cpasswordInput.addEventListener("blur", validateCPassword)

    // Form submission
    registerForm.addEventListener("submit", (e) => {
        const isUsernameValid = validateUsername()
        const isPasswordValid = validatePassword()
        const isCPasswordValid = validateCPassword()
        const isTermsChecked = document.querySelector(".terms-checkbox input").checked

        if (!isTermsChecked) {
            e.preventDefault()
            alert("Please agree to the Terms of Service and Privacy Policy")
            return
        }

        if (!isUsernameValid || !isPasswordValid || !isCPasswordValid) {
            e.preventDefault()
            return false
        }

        // Allow form to submit naturally to PHP backend
    })
    </script>
</body>

</html>
<?php ob_end_flush() ?>