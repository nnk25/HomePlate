<?php

    require_once 'includes/Database.php';

    class Category {
        private $conn;
        public function __construct() {
            $this->conn = new Database();
        }

        public function getAll() {
            $result = $this->conn->runQuery("SELECT * FROM categories", []);
            print_r($result);
        }

        public function getById($id) {
            $result = $this->conn->runQuery("SELECT * FROM categories WHERE id = ?", [$id]);
            return $result;
        }

        public function createCategory($categoryData) {
            $this->conn->runQuery("INSERT INTO categories (name, description, image) VALUES (?, ?, ?)", [$categoryData['name'], $categoryData['description'], $categoryData['image']]);
        }

        public function updateCategory($id, $categoryData) {
            $this->conn->runQuery("UPDATE categories SET name = ?, description = ?, image=? WHERE id = ?", [$categoryData['name'], $categoryData['description'], $categoryData["image"], $id]);
        }

        public function deleteCategory($id) {
            $this->conn->runQuery("DELETE FROM categories WHERE id = ?", [$id]);
        }
    }