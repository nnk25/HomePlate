  <?php require_once __DIR__ . '/../../config.php'; ?>
  <link rel="stylesheet" href="<?= asset_url('css/nav.css') ?>" />

  <script>window.APP_CONFIG = <?= app_js_config() ?>;</script>
  <script src="<?= asset_url('js/utils.js') ?>"></script>

  <div class="navbar">
            <div class="navbar-logo-section"><a href="<?= base_path() ?>"><img class="navbar-logo" src="<?= asset_url('img/logo.png') ?>" alt="logo"/></a></div>
            <div class="navbar-button-section">
                <?php
                    require_once __DIR__.'/../Auth.php';
                    $auth = new Auth();
                    if($result = $auth->isLoggedIn()) {
                        echo '
                            <div class="nav-user" onclick="showNavPopup()">
                                <span>Welcome, '.$result["username"].'</span>
                                <img src="'.asset_url('img/icons/user.png').'" alt="">
                            </div>
                        ';
                    } else {
                        echo '
                        <a href="'.base_path('register').'"><button class="navbar-btn btn-white">Signup</button></a>
                        <a href="'.base_path('login').'"><button class="navbar-btn btn-black">Login</button></a>';
                    }
                ?>
            
            <?php
                include 'nav-popup.php';
            ?>
        </div>
    </div>