<?php
$host="127.0.0.1";
$db="homeplate";
$username="root";
$password="";

require_once 'includes/Database.php';

$db = new Database($host, $db, $username, $password);
?>