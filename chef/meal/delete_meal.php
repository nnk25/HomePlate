<?php
    require_once '../../includes/Database.php';

    $db = new Database();

    if(!isset($_GET['id'])){
        die("No meal to delete");
    }

    $mealId = (int)$_GET['id'];

    try{
        $db->runQuery("DELETE FROM meals WHERE id = ?", [$mealId]);
        header('Location: ../meal_management.php');
    }catch(Exception $e){
        throw new Exception("Error deleting meal: " . $e->getMessage());
    }

?>