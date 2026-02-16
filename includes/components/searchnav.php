<link rel="stylesheet" href="/homeplate/assets/css/vars.css" />
<link rel="stylesheet" href="/homeplate/assets/css/nav.css" />

<script src="/homeplate/assets/js/utils.js"></script>
<script src="/homeplate/assets/js/nav.js"></script>
<style>
.active {
    display: flex;
}
</style>

<!-- <div class="cart-overlay"></div> -->

<div class="navbar">
    <div class="navbar-logo-section"><a href="/homeplate/"><img class="navbar-logo" src="/homeplate/assets/img/logo.png"
                alt="logo"></a></div>
    <div class="nav-search">
        <form action="/homeplate/meals/explore/index.php">
        <select onchange="handleDeliveryOptionChange()" name="" id="deliverTime" class="nav-select">
            <option value="deliverNow">Deliver now</option>
            <option value="scheduleLater">Schedule later</option>
        </select>
        <input type="date" name="deliverDate" id="navDate" min=<?= date('Y-m-d') ?>
            max=<?= date('Y-m-d', strtotime("+1 month"))?> value=<?= ($_GET['deliverDate'] ?? date('Y-m-d')) ?>>
        <input type="text" class="search-input" placeholder="Search by meal, chef or location" name="search" value="<?php 
                if(isset($_GET["search"])) {
                    echo $_GET["search"];
                }
            ?>">
        <button><img src="/homeplate/assets/img/icons/search.svg"></button>
        </form>

    </div>
    <div class="navbar-button-section">
        <div style="position:relative;">
            <img onclick="toggleCartPopup()" class="nav-cart" src="/homeplate/assets/img/icons/cart.svg" alt="cart">
            <?php include 'cart-popup.php'; ?>
        </div>
        <?php
                    require_once __DIR__.'/../Auth.php';
                    $auth = new Auth();
                    if($result = $auth->isLoggedIn()) {
                        echo '
                            <div class="nav-user" onclick="showNavPopup()">
                                <span>Welcome, '.$result["username"].'</span>
                                <img src="/homeplate/assets/img/icons/user.png" alt="">
                            </div>
                        ';
                    } else {
                        echo '
                        <a href="/homeplate/register"><button class="navbar-btn btn-white">Signup</button></a>
                <a href="/homeplate/login"><button class="navbar-btn btn-black">Login</button></a>';
                    }
        ?>
        <?php
            include 'nav-popup.php';
        ?>
    </div>
</div>