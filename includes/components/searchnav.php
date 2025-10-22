
<link rel="stylesheet" href="/homeplate/assets/css/vars.css" />
<link rel="stylesheet" href="/homeplate/assets/css/nav.css" />

<script src="/homeplate/assets/js/utils.js"></script>
<style>
        .cart-overlay {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 500;
            display: none;
        }

        .active {
            display: flex;
        }
        </style>

        <!-- <div class="cart-overlay"></div> -->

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
            </div>
        </div>
        <script>
                function toggleCartPopup() {
                    console.log("searchnav")
                    const popup = document.querySelector('.cart-popup');
                    const overlay = document.querySelector('.cart-overlay');
                    console.log(popup, overlay);
                    popup.classList.toggle('active');
                    if(overlay.style.display == 'flex') {
                        overlay.style.display = 'none';
                    } else {
                        overlay.style.display = 'flex';
                    }
                }

                document.querySelector(".cart-overlay").addEventListener('click', (e) => {
                    const popup = document.querySelector('.cart-popup');
                    if(popup.classList.contains('active')) {
                        popup.classList.remove('active');
                }
            })
        </script>
        <?php
        include 'nav-popup.php';
    ?>
        