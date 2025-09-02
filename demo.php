<?php

include 'includes/Database.php';

$db = new Database();
$result = $db->runQuery("SELECT name,description,price, prep_time, calories FROM meals WHERE cook_id=:id", ["id"=>1]);
if($result["success"]) {
    $data = $result["data"];
    echo "
        <table border='1'>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Prep Time</th>
                <th>Calories</th>
            </tr>
    ";
    foreach($data as $row) {
        echo "<tr>";
        foreach($row as $key=>$val) {
            echo "
                    <td>$val</td>
            ";
        }
        echo "</tr>";

    }
}

?>