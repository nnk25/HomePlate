
<link rel="stylesheet" href="/homeplate/assets/css/vars.css" />
<link rel="stylesheet" href="/homeplate/assets/css/nav.css" />

<script src="/homeplate/assets/js/utils.js"></script>
<style>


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
                <form action="">
                <input type="text" class="search-input" placeholder="Search meals" name="search"
                value="<?php 
                    if(isset($_GET["search"])) {
                        echo $_GET["search"];
                    }
                ?>">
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
            </div>
            <?php
        include 'nav-popup.php';
    ?>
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
       
        