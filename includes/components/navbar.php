  <link rel="stylesheet" href="../../assets/css/styles.css"/>

  <div class="navbar">
            <div class="navbar-logo-section"><a href="/homeplate"><img class="navbar-logo" src="/homeplate/assets/img/logo.png" alt="logo"/></a></div>
            <div class="navbar-button-section">
                <?php
                    require_once __DIR__.'/../Auth.php';
                    $auth = new Auth();
                    if($result = $auth->isLoggedIn()) {
                        echo '
                            
                        '
                    } else {
                        echo '
                        <a href="/homeplate/register"><button class="navbar-btn btn-white">Signup</button></a>
                <a href="/homeplate/login"><button class="navbar-btn btn-black">Login</button></a>';
                    }
                ?>
            
            </div>
        </div>