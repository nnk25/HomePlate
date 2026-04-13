<?php
    require_once "../includes/Auth.php";
    session_start();
    if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'delivery_agent') {
        header("Location: ../login/index.php");
        exit;
    }
    header("Location: orders/driver-orders.php");