<?php
    session_start();
    require_once '../../includes/Database.php';
    require_once '../../includes/Meal.php';

    $db = new Database();
    $mealObj = new Meal($db);
    $mealCategories = $mealObj->getMealCategories();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $mealData = [
            'cook_id' => $_SESSION['user_id'],
            'name' => trim($_POST['meal-name']),
            'description' => trim($_POST['meal-description']),
            'price' => floatval($_POST['meal-price']),
            'category_id' => intval($_POST['meal-category']),
            'available_days' => isset($_POST['available_days']) ? $_POST['available_days'] : [],
            // 'daily_limit' => intval($_POST['meal-daily-limit']) ?? null,
            'image' => $_FILES['image']
        ];

        var_dump($mealData);

        try {
            $mealObj->createMeal($mealData); 
            $mealId = $db->lastInsertId();
            $mealObj->addMealImage($mealId, $mealData['image']);
            $mealObj->setMealAvailabilityDays($mealId, $mealData['available_days']); 
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }     
        
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Meal</title>
    <link rel="stylesheet" href="../../assets/css/chef/meal/add_meal.css">
</head>
<body>
    <div class="main-container">
        <form action="" class="add-meal-form" enctype="multipart/form-data" method="POST">
            <div class="column">
                <div class="meal-image input-section">
                    <label class="file-upload">
                        <input id="image-input" class="file-input" type="file" name="image" accept="image/*" hidden>
                        <span id="file-upload-placeholder" class="file-upload-placeholder">Click to upload meal image</span>
                        <img id="preview" class="preview" hidden>
                    </label>
                </div>
                <div class="meal-name input-section">
                    <label for="name">Meal name</label>
                    <input type="text" name="meal-name" id="name" placeholder="Meal name" required>
                </div>
                <div class="meal-description input-section">
                    <label for="description">Description</label>
                    <textarea name="meal-description" id="description" placeholder="Describe your meal" required></textarea>
                </div>
                <div class="meal-price input-section">
                    <label for="price">Price</label>
                    <input type="text" name="meal-price" id="price" placeholder="Rs. " required>
                </div>
            </div>
            <div class="column">
                <div class="meal-category input-section">
                    <label for="category">Category</label>
                    <select class="dropdown" name="meal-category" id="category">
                        <option value=""><span class="dropdown-placeholder">Select Category</span></option>
                        <?php
                            foreach($mealCategories['data'] as $category) {
                                $category_id = htmlspecialchars($category['id'] ?? '');
                                $category_name = htmlspecialchars($category['name'] ?? '');
                                echo "<option value=\"$category_id\">$category_name</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="available-days input-section">
                    <label class="form-label" for="availableDays">Available Days *</label>
                    <div class="days-grid">
                        <label class="day-checkbox" for="monday">
                            <input class="check-box" type="checkbox" name="available_days[]" value="Monday">
                            <span class="day-label">Monday</span>
                        </label>
                        <label class="day-checkbox" for="tuesday">
                            <input class="check-box" type="checkbox" name="available_days[]" value="Tuesday">
                            <span class="day-label">Tuesday</span>
                        </label>
                        <label class="day-checkbox" for="wednesday">
                            <input class="check-box" type="checkbox" name="available_days[]" value="Wednesday">
                            <span class="day-label">Wednesday</span>
                        </label>
                        <label class="day-checkbox" for="thursday">
                            <input class="check-box" type="checkbox" name="available_days[]" value="Thursday">
                            <span class="day-label">Thursday</span>
                        </label>
                        <label class="day-checkbox" for="friday">
                            <input class="check-box" type="checkbox" name="available_days[]" value="Friday">
                            <span class="day-label">Friday</span>
                        </label>
                        <label class="day-checkbox" for="saturday">
                            <input class="check-box" type="checkbox" name="available_days[]" value="Saturday">
                            <span class="day-label">Saturday</span>
                        </label>
                        <label class="day-checkbox" for="sunday">
                            <input class="check-box" type="checkbox" name="available_days[]" value="Sunday">
                            <span class="day-label">Sunday</span>
                        </label>
                    </div>
                </div>
                <!-- <div class="daily-limit input-section">
                    <label for="daily-limit">Daily Limit</label>
                    <input type="text" id="daily-limit" name="meal-daily-limit">
                </div> -->
                <div class="submit-meal input-section">
                    <button type="submit" class="button">Add Meal</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>


<script>
  const input = document.getElementById("image-input");
  const preview = document.getElementById("preview");
  const placeholder = document.getElementById("file-upload-placeholder");

  input.addEventListener("change", function () {
    const file = this.files[0];

    if (file) {
      const reader = new FileReader();

      reader.onload = function (e) {
        preview.src = e.target.result;
        preview.hidden = false;
        placeholder.style.display = "none";
      };

      reader.readAsDataURL(file);
    }
  });
</script>