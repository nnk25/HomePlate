<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Login</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <?php
        require_once '../includes/Database.php';
        require_once '../includes/Auth.php';
        $auth = new Auth();
        
        // Handle logout
        if(isset($_GET['logout'])) {
            $auth->logout();
            header("Location: login.php");
            exit;
        }
        
        if($auth->isLoggedIn("admin")) {
            header("Location: users.php");
            exit;
        }
        if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["password"]) && isset($_POST["username"])) {
            try {
                $result = $auth->validateLogin($_POST["username"], $_POST["password"]);
                if(isset($result)) {
                    header("Location: users.php");
                    exit;
                }
            } catch(Exception $e) {
                $result = ["error"=>$e->getMessage()];
            }
        }
    ?>
    <div class="login-container">
        <h1><img src="../assets/img/green-logo.svg" alt=""> Admin Portal</h1>
        <form class="form-container" action="" method="post">
            <input type="text" name="username" placeholder="Admin Email" id="username" value=""/><br>
            <input type="password" name="password" placeholder="Password" id="password" value=""/><br>
            <div id="error"><?php echo (isset($result["error"])) ? $result["error"]:"" ?></div>
            <p class="error"><?php (isset($result["error"])) ? $result["error"] : "" ?></p>
            <input type="submit" value="Login" class="login-btn"/><br/>
            <a href="/forgot-password">Forgot password?</a>
        </form>
        </div>
</body>
</html>