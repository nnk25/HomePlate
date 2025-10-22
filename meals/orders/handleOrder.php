<?php
    if($_SERVER["REQUEST_METHOD"] != "POST") {
        exit;
    }
    if(!isset($_SESSION)) session_start();
    if(isset($_POST["get_meals"])) {
    }
    ?>