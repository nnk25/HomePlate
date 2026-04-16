<?php require_once __DIR__ . '/../../config.php'; require_once __DIR__.'/../Auth.php'; ?>
<link rel="stylesheet" href="<?= asset_url('css/vars.css') ?>" />
<link rel="stylesheet" href="<?= asset_url('css/nav.css') ?>" />

<script>window.APP_CONFIG = <?= app_js_config() ?>;</script>
<script src="<?= asset_url('js/utils.js') ?>"></script>
<script src="<?= asset_url('js/nav.js') ?>"></script>
<style>
.active {
    display: flex;
}
</style>

<!-- <div class="cart-overlay"></div> -->

<div class="navbar">
    <div class="navbar-logo-section"><a href="<?= base_path() ?>"><img class="navbar-logo" src="<?= asset_url('img/logo.png') ?>"
                alt="logo"></a></div>
    <?php if(Auth::isLoggedIn("customer")): ?>

    <div class="nav-search">
        <form action="<?= base_path('meals/explore/index.php') ?>" method="get">
        <input type="text" class="search-input" placeholder="Search by meal, chef or location" name="search" value="<?= htmlspecialchars($_GET["search"] ?? "") ?>">
        <button><img src="<?= asset_url('img/icons/search.svg') ?>"></button>
        </form>
        
        
    </div>
    <?php endif; ?>
    <div class="navbar-button-section">
        <div style="position:relative;">
            <?php if(Auth::isLoggedIn("customer")): ?>
                <img onclick="toggleCartPopup()" class="nav-cart" src="<?= asset_url('img/icons/cart.svg') ?>" alt="cart">
                <?php include 'cart-popup.php'; ?>
            <?php endif; ?>
        </div>
        <?php
                    if($result = Auth::isLoggedIn()) {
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