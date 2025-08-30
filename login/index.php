<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <link rel="stylesheet" href="../assets/css/login.css" />

</head>

<body>
    <div class="main">

        <?php
            include "../includes/components/searchnav.php";
            ?>

        <?php
            require_once '../includes/Auth.php';
            $auth = new Auth();
            if($auth->isLoggedIn()) {
                header("Location: ../index.php");
                exit;
            }
            if($_SERVER["REQUEST_METHOD"] == "POST") {
                if(!empty($_POST["username"]) && !empty($_POST["password"])) {
                    $result = $auth->login($_POST["username"], $_POST["password"]);
                    if(isset($result["success"])) {
                        header("Location: ../");
                        exit;
                    }  
                }
            }
        ?>

        <div class="login-container">
            <h1>Welcome to <img src="../assets/img/green-logo.svg" alt=""></h1>
            <form class="form-container" action="" method="post">
                <input type="text" name="username" placeholder="Username/Email" id="username" value=""/><br>
                <input type="password" name="password" placeholder="Password" id="password" value=""/><br>
                <div id="error"><?php echo (isset($result["error"])) ? $result["error"]:"" ?></div>
                <input type="submit" value="Login" class="login-btn"/><br/>
                <a href="/forgot-password">Forgot password?</a>
            </form>
        </div>

       

        <div class="bottom">
            <a href="../register?role=chef">Become a Chef</a>
            |
            <a href="../register?role=driver">Join as a Delivery Driver</a>
        </div>

        <?php
        include "../includes/components/footer.php";
        ?>
    </div>

    
</body>

</html>