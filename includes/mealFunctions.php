<?php

    require_once __DIR__.'/../config.php';

    class Meal{
        private $conn;
        public function __construct($db){
            $this->conn = $db;
        }

        function createMeal(array $arr){
            
            $cook_id = $arr['cook_id'] ?? '';
            $dish_name = trim($arr['dishName'] ?? '');
            $description = trim($arr['description'] ?? '');
            $prepare_time = $arr['preparationTime'] ?? '';
            $category = trim($arr['category'] ?? '');
            $price = $arr['basePrice'] ?? '';
            $images = $arr['photos'] ?? [];
            $daily_limit = $arr['dailyLimit'] ?? '';
            $available_days = $arr['availableDays'] ?? [];

            //validation
            if($dish_name === ''){
                throw new Error ('dish name required');
            }
            if($description ===''){
                throw new Error ('description required');
            }
            if($prepare_time !== null && $prepare_time !== '' && !is_numeric($prepare_time)){
                throw new Error ('invalid prepare time');
            }
            if($daily_limit !== null && $daily_limit !== '' && !is_numeric($daily_limit)){
                throw new Error ('invalid daily limit');
            }
            
            if($category !== ''){
                $sql = "SELECT id FROM categories WHERE id = :category";
                $result = $this->conn->runQuery($sql, [':category' => $category]);
                print_r($result);
                if(!$result['success'] || !$result['rowCount']){
                    return ['success' => false, 'error' => 'invalid category'];
                }
                $category_id = $result['data'][0]['id'];
            }

            try{
                $this->conn->beginTransaction();

                $sql = "INSERT INTO meals (cook_id, category_id, name, description, price, prep_time, daily_limit) VALUES (:cook_id, :category_id, :name, :description, :price, :prep_time, :daily_limit)";
                $param = [
                    ':cook_id' => $cook_id,
                    ':category_id' => $category_id, 
                    ':name' => $dish_name,
                    ':description' => $description,
                    ':price' => $price,
                    ':prep_time' => $prepare_time,
                    ':daily_limit' => $daily_limit,
                ];
                var_dump($param);

                $this->conn->runQuery($sql, $param);
                $meal_id = $this->conn->lastInsertId();
                var_dump($meal_id);

                // set meal availability
                $this->setMealAvailability($meal_id, $available_days);

                foreach($images as $image){
                    $dbPath = $this->createImagePath($meal_id, $image);
                    if($dbPath !== null){
                        $sql = "INSERT INTO meal_images (meal_id, image_url) VALUES (:meal_id, :image_url)";
                        $param = [
                            ':meal_id' => $meal_id,
                            ':image_url' => $dbPath,
                        ];
                        $this->conn->runQuery($sql, $param);
                    }
                }

                $this->conn->commit();
                return ['success' => true, 'meal_id' => $meal_id];
            } catch (Throwable $e) {
                try {$this->conn->rollBack(); } catch (Throwable $_) {}
                return ['success' => false, 'error' => $e->getMessage()];
            }

        }

        function delete_meal($meal_id){
            $sql = "DELETE FROM meals WHERE id = :meal_id";
            $param = [
                ':meal_id' => $meal_id,
            ];

            return $this->conn->runQuery($sql, $param);
        }

        function getMealById($meal_id){
            $sql = "SELECT * FROM meals WHERE id = :meal_id";
            $param = [
                ':meal_id' => $meal_id,
            ];

            return $this->conn->runQuery($sql, $param);
        }

        function setMealAvailability($meal_id, array $available_days){
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $available = [];

            for($i = 0; $i < count($days); $i++){
                $is_available = in_array($days[$i], $available_days) ? 1 : 0;
                $available[$i] = (int)$is_available;
            }

            $available_string = implode($available); 

            $check = $this->conn->runQuery("SELECT meal_id FROM meal_availability WHERE meal_id = :meal_id", [':meal_id' => $meal_id]);
            if(empty($check['success']) || empty($check['rowCount'])){
                $sql = "INSERT INTO meal_availability (meal_id, availableDays) VALUES (:meal_id, :availableDays)";
                $param = [
                    ':meal_id' => $meal_id,
                    ':availableDays' => $available_string,
                ];
                return $this->conn->runQuery($sql, $param);
            }else{
                $sql = "UPDATE meal_availability SET availableDays = :availableDays WHERE meal_id = :meal_id";
                $param = [
                    ':availableDays' => $available_string,
                    ':meal_id' => $meal_id,
                ];
                return $this->conn->runQuery($sql, $param);
            }
        }

        function getMealCategories(){
            $sql = "SELECT id, name FROM categories ORDER BY name ASC";
            return $this->conn->runQuery($sql, []);
        }
        
        function editMeal($meal_id, array $arr){
            $dish_name = trim($arr['dishName'] ?? '');
            $description = trim($arr['description'] ?? '');
            $prepare_time = $arr['preparationTime'] ?? '';
            $category = trim($arr['category'] ?? '');
            $price = $arr['basePrice'] ?? '';
            $images = $arr['photos'] ?? [];
            $daily_limit = $arr['dailyLimit'] ?? '';
            $available_days = $arr['availableDays'] ?? [];

            //validation
            if($dish_name === ''){
                throw new Exception ('dish name required');
            }
            if($description ===''){
                throw new Exception ('description required');
            }
            if($prepare_time !== null && $prepare_time !== '' && !is_numeric($prepare_time)){
                throw new Exception ('invalid prepare time');
            }
            if($daily_limit !== null && $daily_limit !== '' && !is_numeric($daily_limit)){
                throw new Exception ('invalid daily limit');
            }

            $category_id = null;
            if($category !== ''){
                $sql = "SELECT id FROM categories WHERE id = :category";
                $result = $this->conn->runQuery($sql, [':category' => $category]);

                if(empty($result['success']) || empty($result['rowCount'])){
                    return ['success' => false, 'error' => 'invalid category'];
                }
                $category_id = $result['data'][0]['id'];
            }

            try{
                $this->conn->beginTransaction();

                $sql = "UPDATE meals SET category_id = :category_id, name = :name, description = :description, price = :price, prep_time = :prep_time, daily_limit = :daily_limit WHERE id = :meal_id";
                $param = [
                    ':category_id' => $category_id,
                    ':name' => $dish_name,
                    ':description' => $description,
                    ':price' => $price,
                    ':prep_time' => $prepare_time,
                    ':daily_limit' => $daily_limit,
                    ':meal_id' => $meal_id,
                ];
                var_dump($param);

                $this->conn->runQuery($sql, $param);
                $this->setMealAvailability($meal_id, $available_days);
                $this->conn->commit();
                return ['success' => true];
            } catch (Throwable $e) {
                try {$this->conn->rollBack(); } catch (Throwable $_) {}
                return ['success' => false, 'error' => $e->getMessage()];
            }

        }

        function getMealsByFilter(array $filters){
            $sql = "SELECT * FROM meals WHERE 1=1";
            $param = [];

            if(isset($filters['cook_id'])){
                $sql .= " AND cook_id = :cook_id";
                $param[':cook_id'] = $filters['cook_id'];
            }

            if(isset($filters['category_id'])){
                $sql .= " AND category_id = :category_id";
                $param[':category_id'] = $filters['category_id'];
            }

            return $this->conn->runQuery($sql, $param);
        }

        private function getNextImageFilename(int $meal_id, string $ext, string $uploadDir){
            $files = glob($uploadDir . "meal_{$meal_id}_*.*") ?: [];
            $maxSeq = 0;
            foreach($files as $f){
                if(preg_match('/meal_' . preg_quote((string)$meal_id, '/') . '_(\d+)\./', basename($f), $m)){
                    $seq = (int)$m[1];
                    if($seq > $maxSeq){
                        $maxSeq = $seq;
                    }
                }
            }
            $nextSeq = $maxSeq + 1;
            return "meal_{$meal_id}_{$nextSeq}." . $ext;
        }

        function createImagePath(?int $meal_id = null, array $file){
            if(isset($file) && $file['error'] === UPLOAD_ERR_OK){
                $uploadDir = __DIR__ . '/../uploads/meal_images/';
                $webDir = 'uploads/meal_images/';
                if(!is_dir($uploadDir)){
                    mkdir($uploadDir, 0777, true);
                }

                $fileTmpPath = $file['tmp_name'];
                $fileName = basename($file['name']);
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $allowedExtensions = ['jpg', 'jpeg', 'png'];

                if(!in_array($fileExtension, $allowedExtensions, true)){
                    throw new Exception('Invalid image file type.');
                }

                if($meal_id !== null){
                    $newFilePath = $this->getNextImageFilename($meal_id, $fileExtension, $uploadDir);
                } else {
                    $newFilePath = uniqid('meal_', true) . '.' . $fileExtension;
                }

                $destPath = $uploadDir . $newFilePath;

                if(move_uploaded_file($fileTmpPath, $destPath)){
                    return $webDir . $newFilePath;
                }else{
                    throw new Exception('Error moving uploaded file.');
                }
            }
            return null;
        }

        function deleteMeal($meal_id){
            try{
                $this->conn->beginTransaction();

                $sql = "DELETE FROM meals WHERE id = :meal_id";
                $param = [
                    ':meal_id' => $meal_id,
                ];
                $this->conn->runQuery($sql, $param);

                $sql = "DELETE FROM meal_images WHERE meal_id = :meal_id";
                $param = [
                    ':meal_id' => $meal_id,
                ];
                $this->conn->runQuery($sql, $param);

                $sql = "DELETE FROM meal_availability WHERE meal_id = :meal_id";
                $param = [
                    ':meal_id' => $meal_id,
                ];
                $this->conn->runQuery($sql, $param);
                $this->conn->commit();
            } catch (Exception $e) {
                $this->conn->rollBack();
                throw $e;
            }
        }

        function getAvailabilityByMealId($meal_id){
            $sql = "SELECT availableDays FROM meal_availability WHERE meal_id = :meal_id";
            $param = [
                ':meal_id' => $meal_id,
            ];

            return $this->conn->runQuery($sql, $param);
        }

        function getMealImagesByMealId($meal_id){
            $sql = "SELECT image_url FROM meal_images WHERE meal_id = :meal_id";
            $param = [
                ':meal_id' => $meal_id,
            ];

            return $this->conn->runQuery($sql, $param);
        }

    }

?>