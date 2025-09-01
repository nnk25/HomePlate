<link rel="stylesheet" href="/homeplate/assets/css/vars.css" />
<link rel="stylesheet" href="/homeplate/assets/css/styles.css" />
<link rel="stylesheet" href="/homeplate/assets/css/nav.css" />

<script src="/homeplate/assets/js/utils.js"></script>


<div class="navbar">
            <div class="navbar-logo-section"><a href="/homeplate/"><img class="navbar-logo" src="/homeplate/assets/img/logo.png" alt="logo"></a></div>
            <div class="nav-search">
                <select name="" id="" class="nav-select">
                    <option value="">Deliver now</option>
                    <option value="">Schedule later</option>
                </select>

                <input type="text" class="search-input" placeholder="Enter your delivery location"
                value="<?php 
                    if(isset($_GET["location"])) {
                        echo $_GET["location"];
                    }
                ?>">
            </div>
            <div class="navbar-button-section">
                <img class="nav-cart" src="../assets/img/icons/cart.svg" alt="">
                <?php
                    require_once __DIR__.'/../Auth.php';
                    $auth = new Auth();
                    if($result = $auth->isLoggedIn()) {
                        echo '
                            <div class="nav-user" onclick="showNavPopup()">
                                <span>Welcome,'.$result["username"].'</span>
                                <img src="/homeplate/assets/img/icons/user.png" alt="">
                            </div>
                        ';
                    } else {
                        echo '
                        <a href="/homeplate/register"><button class="navbar-btn btn-white">Signup</button></a>
                <a href="/homeplate/login"><button class="navbar-btn btn-black">Login</button></a>';
                    }
                ?>
            </div>
        </div>

        <div class="nav-popup"> 
            <span style="color: grey;"><?php echo ucfirst($result["role"]); ?></span>
            <a href="/homeplate/profile/settings.html">Profile</a>
            <a href="/homeplate/logout.php">Logout</a>
    </div>