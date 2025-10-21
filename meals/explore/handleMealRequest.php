<?php

    if(isset($_POST["get_meals"])) {
        require_once '../../includes/Meal.php';
        $mealObj = new Meal();

        if(isset($_POST["meal_id"])) {
            $mealId = $_POST["meal_id"];
            $mealData = $mealObj->getMealById($mealId);
            print_r($mealData);
            if(!$mealData["success"]) {
                echo json_encode(["success" => false, "message" => "Error fetching meal details."]);
                exit;
            }
            $meal = $mealData["data"][0];

            $mealImagesData = $mealObj->getMealImages($mealId);
            $mealImages = [];
            if($mealImagesData["success"]) {
                foreach($mealImagesData["data"] as $img) {
                    $mealImages[] = $img["image_url"];
                }
            }

            $meal["images"] = $mealImages;

            echo json_encode(["success" => true, "data" => $meal]);
            exit;
        } else {
            $filters = ["is_active" => 1];

            if(isset($_POST["max_price"])) {
                $filters["max_price"] = floatval($_POST["max_price"]);
            }
            if(isset($_POST["category_id"])) {
                $filters["category_id"] = intval($_POST["category_id"]);
            }
            if(isset($_POST["sortBy"])) {
                $filters["sortBy"] = $_POST["sortBy"];
            }

            $mealsData = $mealObj->getMealsByFilter($filters);
            if(!$mealsData["success"]) {
                echo json_encode(["success" => false, "message" => "Error fetching meals."]);
                exit;
            }

            echo json_encode(["success" => true, "data" => $mealsData["data"]]);
            exit;
        }
    }