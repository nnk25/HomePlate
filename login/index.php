<?php
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/newlogin.css">
</head>
<body>
      
    <div style="display: flex; flex-direction: column; width: 100%; ">
        
    <?php
        include '../includes/components/searchnav.php';
?>
<?php
    require_once '../includes/Auth.php';
    $auth = new Auth();
            if($auth->isLoggedIn('chef')) { 
                require_once '../includes/Database.php';
                require_once '../includes/Users/Chef.php';
                $db = new Database();
                $chef = new Chef($db);
                $chefData = $chef->getChefById($_SESSION['user_id']);

                if(!empty($chefData['data'])) {
                    header("Location: ../chef/order_management.php");
                }else {
                    header("Location: ../chef/setup.php");
                }
                exit;
            }

            if($auth->isLoggedIn('driver')) {
                header("Location: ../driver/orders/driver-orders.php");
                exit;
            }

            if($auth->isLoggedIn('admin')) {
                header("Location: ../admin/index.php");
                exit;
            }

            

    if($auth->isLoggedIn()) {
        header("Location: ../index.php");
        exit;
    }

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if(!empty($_POST["email"]) && !empty($_POST["password"])) {
            try {
                $result = $auth->validateLogin($_POST["email"], $_POST["password"]);
                if(isset($result) && $result == 1) {
                    $role = $_SESSION['role'] ?? null;
                    if($role === 'chef'){

                        require_once '../includes/Database.php';
                        require_once '../includes/Users/Chef.php';
                        $db = new Database();
                        $chef = new Chef($db);
                        $chefData = $chef->getChefById($_SESSION['user_id']);

                        if(!empty($chefData['data'])) {
                            header("Location: ../chef/order_management.php");
                        } else {
                            header("Location: ../chef/setup.php");
                        }
                        exit;
                    }else if($role === 'driver'){
                        header("Location: ../driver/orders/driver-orders.php");
                        exit; 
                    } else if($role === 'customer') {
                        header("Location: ../meals/explore/index.php");
                        exit;
                    } else if($role ==='admin'){
                        header("Location: ../admin/users.php");
                        exit;
                    }
                }  
            } catch(Exception $e) {
                $result = ["error"=>$e->getMessage()];
                die($e->getMessage());
            }
        }
    }
?>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>Welcome Back</h1>
                <p>Sign in to your HomePlate account</p>
            </div>

            <form id="loginForm" class="login-form" method="post" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required value="" autofocus>
                    <span class="error-message" id="emailError"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required value="">
                        <button type="button" class="toggle-password" id="togglePassword">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <span class="error-message" id="passwordError"></span>
                </div>

                <?php if(isset($result["error"])): ?>
                <div class="error-message show" style="display: block; margin-bottom: 15px; color: #dc3545;">
                    <?php echo $result["error"]; ?>
                </div>
                <?php endif; ?>
<!-- 
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="/forgot-password" class="forgot-password">Forgot password?</a>
                </div> -->

                <button type="submit" class="login-button">Sign In</button>
            </form>

            <div class="login-footer">
                <p>Don't have an account? <a href="../register" class="signup-link">Sign up here</a></p>
            </div>
        </div>

        <div class="login-illustration">
            <div class="illustration-content">
                <h2>Delicious Food Delivered</h2>
                <p>Order from your favorite local chefs and enjoy homemade meals at your doorstep</p>
            </div>
        </div>
    </div>

    <?php
        include '../includes/components/footer.php';
    ?>
    </div>

    <script>
        const loginForm = document.getElementById("loginForm")
const emailInput = document.getElementById("email")
const passwordInput = document.getElementById("password")
const togglePasswordBtn = document.getElementById("togglePassword")
const emailError = document.getElementById("emailError")
const passwordError = document.getElementById("passwordError")

togglePasswordBtn.addEventListener("click", (e) => {
  e.preventDefault()
  const type = passwordInput.type === "password" ? "text" : "password"
  passwordInput.type = type
})

emailInput.addEventListener("blur", validateEmail)
passwordInput.addEventListener("blur", validatePassword)

function validateEmail() {
  const email = emailInput.value.trim()
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

  if (!email) {
    showError(emailError, "Email is required")
    return false
  } else if (!emailRegex.test(email)) {
    showError(emailError, "Please enter a valid email")
    return false
  } else {
    hideError(emailError)
    return true
  }
}

function validatePassword() {
  const password = passwordInput.value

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

function showError(element, message) {
  element.textContent = message
  element.classList.add("show")
}

function hideError(element) {
  element.textContent = ""
  element.classList.remove("show")
}

loginForm.addEventListener("submit", (e) => {
  // Remove preventDefault to allow form submission
  // e.preventDefault()

  const isEmailValid = validateEmail()
  const isPasswordValid = validatePassword()

  if (!isEmailValid || !isPasswordValid) {
    e.preventDefault()
    return false
  }
  
  // Allow form to submit naturally to PHP backend
})

    </script>
</body>
<?php
ob_end_flush();
?>
</html>