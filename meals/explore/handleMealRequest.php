<?php
    require_once '../../includes/Auth.php';
    if($_SERVER["REQUEST_METHOD"] != "POST") {
        exit;
    }
    if(!isset($_SESSION)) session_start();
    if(isset($_POST["get_meals"])) {
        require_once '../../includes/Meal.php';
        $mealObj = new Meal();
        $mealOptionsObj = new MealOption();
        if(isset($_POST["meal_id"])) {
            $mealId = $_POST["meal_id"];
            $mealData = $mealObj->getMealById($mealId);
            $mealOptionsData = $mealOptionsObj->getOptionsByMealId($mealId);
            if(!$mealData["success"]) {
                echo json_encode(["success" => false, "message" => "Error fetching meal details."]);
                exit;
            }
            if(!$mealOptionsData["success"]) {
                echo json_encode(["success" => false, "message" => "Error fetching meal options."]);
                exit;
            }
            $meal = $mealData["data"][0];
            $meal["options"] = $mealOptionsData["data"];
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
    if(isset($_POST["add_to_cart"])) {
        require_once '../../includes/Users/Customer.php';
        $customerCartObj = new CustomerCart();
        $customerId = $_SESSION["user_id"];
        $mealId = $_POST['meal_id'];
        $deliverDate  = isset($_POST['deliver_date']) && trim((string) $_POST['deliver_date']) !== '' ? trim($_POST['deliver_date']) : null;
        $deliverTime  = isset($_POST['deliver_time']) && trim((string) $_POST['deliver_time']) !== '' ? trim($_POST['deliver_time']) : null;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

        try {
            $cart = $customerCartObj->getCart($customerId);
            // if($cart["success"]) {
            //     foreach($cart["data"] as $item) {
            //         if($item["meal_id"] == $mealId) {
            //             echo json_encode(["success" => false, "message" => "Meal is already in the cart."]);
            //             exit;
            //         }
            //     }
            // }
            $customerCartObj->addToCart($customerId, $mealId, $quantity, $deliverDate, $deliverTime);
            echo json_encode(["success" => true, "message" => "Meal added to cart successfully."]);
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Error adding meal to cart: " . $e->getMessage()]);
        }
        exit;
    }

    if(isset($_POST["remove_from_cart"])) {
        require_once '../../includes/Users/Customer.php';
        $customerCartObj = new CustomerCart();
        $cartItemId = $_POST['cart_item_id'];

        try {
            $customerCartObj->removeFromCart($_SESSION["user_id"], $cartItemId);
            echo json_encode(["success" => true, "message" => "Meal removed from cart successfully."]);
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Error removing meal from cart: " . $e->getMessage()]);
        }
        exit;
    }