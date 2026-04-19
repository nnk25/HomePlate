<?php
    require_once 'Database.php';
    require_once 'File.php';
    $file = new File();

    class Meal {
        private $conn = null;

        public function __construct() {
            $this->conn = new Database();
        }

        /**
         * Admin-friendly meals query with optional filters and pagination.
         *
         * @param array $filters Supported keys: q, category_id, is_active, is_featured
         * @param int $limit
         * @param int $offset
         */
        public function getMeals(array $filters = [], int $limit = 0, int $offset = 0) {
            $sql = "SELECT * FROM meals WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (name LIKE ? OR description LIKE ?)";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
            }

            if (isset($filters['category_id']) && $filters['category_id'] !== '' && $filters['category_id'] !== null) {
                $sql .= " AND category_id = ?";
                $params[] = (int) $filters['category_id'];
            }

            if (isset($filters['is_active']) && ($filters['is_active'] === '0' || $filters['is_active'] === '1' || is_numeric($filters['is_active']))) {
                $sql .= " AND is_active = ?";
                $params[] = (int) $filters['is_active'];
            }

            if (isset($filters['is_featured']) && ($filters['is_featured'] === '0' || $filters['is_featured'] === '1' || is_numeric($filters['is_featured']))) {
                $sql .= " AND is_featured = ?";
                $params[] = (int) $filters['is_featured'];
            }

            $sql .= " ORDER BY id DESC";

            $limit = (int) $limit;
            $offset = (int) $offset;
            if ($limit > 0) {
                $sql .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
            }

            return $this->conn->runQuery($sql, $params);
        }

        public function countMeals(array $filters = []): int {
            $sql = "SELECT COUNT(*) AS c FROM meals WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (name LIKE ? OR description LIKE ?)";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
            }
            if (isset($filters['category_id']) && $filters['category_id'] !== '' && $filters['category_id'] !== null) {
                $sql .= " AND category_id = ?";
                $params[] = (int) $filters['category_id'];
            }
            if (isset($filters['is_active']) && ($filters['is_active'] === '0' || $filters['is_active'] === '1' || is_numeric($filters['is_active']))) {
                $sql .= " AND is_active = ?";
                $params[] = (int) $filters['is_active'];
            }
            if (isset($filters['is_featured']) && ($filters['is_featured'] === '0' || $filters['is_featured'] === '1' || is_numeric($filters['is_featured']))) {
                $sql .= " AND is_featured = ?";
                $params[] = (int) $filters['is_featured'];
            }

            if(isset($filters["cook_id"])) {
                $sql .= " AND cook_id = ?";
                $params[] = (int) $filters["cook_id"];
            }

            $r = $this->conn->runQuery($sql, $params);
            if (!($r['success'] ?? false) || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
        }

        public function getMealById($id) {
            try {
                $result = $this->conn->runQuery("SELECT * FROM meals WHERE id = ?", [$id]);
                return $result;
            } catch(Exception $e) {
                throw new Exception("Error selecting meals: " . $e->getMessage());
            }
        }

        public function getFeaturedMeals() {
            $result = $this->conn->runQuery("SELECT * FROM meals WHERE is_featured = 1 AND (featured_until IS NULL OR featured_until > NOW())", []);
            return $result;
        }

        public function getMealsByFilter($filters) {
            $query = "SELECT * FROM meals WHERE 1=1";
            $params = [];

            if(!empty($filters['search'])) {
                $query .= " AND (name LIKE ? OR description LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            if(!empty($filters['available'])) {
                $pattern = '';
                for ($i = 1; $i <= 7; $i++) {
                    $pattern .= intval($filters['available']) == $i ? '1' : '_';
                }
                echo $pattern;
                $query .= " AND available_days LIKE $pattern";
            }

            if (!empty($filters['is_active'])) {
                $query .= " AND is_active = ?";
                $params[] = $filters['is_active'];
            }
            if (!empty($filters['max_price'])) {
                $query .= " AND price <= ?";
                $params[] = $filters['max_price'];
            }

            if (!empty($filters['min_price'])) {
                $query .= " AND price >= ?";
                $params[] = $filters['min_price'];
            }

            if (!empty($filters['category_id'])) {
                $query .= " AND category_id = ?";
                $params[] = $filters['category_id'];
            }

            if (!empty($filters['cook_id'])) {
                $query .= " AND cook_id = ?";
                $params[] = $filters['cook_id'];
            }

            if(!empty($filters['min_rating'])) {
                $query .= " AND rating_average >= ?";
                $params[] = $filters['min_rating'];
            }

            if(!empty($filters['max_prep_time'])) {
                $query .= " AND prep_time <= ?";
                $params[] = $filters['max_prep_time'];
            }

            if (!empty($filters['sortBy'])) {
                if ($filters['sortBy'] == 'price_asc') {
                    $query .= " ORDER BY price ASC";
                } elseif ($filters['sortBy'] == 'price_desc') {
                    $query .= " ORDER BY price DESC";
                } elseif ($filters['sortBy'] == 'popularity') {
                    $query .= " ORDER BY total_orders DESC";
                } elseif($filters['sortBy'] == 'newest') {
                    $query .= " ORDER BY created_at DESC";
                }
            }

            if(!empty($filters["limit"])) {
                $query .= " LIMIT ".$filters["limit"];
            }
            $result = $this->conn->runQuery($query, $params);
            return $result;
        }

        public function getMealsByCategory($categoryId) {
            $result = $this->conn->runQuery("SELECT * FROM meals WHERE category_id = ?", [$categoryId]);
            return $result;
        }

        public function getAvailabilityByMealId($mealId) {
            $result = $this->conn->runQuery("SELECT available_days FROM meals WHERE id = ?", [$mealId]);
            return $result;
        }

        public function createMeal($mealData) {
            try {
                $this->conn->runQuery("INSERT INTO meals (cook_id, category_id, name, description, price, prep_start_time, daily_limit, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)", [$mealData['cook_id'], $mealData['category_id'], $mealData['name'], $mealData['description'], $mealData['price'], $mealData['prep_time'], $mealData['daily_limit'], $mealData['is_active'] ?? 1]);
            } catch(Exception $e) {
                throw new Exception("Error creating meal: " . $e->getMessage());
            }
        }

        public function updateMeal($id, $mealData) {
            try {
                $this->conn->runQuery("UPDATE meals SET cook_id = ?, category_id = ?, name = ?, description = ?, price = ?, prep_start_time = ?, daily_limit = ? WHERE id = ?", [$mealData['cook_id'], $mealData['category_id'], $mealData['name'], $mealData['description'], $mealData['price'], $mealData['prep_time'], $mealData['daily_limit'], $id]);
            } catch(Exception $e) {
                throw new Exception("Error updating meal: " . $e->getMessage());
            }
        }

        public function updateMealName($id, $mealName) {
            try {
                $this->conn->runQuery("UPDATE meals SET name = ? WHERE id = ?", [$mealName, $id]);
            } catch(Exception $e) {
                throw new Exception("Error updating meal name: " . $e->getMessage());
            }
        }

        public function updateMealDescription($id, $mealDescription) {
            try {
                $this->conn->runQuery("UPDATE meals SET description = ? WHERE id = ?", [$mealDescription, $id]);
            }catch(Exception $e) {
                throw new Exception("Error updating meal description: " . $e->getMessage());
            }
        }

        public function updateMealPrice($id, $mealPrice) {
            try {
                $this->conn->runQuery("UPDATE meals SET price =? WHERE id = ?", [$mealPrice, $id]);
            }catch(Exception $e) {
                throw new Exception("Error updating meal price: " . $e->getMessage());
            }
        }

        public function updateMealDailyLimit($id, $mealDailyLimit) {
            try {
                $this->conn->runQuery("UPDATE meals SET daily_limit = ? WHERE id = ?", [$mealDailyLimit, $id]);
            }catch(Exception $e) {
                throw new Exception("Error updating meal daily limit: " . $e->getMessage());
            }
        }

        public function updateMealPrepareStartTime($id, $mealPrepareStartTime) {
            try{
                $this->conn->runQuery("UPDATE meals SET prep_start_time = ? WHERE id = ?", [$mealPrepareStartTime, $id]);
            }catch(Exception $e) {
                throw new Exception("Error updating meal prepare start time: ". $e->getMessage());
            }
        }

        /**
         * Checks if a meal has any entry in the order_items table.
         */
        public function hasOrderHistory($id) {
            try {
                $result = $this->conn->runQuery("SELECT COUNT(*) as count FROM order_items WHERE meal_id = ?", [$id]);
                return isset($result['data'][0]['count']) && $result['data'][0]['count'] > 0;
            } catch (Exception $e) {
                return false;
            }
        }

        public function deleteMeal($id) {
            try {
                // 1. Check for order history - we CANNOT delete meals that have been ordered
                if ($this->hasOrderHistory($id)) {
                    throw new Exception("Cannot delete meal because it has order history. Please deactivate it instead.");
                }

                // 2. Clear from customer carts
                $this->conn->runQuery("DELETE FROM customer_cart WHERE meal_id = ?", [$id]);

                // 3. Clear meal options
                $this->conn->runQuery("DELETE FROM meal_options WHERE meal_id = ?", [$id]);

                // 4. Clear meal images (database records)
                $this->conn->runQuery("DELETE FROM meal_images WHERE meal_id = ?", [$id]);

                // 5. Finally delete the meal
                $this->conn->runQuery("DELETE FROM meals WHERE id = ?", [$id]);
                
            } catch(Exception $e) {
                throw new Exception($e->getMessage());
            }
        }

        public function setActiveStatus($id, $isActive) {
            try {
                $this->conn->runQuery("UPDATE meals SET is_active = ? WHERE id = ?", [$isActive, $id]);
            } catch(Exception $e) {
                throw new Exception("Error updating meal status: " . $e->getMessage());
            }
        }

        public function setFeaturedStatus($id, $isFeatured, $featuredUntil=null) {
            try {
                $this->conn->runQuery("UPDATE meals SET is_featured = ?, featured_until=? WHERE id = ?", [$isFeatured, $featuredUntil,  $id]);
            } catch(Exception $e) {
                throw new Exception("Error updating meal featured status: " . $e->getMessage());
            }
        }

        public function setMealAvailabilityDays($id, array $daysList) {
            try {
                // Fixed day order (Mon -> Sun)
                $allDays = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];

                // Normalize incoming list: lowercase and trim
                $normalized = array_map(function($d){
                    return trim(strtolower($d));
                }, $daysList);

                // Remove duplicates for efficiency
                $normalized = array_values(array_unique($normalized));

                // Build bitstring: '1' if present, otherwise '0'
                $bitString = '';
                foreach ($allDays as $day) {
                    $bitString .= in_array($day, $normalized, true) ? '1' : '0';
                }

                // Persist as string
                $this->conn->runQuery(
                    "UPDATE meals SET available_days = ? WHERE id = ?",
                    [$bitString, $id]
                );
            } catch (Exception $e) {
                throw new Exception("Error updating meal availability days: " . $e->getMessage());
            }
        }



        public function setMaxOrders($id, $maxOrders) {
            try {
                $this->conn->runQuery("UPDATE meals SET max_orders = ? WHERE id = ?", [$maxOrders, $id]);
            } catch(Exception $e) {
                throw new Exception("Error updating meal max orders: " . $e->getMessage());
            }
        }

        public function setDailiyLimit($id, $dailyLimit) {
            try {
                $this->conn->runQuery("UPDATE meals set daily_limit = ? WHERE id = ?", [$dailyLimit, $id]);
            } catch(Exception $e) {
                throw new Exception("Error updating meal daily limit: " . $e->getMessage());
            }
        }

        public function addOrdersCount($id, $orderCount) {
            try {
                $this->conn->runQuery("UPDATE meals SET orders_count = orders_count + ? WHERE id = ?", [$orderCount, $id]);
            } catch(Exception $e) {
                throw new Exception("Error updating meal orders count: " . $e->getMessage());
            }
        }

        // public function addMealImage($id, $imagePath, $isPrimary) {
        //     try {
        //         require_once 'File.php';
        //         $imageFile = new File();
        //             if ($imageFile->isImage($imagePath) && $imageFile->checkSize($imagePath, 2 * 1024 * 1024)) {
        //                 $imgName = "meal_".$id."_".uniqid().".".pathinfo($imagePath, PATHINFO_EXTENSION);
        //                 if($imageFile->write($imagePath, __DIR__.'/../uploads/meals/'.$imgName)) {
        //                     $this->conn->runQuery("INSERT INTO meal_images (meal_id, image_url, is_primary) VALUES (?, ?, ?)", [$id, $imgName, $isPrimary]);
        //                 } else {
        //                     throw new Exception ("Failed to upload image: " . $imagePath);
        //                                         }
        //             } else {
        //                 throw new Exception ("Invalid image file: " . $imagePath);
        //             }
        //         }
        //     catch (Exception $e) {
        //         throw new Exception("Error adding meal images: " . $e->getMessage());
        //     }
        // }

        public function getPrimaryImage($id) {
            try {
                $result = $this->conn->runQuery("SELECT * FROM meal_images WHERE meal_id = ? AND is_primary = 1 LIMIT 1", [$id]);
                return $result;
            } catch(Exception $e) {
                throw new Exception("Error retrieving primary meal image: " . $e->getMessage());
            }
        }

        public function getMealCategories() {
            try {
                $result = $this->conn->runQuery("SELECT * FROM categories", []);
                return $result;
            } catch(Exception $e) {
                throw new Exception("Error fetching meal categories: " . $e->getMessage());
            }
        }

        public function getCategoryByCategoryId($categoryId){
            try{
                $result = $this->conn->runQuery("SELECT name FROM categories WHERE id = ?", [$categoryId]);
                return $result['data'][0]['name'];
            }catch(Exception $e){
                throw new Exception("Error getting category by id: " . $e->getMessage());
            }
        }
        
        public function getAvailableDays(string $bitString): array {
            // Ensure bitstring is exactly 7 chars (Mon–Sun)
            $bitString = str_pad(substr($bitString, 0, 7), 7, '0');

            $allDays = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
            $availableDays = [];

            // Loop through bits and map to days
            for ($i = 0; $i < 7; $i++) {
                if ($bitString[$i] === '1') {
                    $availableDays[] = $allDays[$i];
                }
            }

            return $availableDays;
        }

        public function setMealActive($mealId, $isActive) {
            try {
                // Ensure $isActive is either 1 (active) or 0 (inactive)
                $isActive = (int)($isActive ? 1 : 0);

                $this->conn->runQuery(
                    "UPDATE meals SET is_active = ? WHERE id = ?",
                    [$isActive, $mealId]
                );

                return true;
            } catch (Exception $e) {
                throw new Exception("Error setting meal active status: " . $e->getMessage());
            }
        }

        public function setAllMealsInactiveForCook($cookId) {
            try {
                $this->conn->runQuery(
                    "UPDATE meals SET is_active = 0 WHERE cook_id = ?",
                    [(int) $cookId]
                );
                return true;
            } catch (Exception $e) {
                throw new Exception("Error deactivating meals for cook: " . $e->getMessage());
            }
        }

        public function addMealImages($mealId, $photoData) { 
            try {
                // ensure File class is available (if not already required earlier)
                if (!class_exists('File')) {
                    require_once __DIR__ . '/File.php'; // adjust path if needed
                }
                $fileHandler = new File();

                // Target upload directory (absolute path)
                $uploadDir = __DIR__ . '/../uploads/meal_images/';

                // Create folder if not exists
                if (!is_dir($uploadDir)) {
                    if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
                        throw new Exception("Failed to create upload directory: {$uploadDir}");
                    }
                }

                // Normalize single-file upload (when $_FILES structure is not multi)
                if (!is_array($photoData['name'])) {
                    // turn into array of one element for uniform handling
                    $photoData = [
                        'name'     => [$photoData['name']],
                        'type'     => [$photoData['type']],
                        'tmp_name' => [$photoData['tmp_name']],
                        'error'    => [$photoData['error']],
                        'size'     => [$photoData['size']],
                    ];
                }

                $fileCount = count($photoData['name']);
                for ($i = 0; $i < $fileCount; $i++) {
                    // Skip empty entries
                    if (empty($photoData['tmp_name'][$i])) {
                        continue;
                    }

                    // Check upload errors
                    if ($photoData['error'][$i] !== UPLOAD_ERR_OK) {
                        // Skip this file but continue with others, or throw if you prefer:
                        throw new Exception("Upload error for file: " . $photoData['name'][$i]);
                    }

                    // Sanitize original name and prepare extension
                    $originalName = basename($photoData['name'][$i]);
                    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                    $extension = $extension ? '.' . strtolower($extension) : '';

                    // Build unique filename
                    $newFileName = uniqid('meal_', true) . $extension;
                    $fullPath = $uploadDir . $newFileName;

                    // Read temp file content
                    $tmpPath = $photoData['tmp_name'][$i];
                    $content = file_get_contents($tmpPath);
                    if ($content === false) {
                        throw new Exception("Failed to read uploaded file: {$originalName}");
                    }

                    // Write using your File::write() helper
                    $writeResult = $fileHandler->write($fullPath, $content);
                    if ($writeResult === false) {
                        throw new Exception("Failed to write file to: {$fullPath}");
                    }

                    // Build relative path for DB (use the path format you use in project)
                    $relativePath =  $newFileName;

                    // First successfully processed image -> primary
                    $isPrimary = ($i === 0) ? 1 : 0;

                    // Persist record
                    $this->conn->runQuery(
                        "INSERT INTO meal_images (meal_id, image_url, is_primary) VALUES (?, ?, ?)",
                        [$mealId, $relativePath, $isPrimary]
                    );
                }

                return true;
            } catch (Exception $e) {
                throw new Exception("Error adding meal images: " . $e->getMessage());
            }
        }

        public function getMealImageByMealId($mealId){
            $result = $this->conn->runQuery("SELECT image FROM meals WHERE id = ?", [$mealId]);

            $imageUrl = null;

            if (!empty($result['data']) && isset($result['data'][0]['image'])) {
                $imageUrl = $result['data'][0]['image'];
            }

            if ($imageUrl) {
                return $imageUrl;
            }
            
        }



        public function getMealImages($id) {
            try {
                $result = $this->conn->runQuery("SELECT * FROM meal_images WHERE meal_id = ?", [$id]);
                return $result;
            } catch(Exception $e) {
                throw new Exception("Error retrieving meal images: " . $e->getMessage());
            }
        }

        public function addMealImage($mealId, $photo) {
            try {
                require_once 'File.php';
                $fileHandler = new File();

                // Target upload directory (absolute path)
                $uploadDir = __DIR__ . '/../uploads/meal_images/';

                // Create folder if not exists
                if (!is_dir($uploadDir)) {
                    if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
                        throw new Exception("Failed to create upload directory: {$uploadDir}");
                    }
                }

                // Check upload errors
                if ($photo['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception("Upload error for file: " . $photo['name']);
                }

                // Sanitize original name and prepare extension
                $originalName = basename($photo['name']);
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                $extension = $extension ? '.' . strtolower($extension) : '';

                // Build unique filename
                $newFileName = uniqid('meal_', true) . $extension;
                $fullPath = $uploadDir . $newFileName;

                // Read temp file content
                $tmpPath = $photo['tmp_name'];
                $content = file_get_contents($tmpPath);
                if ($content === false) {
                    throw new Exception("Failed to read uploaded file: {$originalName}");
                }

                // Write using your File::write() helper
                $writeResult = $fileHandler->write($fullPath, $content);
                if ($writeResult === false) {
                    throw new Exception("Failed to write file to: {$fullPath}");
                }

                // Build relative path for DB (use the path format you use in project)
                $relativePath =  $newFileName;

                // Persist record
                $this->conn->runQuery(
                    "UPDATE meals SET image = ? WHERE id = ?",
                    [$relativePath, $mealId]
                );
                $this->conn->runQuery(
                    "INSERT INTO meal_images (meal_id, image_url, is_primary) VALUES (?, ?, ?)",
                    [$mealId, $relativePath, 0]
                );

                return true;
            } catch (Exception $e) {
                throw new Exception("Error adding meal image: " . $e->getMessage());
            }
        }

        public function updateMealImage($meal_id, $photo) {
            try {
                require_once 'File.php';
                $fileHandler = new File();

                // Target upload directory (absolute path)
                $uploadDir = __DIR__ . '/../uploads/meal_images/';

                // Create folder if not exists
                if (!is_dir($uploadDir)) {
                    if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
                        throw new Exception("Failed to create upload directory: {$uploadDir}");
                    }
                }

                // Check upload errors
                if ($photo['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception("Upload error for file: " . $photo['name']);
                }

                // Sanitize original name and prepare extension
                $originalName = basename($photo['name']);
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                $extension = $extension ? '.' . strtolower($extension) : '';

                // Build unique filename
                $newFileName = uniqid('meal_', true) . $extension;
                $fullPath = $uploadDir . $newFileName;

                // Read temp file content
                $tmpPath = $photo['tmp_name'];
                $content = file_get_contents($tmpPath);
                if ($content === false) {
                    throw new Exception("Failed to read uploaded file: {$originalName}");
                }

                // Write using your File::write() helper
                $writeResult = $fileHandler->write($fullPath, $content);
                if ($writeResult === false) {
                    throw new Exception("Failed to write file to: {$fullPath}");
                }

                // Build relative path for DB (use the path format you use in project)
                $relativePath =  $newFileName;

                // Persist record
                $this->conn->runQuery(
                    "UPDATE meal_images SET image_url = ? WHERE meal_id = ?",
                    [$relativePath, $meal_id]
                );

                return true;
            } catch (Exception $e) {
                throw new Exception("Error adding meal image: " . $e->getMessage());
            }
        }
        

    }

    class MealOption {
        private $conn = null;

        public function __construct() {
            $this->conn = new Database();
        }

        public function getOptionsByMealId($mealId) {
            $result = $this->conn->runQuery("SELECT * FROM meal_options WHERE meal_id = ?", [$mealId]);
            return $result;
        }

        public function addOption($mealId, $optionData) {
            $optionData["isCurrencyAdjustment"] = isset($optionData["isCurrencyAdjustment"]) ? $optionData["isCurrencyAdjustment"] : 0;
            $optionData["isMultiValued"] = isset($optionData["isMultiValued"]) ? $optionData["isMultiValued"] : 0;
            try {
                $this->conn->runQuery("INSERT INTO meal_options (meal_id, option_group_name, option_label, option_value, is_currency_adjustment, is_multi_valued) VALUES (?, ?, ?, ?, ?, ?)", [$mealId, ...$optionData]);
            } catch(Exception $e) {
                throw new Exception("Error adding meal option: " . $e->getMessage());
            }
        }

        public function deleteOptionsByMealId($mealId) {
            try {
                $this->conn->runQuery("DELETE FROM meal_options WHERE meal_id = ?", [$mealId]);
            } catch(Exception $e) {
                throw new Exception("Error deleting meal options: " . $e->getMessage());
            }
        }

        public function updateOption($optionId, $optionData) {
            $allowedFields = [
                'optionGroupName',
                'optionLabel',
                'optionValue',
                'isCurrencyAdjustment',
                'isMultiValued'
            ];
        
            if (!isset($optionData["isCurrencyAdjustment"])) {
                $optionData["isCurrencyAdjustment"] = 0;
            }
            if (!isset($optionData["isMultiValued"])) {
                $optionData["isMultiValued"] = 0;
            }
        
            $fieldMap = [
                'optionGroupName' => 'option_group_name',
                'optionLabel' => 'option_label',
                'optionValue' => 'option_value',
                'isCurrencyAdjustment' => 'is_currency_adjustment',
                'isMultiValued' => 'is_multi_valued'
            ];
        
            $setParts = [];
            $values = [];
        
            foreach ($optionData as $key => $value) {
                if (array_key_exists($key, $fieldMap)) {
                    $setParts[] = "{$fieldMap[$key]} = ?";
                    $values[] = $value;
                }
            }
        
            if (empty($setParts)) {
                throw new Exception("No valid fields provided to update.");
            }
        
            $values[] = $optionId;
        
            // Build query
            $sql = "UPDATE meal_options SET " . implode(", ", $setParts) . " WHERE id = ?";
        
            try {
                $this->conn->runQuery($sql, $values);
            } catch (Exception $e) {
                throw new Exception("Error updating meal option: " . $e->getMessage());
            }
        }

    }

    