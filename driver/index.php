<?php
    require_once "../includes/Auth.php";
    session_start();
    if(!Auth::isLoggedIn('driver')) {
        header("Location: ../login/index.php");
        exit;
    }
    header("Location: orders/driver-orders.php");