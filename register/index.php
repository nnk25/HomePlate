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

    <?php
    require_once '../includes/Auth.php';
    require_once '../includes/Database.php';

    $error = '';
    $minPasswordLength = 6;

    // load min password length from system_settings (minimal, tolerant)
    try {
        $db = new Database();
        $r = $db->runQuery("SELECT setting_value FROM system_settings WHERE setting_key = :k LIMIT 1", ["k"=>"min_password_length"]);
        if(!empty($r['data'][0]['setting_value'])) {
            $v = intval($r['data'][0]['setting_value']);
            if($v > 0) $minPasswordLength = $v;
        }
    } catch (Exception $e) {
        // ignore, use default
    }

    if(Auth::isLoggedIn()) {
        header("Location: ../index.php");
        exit;
    }

    if($_SERVER["REQUEST_METHOD"] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $cpassword = $_POST['cpassword'] ?? '';
        $role = $_POST['role'] ?? '';

        if($username === '' || $password === '' || $cpassword === '' || $role === '') {
            $error = 'Please fill all required fields.';
        } elseif(mb_strlen($password) < $minPasswordLength) {
            $error = "Password must be at least {$minPasswordLength} characters.";
        } elseif($password !== $cpassword) {
            $error = "Passwords don't match";
        } elseif(!in_array($role, ['customer','chef','driver','delivery_agent'])) {
            $error = 'Invalid role';
        } else {
            if ($role === 'delivery_agent') $role = 'driver';
            try {
                $auth = new Auth();
                $res = $auth->createLogin($username, $password, $role, $_POST);
                if($res === true) {
                    if($role === 'customer') header('Location: ../meals/explore/index.php');
                    elseif($role === 'chef') header('Location: ../chef/setup.php');
                    else header('Location: ../driver/driver-setup.php');
                    exit;
                } else {
                    $error = 'Registration failed';
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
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
                            <img src="../assets/img/icons/customer.svg" width="24" height="24" alt="Customer" />
                            <span>Customer</span>
                        </div>
                    </label>
                    <label class="role-option">
                        <input type="radio" name="role" value="chef"
                            <?php echo (isset($_GET["role"]) && $_GET["role"] === "chef") ? "checked" : ""; ?>>
                        <div class="role-content">
                            <img src="../assets/img/icons/chef.svg" width="24" height="24" alt="Chef" />
                            <span>Chef</span>
                        </div>
                    </label>
                    <label class="role-option">
                        <input type="radio" name="role" value="driver"
                            <?php echo (isset($_GET["role"]) && $_GET["role"] === "driver") ? "checked" : ""; ?>>
                        <div class="role-content">
                            <img src="../assets/img/icons/driver.svg" width="24" height="24" alt="Driver" />
                            <span>Driver</span>
                        </div>
                    </label>
                </div>
                <div class="form-group">
                    <label for="username">Email Address</label>
                    <input type="email" id="username" name="username" placeholder="Enter your email" value=""
                        autofocus required>
                    <span class="error-message" id="usernameError"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Create a password" required
                            value="">
                        <button type="button" class="toggle-password" id="togglePassword">
                            <img src="../assets/img/icons/eye.svg" width="20" height="20" alt="Toggle password visibility" />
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
                            <img src="../assets/img/icons/eye.svg" width="20" height="20" alt="Toggle password visibility" />
                        </button>
                    </div>
                    <span class="error-message" id="cpasswordError"></span>
                </div>

                <?php if(!empty($error)): ?>
                <div class="error-message show" style="display: block; margin-bottom: 15px; color: #dc3545;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <button type="submit" class="register-button">Create Account</button>
            </form>

            <div class="register-footer">
                <p>Already have an account? <a href="../login" class="login-link">Sign in here</a></p>
            </div>
        </div>
    </div>
    </div>

    <?php
    include "../includes/components/footer.php";
    ?>
    </div>


    <script>
    (function(){
        var roleRadios = document.querySelectorAll('input[name="role"]');
        var togglePasswordBtn = document.getElementById('togglePassword');
        var toggleCPasswordBtn = document.getElementById('toggleCPassword');
        var passwordInput = document.getElementById('password');
        var cpasswordInput = document.getElementById('cpassword');

        function updateRole(){
            var r = document.querySelector('input[name="role"]:checked');
            if(!r) return;
        }
        roleRadios.forEach(function(r){ r.addEventListener('change', function(e){ updateRole();
            try{
                var url = new URL(window.location.href);
                url.searchParams.set('role', (e.target && e.target.value) || '');
                history.replaceState(null, '', url.toString());
            }catch(err){/* ignore */}
        }); });
        updateRole();

        if(togglePasswordBtn && passwordInput) togglePasswordBtn.addEventListener('click', function(e){ e.preventDefault(); passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password'; });
        if(toggleCPasswordBtn && cpasswordInput) toggleCPasswordBtn.addEventListener('click', function(e){ e.preventDefault(); cpasswordInput.type = cpasswordInput.type === 'password' ? 'text' : 'password'; });
    })();

    document.getElementById('registerForm').addEventListener('submit', function(e){
        var username = document.getElementById('username').value.trim();
        var password = document.getElementById('password').value;
        var cpassword = document.getElementById('cpassword').value;
        var minPasswordLength = <?php echo $minPasswordLength; ?>;

        var hasError = false;

        if(username === '') {
            document.getElementById('usernameError').style.display = 'block';
            document.getElementById('usernameError').textContent = 'Email is required.';
            hasError = true;
        } else {
            document.getElementById('usernameError').style.display = 'none';
        }

        if(password.length < minPasswordLength) {
            document.getElementById('passwordError').style.display = 'block';
            document.getElementById('passwordError').textContent = 'Password must be at least ' + minPasswordLength + ' characters.';
            hasError = true;
        } else {
            document.getElementById('passwordError').style.display = 'none';
        }

        if(password !== cpassword) {
            document.getElementById('cpasswordError').style.display = 'block';
            document.getElementById('cpasswordError').textContent = "Passwords don't match.";
            hasError = true;
        } else {
            document.getElementById('cpasswordError').style.display = 'none';
        }

        if(hasError) e.preventDefault();
    });
    </script>
</body>

</html>