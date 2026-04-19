<?php

    require_once __DIR__.'/../includes/Database.php';

    class Category {
        private $conn;
        public function __construct() {
            $this->conn = new Database();
        }

        /**
         * Admin list of categories with optional search + status filter + pagination.
         *
         * Supported filters: q, is_active
         */
        public function getAll(array $filters = [], int $limit = 0, int $offset = 0) {
            $sql = "SELECT * FROM categories WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (name LIKE ? OR description LIKE ?)";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
            }

            if (isset($filters['is_active']) && ($filters['is_active'] === '0' || $filters['is_active'] === '1' || is_numeric($filters['is_active']))) {
                $sql .= " AND is_active = ?";
                $params[] = (int) $filters['is_active'];
            }

            $sql .= " ORDER BY id DESC";

            $limit = (int) $limit;
            $offset = (int) $offset;
            if ($limit > 0) {
                $sql .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
            }

            return $this->conn->runQuery($sql, $params);
        }

        public function countAll(array $filters = []): int {
            $sql = "SELECT COUNT(*) AS c FROM categories WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (name LIKE ? OR description LIKE ?)";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
            }

            if (isset($filters['is_active']) && ($filters['is_active'] === '0' || $filters['is_active'] === '1' || is_numeric($filters['is_active']))) {
                $sql .= " AND is_active = ?";
                $params[] = (int) $filters['is_active'];
            }

            $r = $this->conn->runQuery($sql, $params);
            if (!($r['success'] ?? false) || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
        }

        public function getById($id) {
            $result = $this->conn->runQuery("SELECT * FROM categories WHERE id = ?", [$id]);
            return $result;
        }

        public function createCategory($categoryData) {
            $this->conn->runQuery("INSERT INTO categories (name, description) VALUES (?, ?)", [$categoryData['name'], $categoryData['description']]);
        }

        public function updateCategory($id, $categoryData) {
            $this->conn->runQuery("UPDATE categories SET name = ?, description = ? WHERE id = ?", [$categoryData['name'], $categoryData['description'], $id]);
        }

        public function setCategoryImage($id, $tmpPath) {
            try {
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                $maxSize = 2 * 1024 * 1024; // 2MB

                // Validate it is actually an uploaded temp file
                if (!file_exists($tmpPath)) {
                    throw new Exception("Uploaded file not found.");
                }

                // Check file size
                $size = filesize($tmpPath);
                if ($size === false || $size > $maxSize) {
                    throw new Exception("Image must be under 2MB.");
                }

                // Validate MIME type
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime  = $finfo->file($tmpPath);
                if (!in_array($mime, $allowedMimes, true)) {
                    throw new Exception("Invalid image type. Allowed: JPG, PNG, WEBP, GIF.");
                }

                // Build filename and destination
                $ext     = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? 'jpg';
                $imgName = "category_{$id}." . $ext;
                $uploadDir = __DIR__ . '/../uploads/categories/';

                // Ensure upload directory exists
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                $destPath = $uploadDir . $imgName;

                // Copy file to destination
                if (!copy($tmpPath, $destPath)) {
                    throw new Exception("Failed to save image file.");
                }

                // Save ONLY the filename to DB (not the temp path)
                $this->conn->runQuery("UPDATE categories SET image = ? WHERE id = ?", [$imgName, $id]);

            } catch (Exception $e) {
                throw new Exception("Image upload failed: " . $e->getMessage());
            }
        }

        public function deleteCategory($id) {
            $this->conn->runQuery("DELETE FROM categories WHERE id = ?", [$id]);
        }

        public function setActiveStatus($id, $isActive) {
            $isActive = (int)($isActive ? 1 : 0);
            $this->conn->runQuery("UPDATE categories SET is_active = ? WHERE id = ?", [$isActive, $id]);
        }
    }
?>