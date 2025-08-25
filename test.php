<?php
require_once './includes/Database.php';

$conn = new Database();
// $result = $conn->runQuery("INSERT INTO test (id, name, age, pass) VALUES (:id, :name, :age, :pass) ", ["id"=>1231, "name"=> 2343, "age"=>4324, "pass"=>789]);
$result = $conn->runQuery("SELECT * FROM test");
print_r($result);
