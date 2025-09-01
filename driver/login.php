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
        if($auth->isLoggedIn("driver")) {
            header("Location: dashboard.php");
            exit;
        }
        if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["password"]) && isset($_POST["username"])) {
            $result = $auth->login($_POST["username"], $_POST["password"], "driver");
            if(isset($result["success"])) {
                header("Location: dashboard.php");
                exit;
            }
        }
    ?>
    <div class="login-container">
        <h1>Welcome to <img src="../assets/img/green-logo.svg" alt=""></h1>
        <form class="form-container" action="" method="post">
            <input type="text" name="username" placeholder="Username" id="username" value=""/><br>
            <input type="text" name="password" placeholder="Password" id="password" value=""/><br>
            <div id="error"><?php echo (isset($result["error"])) ? $result["error"]:"" ?></div>
            <input type="submit" value="Login" class="login-btn"/><br/>
            <a href="/forgot-password">Forgot password?</a>
        </form>
        </div>
</body>
</html>