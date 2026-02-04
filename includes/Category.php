<?php

    require_once __DIR__.'/../includes/Database.php';

    class Category {
        private $conn;
        public function __construct() {
            $this->conn = new Database();
        }

        public function getAll() {
            $result = $this->conn->runQuery("SELECT * FROM categories", []);
            return $result;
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