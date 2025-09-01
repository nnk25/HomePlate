  <link rel="stylesheet" href="/homeplate/assets/css/styles.css"/>
  <link rel="stylesheet" href="/homeplate/assets/css/nav.css" />

  <script src="/homeplate/assets/js/utils.js"></script>

  <div class="navbar">
            <div class="navbar-logo-section"><a href="/homeplate"><img class="navbar-logo" src="/homeplate/assets/img/logo.png" alt="logo"/></a></div>
            <div class="navbar-button-section">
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
        <a href="/homeplate/profile/settings.html">Profile</a>
        <a href="/homeplate/logout.php">Logout</a>
    </div>