<?php
require_once 'includes/Database.php';

$db = new Database();
$result = $db->runQuery("SELECT * FROM users;");
print_r($result["data"][0]["email"]);


?>