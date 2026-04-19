    <?php

    require_once __DIR__ . '/../Database.php';
    class Chef {
        private $conn;
        
        /**
         * @param Database|null $dbConnection Optional injected DB connection
         */
        public function __construct($dbConnection = null) {
            $this->conn = $dbConnection ?: new Database();
        }

        public function getChefs() {
            $result = $this->conn->runQuery("SELECT * FROM cook_profiles", []);
            return $result;
        }

        

        public function getChefById($id) {
            $result = $this->conn->runQuery("SELECT * FROM cook_profiles INNER JOIN users ON cook_profiles.user_id = users.id WHERE users.id = ?", [$id]);
            return $result;
        }

        public function createChef($userId, $kitchenName) {
            $result = $this->conn->runQuery("INSERT INTO cook_profiles (user_id, business_name) VALUES (?, ?)", [$userId, $kitchenName]);
            return $result; 
        }

        public function createProfile($userId, $kitchenName, $firstName, $lastName, $profileImage_path, $bio, $specialties, $experience_years, $kitchen_address){
            $result = $this->conn->runQuery("INSERT INTO cook_profiles (user_id, business_name, first_name, last_name, profile_image, bio, specialties, experience_years, kitchen_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", 
            [$userId, $kitchenName, $firstName, $lastName, $profileImage_path, $bio, $specialties, $experience_years, $kitchen_address]);
        }

        public function getChefNetEarnings($cook_id, $fromDate, $toDate){
            $result = $this->conn->runQuery("SELECT SUM(net_earnings) as total_earnings FROM cook_earnings WHERE cook_id = ? AND created_at BETWEEN ? AND ?", [$cook_id, $fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            return $result;
        }

        public function getSoldOrdersCount($cook_id, $fromDate, $toDate) {
            $result = $this->conn->runQuery("SELECT COUNT(*) as sold_orders FROM cook_earnings WHERE cook_id = ? AND created_at BETWEEN ? AND ?", [$cook_id, $fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            return $result;
        }

        public function getCancelledOrdersCount($cook_id, $fromDate, $toDate) {
            $result = $this->conn->runQuery("SELECT COUNT(*) as cancelled_orders FROM orders WHERE cook_id = ? AND order_status = 'cancelled' AND created_at BETWEEN ? AND ?", [$cook_id, $fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            return $result;
        }

        public function getCancelledOrdersLostEarnings($cook_id, $fromDate, $toDate) {
            $result = $this->conn->runQuery("SELECT SUM(subtotal) as lost_earnings FROM orders WHERE cook_id = ? AND order_status = 'cancelled' AND created_at BETWEEN ? AND ?", [$cook_id, $fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
            return $result;
        }

        public function getAllChefs() {
            try {
                $result = $this->conn->runQuery("SELECT users.*, cook_profiles.* FROM users INNER JOIN cook_profiles ON users.id = cook_profiles.user_id", []);
                return $result;
            } catch (Exception $e) {
                throw new Exception("Error fetching all chefs: " . $e->getMessage());
            }
        }

        public function getChefsByFilters(array $filters = []) {
            $sql = "SELECT * FROM cook_profiles INNER JOIN users u ON cook_profiles.user_id = users.id WHERE is_online=1";
            $params = [];
            $excludeKeys = ['sort_by'];
            foreach ($filters as $key => $value) {
                if(!in_array($key, $excludeKeys)) {
                    $sql .= " AND $key = :$key";
                    $params[":$key"] = $value;
                    
                } else {
                    if($key === 'sort_by') {
                        switch($value) {
                            case 'rating_asc':
                                $sql .= " ORDER BY rating_average ASC";
                                break;
                            case 'rating_desc':
                                $sql .= " ORDER BY rating_average DESC";
                                break;
                            case 'newest':
                                $sql .= " ORDER BY created_at DESC";
                                break;
                            case 'oldest':
                                $sql .= " ORDER BY created_at ASC";
                                break;
                        }
                    }
                }
            }
            try {
                return $this->conn->runQuery($sql, $params);
            } catch(Exception $e) {
                throw new Exception("Errot getting ratings. ". $e->getMessage());
            }
        }

        /**
         * Admin list of chefs with optional search + pagination.
         *
         * Supported filters: q
         */
        public function getAllChefsFiltered(array $filters = [], int $limit = 0, int $offset = 0): array {
            $sql = "SELECT users.*, cook_profiles.*
                FROM users
                INNER JOIN cook_profiles ON users.id = cook_profiles.user_id
                WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (
                    users.email LIKE ?
                    OR users.username LIKE ?
                    OR users.phone LIKE ?
                    OR cook_profiles.first_name LIKE ?
                    OR cook_profiles.last_name LIKE ?
                    OR cook_profiles.business_name LIKE ?
                )";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $sql .= " ORDER BY users.id DESC";
            $limit = (int) $limit;
            $offset = (int) $offset;
            if ($limit > 0) {
                $sql .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
            }

            return $this->conn->runQuery($sql, $params);
        }

        public function countAllChefs(array $filters = []): int {
            $sql = "SELECT COUNT(*) AS c
                FROM users
                INNER JOIN cook_profiles ON users.id = cook_profiles.user_id
                WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (
                    users.email LIKE ?
                    OR users.username LIKE ?
                    OR users.phone LIKE ?
                    OR cook_profiles.first_name LIKE ?
                    OR cook_profiles.last_name LIKE ?
                    OR cook_profiles.business_name LIKE ?
                )";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $r = $this->conn->runQuery($sql, $params);
            if (!($r['success'] ?? false) || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
        }

        public function updateChef($id, $chefData) {
            try {
                $this->conn->runQuery(
                    "UPDATE cook_profiles SET first_name = ?, last_name = ?, business_name = ?, bio = ?, specialties = ?, experience_years = ?, kitchen_address = ? WHERE user_id = ?",
                    [$chefData['first_name'], $chefData['last_name'], $chefData['business_name'], 
                     $chefData['bio'] ?? null, $chefData['specialties'] ?? null, 
                     $chefData['experience_years'] ?? null, $chefData['kitchen_address'] ?? null, $id]
                );
                return ['success' => true];
            } catch (Exception $e) {
                throw new Exception("Error updating chef: " . $e->getMessage());
            }
        }

        public function deleteChef($id) {
            try {
                $this->conn->runQuery("DELETE FROM cook_profiles WHERE user_id = ?", [$id]);
                include_once __DIR__ . '/User.php';
                $user = new User($this->conn);
                $user->deleteUser($id);
                return ['success' => true];
            } catch (Exception $e) {
                throw new Exception("Error deleting chef: " . $e->getMessage());
            }
        }

        public function banChef($id, $banStatus = true) {
            try {
                $this->conn->runQuery(
                    "UPDATE users SET is_banned = ? WHERE id = ?",
                    [$banStatus ? 1 : 0, $id]
                );
                return ['success' => true, 'message' => $banStatus ? 'Chef banned successfully' : 'Chef unbanned successfully'];
            } catch (Exception $e) {
                throw new Exception("Error banning/unbanning chef: " . $e->getMessage());
            }
        }

        public function approveHygiene($id) {
            try {
                $this->conn->runQuery(
                    "UPDATE cook_profiles SET hygiene_inspection_status = 'approved', hygiene_inspection_date = CURDATE() WHERE user_id = ?",
                    [$id]
                );
                return ['success' => true];
            } catch (Exception $e) {
                throw new Exception("Error approving hygiene status: " . $e->getMessage());
            }
        }

        
    
        public function addProfileImage($cook_id, $image) {
            try {
                require_once __DIR__ . '/../File.php';
                $fileHandler = new File();

                // Normalize single file upload
                if (!is_array($image['name'])) {
                    $image = [
                        'name' => [$image['name']],
                        'type' => [$image['type']],
                        'tmp_name' => [$image['tmp_name']],
                        'error' => [$image['error']],
                        'size' => [$image['size']]
                    ];
                }

                $existingImage = $this->conn->runQuery("SELECT profile_image FROM cook_profiles WHERE user_id = ?", [$cook_id]);
                $existingImageName = $existingImage['data'][0]['profile_image'] ?? null;

                // Process each file
                foreach ($image['name'] as $i => $originalName) {
                    if ($image['error'][$i] !== UPLOAD_ERR_OK) {
                        throw new Exception('Upload error for file: ' . $originalName);
                    }

                    $tempFilePath = $image['tmp_name'][$i];
                    
                    // Validate image
                    if (!$fileHandler->isImage($tempFilePath)) {
                        throw new Exception('Invalid image file: ' . $originalName);
                    }

                    // if (!$fileHandler->checkSize($tempFilePath, 2 * 1024 * 1024)) {
                    //     throw new Exception('Image too large: ' . $originalName);
                    // }

                    // Create unique filename
                    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                    $newFileName = "chef_" . $cook_id . "_" . uniqid() . "." . $ext;
                    $uploadDir = __DIR__ . '/../../uploads/chef/profile_images/';
                    
                    // Create directory if it doesn't exist
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $fullPath = $uploadDir . $newFileName;

                    // Move file
                    if (!move_uploaded_file($tempFilePath, $fullPath)) {
                        throw new Exception('Failed to move uploaded file');
                    }

                    //Delete old image if exists
                    if($existingImageName) {
                        $oldImagePath = $uploadDir . $existingImageName;
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }

                    // Update database
                    $this->conn->runQuery(
                        "UPDATE cook_profiles SET profile_image = ? WHERE user_id = ?",
                        [$newFileName, $cook_id]
                    );
                }

                return true;
            } catch (Exception $e) {
                throw new Exception('Error adding profile image: ' . $e->getMessage());
            }
        }

        public function removeProfileImage($cook_id) {
            try {
                $existingImage = $this->conn->runQuery("SELECT profile_image FROM cook_profiles WHERE user_id = ?", [$cook_id]);
                $existingImageName = $existingImage['data'][0]['profile_image'] ?? null;

                $uploadDir = __DIR__ . '/../../uploads/chef/profile_images/';
                if (!empty($existingImageName)) {
                    $oldImagePath = $uploadDir . $existingImageName;
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                $this->conn->runQuery(
                    "UPDATE cook_profiles SET profile_image = NULL WHERE user_id = ?",
                    [$cook_id]
                );

                return true;
            } catch (Exception $e) {
                throw new Exception('Error removing profile image: ' . $e->getMessage());
            }
        }

        /**
         * Saves chef cover image as cover_image_<hex>.<ext> under uploads/chef/cover_images/.
         * Removes the previous cover file when replacing.
         */
        public function addCoverImage($cook_id, $image) {
            try {
                require_once __DIR__ . '/../File.php';
                $fileHandler = new File();

                if (!is_array($image['name'])) {
                    $image = [
                        'name' => [$image['name']],
                        'type' => [$image['type']],
                        'tmp_name' => [$image['tmp_name']],
                        'error' => [$image['error']],
                        'size' => [$image['size']]
                    ];
                }

                $existing = $this->conn->runQuery("SELECT cover_image FROM cook_profiles WHERE user_id = ?", [$cook_id]);
                $existingName = $existing['data'][0]['cover_image'] ?? null;

                foreach ($image['name'] as $i => $originalName) {
                    if ($image['error'][$i] !== UPLOAD_ERR_OK) {
                        throw new Exception('Upload error for file: ' . $originalName);
                    }

                    $tempFilePath = $image['tmp_name'][$i];
                    if (!$fileHandler->isImage($tempFilePath)) {
                        throw new Exception('Invalid image file: ' . $originalName);
                    }

                    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        throw new Exception('Invalid image extension');
                    }

                    $hash = bin2hex(random_bytes(16));
                    $newFileName = 'cover_image_' . $hash . '.' . $ext;
                    $uploadDir = __DIR__ . '/../../uploads/chef/cover_images/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $fullPath = $uploadDir . $newFileName;
                    if (!move_uploaded_file($tempFilePath, $fullPath)) {
                        throw new Exception('Failed to move uploaded file');
                    }

                    if ($existingName) {
                        $oldPath = $uploadDir . $existingName;
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }

                    $this->conn->runQuery(
                        "UPDATE cook_profiles SET cover_image = ? WHERE user_id = ?",
                        [$newFileName, $cook_id]
                    );
                }

                return true;
            } catch (Exception $e) {
                throw new Exception('Error adding cover image: ' . $e->getMessage());
            }
        }

        public function removeCoverImage($cook_id) {
            try {
                $existing = $this->conn->runQuery("SELECT cover_image FROM cook_profiles WHERE user_id = ?", [$cook_id]);
                $existingName = $existing['data'][0]['cover_image'] ?? null;

                $uploadDir = __DIR__ . '/../../uploads/chef/cover_images/';
                if (!empty($existingName)) {
                    $oldPath = $uploadDir . $existingName;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $this->conn->runQuery(
                    "UPDATE cook_profiles SET cover_image = NULL WHERE user_id = ?",
                    [$cook_id]
                );

                return true;
            } catch (Exception $e) {
                throw new Exception('Error removing cover image: ' . $e->getMessage());
            }
        }


        public function setOnlineStatus($cook_id, $isOnline) {
            try {
                $this->conn->runQuery(
                    "UPDATE cook_profiles SET is_online = ? WHERE user_id = ?",
                    [$isOnline ? 1 : 0, $cook_id]
                );
                return ['success' => true, 'message' => 'Online status updated successfully'];
            } catch (Exception $e) {
                throw new Exception("Error updating online status: " . $e->getMessage());
            }
        }

        public function addHygieneReport($cook_id, $file) {
            try {
                require_once __DIR__ . '/../File.php';
                $fileHandler = new File();

                // Normalize single file upload
                if (!is_array($file['name'])) {
                    $file = [
                        'name' => [$file['name']],
                        'type' => [$file['type']],
                        'tmp_name' => [$file['tmp_name']],
                        'error' => [$file['error']],
                        'size' => [$file['size']]
                    ];
                }

                $existingFile = $this->conn->runQuery("SELECT hygiene_certificate FROM cook_profiles WHERE user_id = ?", [$cook_id]);
                $existingFileName = $existingFile['data'][0]['hygiene_certificate'] ?? null;

                // Process each file
                foreach ($file['name'] as $i => $originalName) {
                    if ($file['error'][$i] !== UPLOAD_ERR_OK) {
                        throw new Exception('Upload error for file: ' . $originalName);
                    }

                    $tempFilePath = $file['tmp_name'][$i];
                    
                    // Validate file type (e.g., PDF or image)
                    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
                    if (!in_array($file['type'][$i], $allowedTypes)) {
                        throw new Exception('Invalid file type: ' . $originalName);
                    }

                    // Create unique filename
                    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                    $newFileName = "hygiene_report_" . $cook_id . "_" . uniqid() . "." . $ext;
                    $uploadDir = __DIR__ . '/../../uploads/chef/hygiene_reports/';
                    
                    // Create directory if it doesn't exist
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $fullPath = $uploadDir . $newFileName;

                    // Move file
                    if (!move_uploaded_file($tempFilePath, $fullPath)) {
                        throw new Exception('Failed to move uploaded file');
                    }
                    //Delete old file if exists
                    if($existingFileName) {
                        $oldFilePath = $uploadDir . $existingFileName;
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }
                    // Update database
                    $this->conn->runQuery(
                        "UPDATE cook_profiles SET hygiene_certificate = ?, hygiene_inspection_status = 'pending' WHERE user_id = ?",
                        [$newFileName, $cook_id]
                    );
                }

                return true;
            } catch (Exception $e) {
                throw new Exception('Error adding hygiene report: ' . $e->getMessage());
            }
        }

        public function updateChefFirstName($cook_id, $first_name) {
            $this->conn->runQuery("UPDATE cook_profiles SET first_name = ? WHERE user_id = ?", [$first_name, $cook_id]);
            return true;
        }

        public function updateChefLastName($cook_id, $last_name) {
            $this->conn->runQuery("UPDATE cook_profiles SET last_name = ? WHERE user_id = ?", [$last_name, $cook_id]);
            return true;
        }

        public function updateChefKitchenName($cook_id, $kitchen_name) {
            $this->conn->runQuery("UPDATE cook_profiles SET business_name = ? WHERE user_id = ?", [$kitchen_name, $cook_id]);
            return true;
        }

        public function updateChefAddress($cook_id, $address) {
            $this->conn->runQuery("UPDATE cook_profiles SET kitchen_address = ? WHERE user_id = ?", [$address, $cook_id]);
            return true;
        }

        public function updateChefBio($cook_id, $bio) {
            $this->conn->runQuery("UPDATE cook_profiles SET bio = ? WHERE user_id = ?", [$bio, $cook_id]);
            return true;
        }

        
    }

