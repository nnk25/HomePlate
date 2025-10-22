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

            if($auth->isLoggedIn('chef')) { 
                header("Location: ../chef/order_management.php");
                exit;
            }

            if($auth->isLoggedIn('driver')) {
                header("Location: ../driver/profile/driver-profile.php");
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
                        if(isset($result)) {
                            $role = $_SESSION['role'] ?? null;
                            if($role === 'chef'){
                                header("Location: ../chef/order_management.php");
                            }else{
                                header("Location: ../index.php");
                            }
                            exit;
                        }  
                    } catch(Error $e) {
                        $result = ["error"=>$e->getMessage()];
                    }
                }
            }
        ?>

        <div class="login-container">
            <h1>Welcome to <img src="../assets/img/green-logo.svg" alt=""></h1>
            <form class="form-container" action="" method="post">
                <input type="text" name="email" placeholder="Email" id="username" value="" autofocus/><br>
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