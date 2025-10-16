<?php

include '../includes/Database.php';
$conn = Database::getConnection();


$dbStatus = Database::runQuery("use database homeplate");

if($dbStatus['success'] == false) {
    die("Database selection failed: " . $dbStatus['error']);
}
$fullName = $_GET["fullName"];
$email = $_POST["email"];


//update
$fuckyou = Database::runQuery("update table delivery_project set first_name=?  email=? where id=1" , [$fullName , $email])

//create
$fuckyou = Database::runQuery("insert into delivery_project(first_name , email) values(? , ?)" , [$fullName , $email])

//delete
$fuckyou = Database::runQuery("delete from delivery_project where email=?" , [  $email]);


//read
$fuckyou = Database::runQuery("select * from  delivery_project where email=?" , [  $email]);


if($fuckyou['success']){
    echo '<html>
        <body>
            <script>
                window.location.href = "http:://localhost/index.php";

            </script>
        
        </body>
    </html>'
}

