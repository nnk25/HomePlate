<?php

require_once __DIR__."/Database.php";

class Auth {
    private $conn = null;

    public function __construct() {
        session_start();
    }

    public function isLoggedIn() {
        if(isset($_SESSION['user_id'])) return true;
        return false;
    }

    public function login($username, $password) {
        
    }

}