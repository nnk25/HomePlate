<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - HomePlate</title>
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
            } else {
            if($_SERVER["REQUEST_METHOD"] == "POST") {
                if(!empty($_POST["username"]) && !empty($_POST["password"]) && !empty($_POST["cpassword"]) && isset($_POST["role"])) {
                    if($_POST["password"] !== $_POST["cpassword"]) {
                        $result["error"] = "Passwords don't match";
                    } else {
                        if($_POST["role"] != "customer" || $_POST["role"] != "chef" || $_POST["role"] != "driver") {
                            $result["error"] = "Invalid role";
                        }
                        try {
                            $result = $auth->createLogin($_POST["username"], $_POST["password"], $_POST["role"]);
                            if(isset($result)) {
                                switch($_POST["role"]) {
                                    case 'customer':
                                        header("Location: ../meals/explore/index.php");
                                        break;
    
                                    case 'chef':
                                        header("Location: ../chef/chef_setup.php");
                                        break;
    
                                    case 'driver':
                                        header("Location: ../driver/driver-setup.php");
                                        break;
    
                                    default:
                                        $result["error"] = "Invalid role";
                                        break;
                                exit;
                            }  
                        }
                        } catch (Error $e) {
                            $result = ["error"=>$e->getMessage()];
                        }
                }
            }
        }
        }
        ?>

        <div class="login-container">
            <h1>Welcome to <img src="../assets/img/green-logo.svg" alt=""></h1>
            <form class="form-container" action="" method="post">
                <input type="text" name="username" placeholder="Username/Email" id="username" value=""/><br>
                <input type="password" name="password"  placeholder="Password" id="password" value=""/><br>
                <input type="password" name="cpassword"  placeholder="Confirm Password" id="password" value=""/><br>
                <div id="error"><?php echo (isset($result["error"])) ? $result["error"]:"" ?></div><br>
                <select class="role-select" name="role" id="">
                    <?php
                        $options = ["customer", "chef", "driver"];
                        foreach($options as $val) {
                            $getVal = isset($_GET["role"]) ? ($_GET["role"]) : "";
                            echo "<option value='$val'". (($getVal === $val) ? "selected" : "")."/>".ucfirst($val)."</option>"; 
                        } 
                    ?>
                </select><br/>
                <input type="submit" value="Register" class="login-btn"/><br/>
                <a href="/forgot-password">Forgot password?</a>
            </form>
        </div>

       

        <div class="bottom">
            <a href="?role=chef">Become a Chef</a>
            |
            <a href="?role=driver">Join as a Delivery Driver</a>
        </div>

        <?php
        include "../includes/components/footer.php";
        ?>
    </div>

    
</body>

</html>