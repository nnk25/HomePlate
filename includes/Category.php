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

        public function setCategoryImage($id, $imagePath) {
            try {
                require_once 'File.php';
                $imageFile = new File();
                if ($imageFile->isImage($imagePath) && $imageFile->checkSize($imagePath, 2 * 1024 * 1024)) {
                    $imgName = "category_".$id.".".pathinfo($imagePath, PATHINFO_EXTENSION);
                    if($imageFile->write($imagePath, __DIR__.'/../uploads/categories/'.$imgName)) {
                        $this->conn->runQuery("UPDATE categories SET image = ? WHERE id = ?", [$imagePath, $id]);
                    } else {
                        throw new Exception ("Failed to upload image.");
                    }
                } else {
                    throw new Exception ("Invalid image file.");
                }
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
                return;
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