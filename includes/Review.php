<?php
    require_once 'Database.php';

    class Review {
        private $conn;

        public function __construct() {
            $this->conn = new Database();
        }

        public function getReviewsByRevieweeId($userId) {
            try {
                return $this->conn->runQuery("SELECT * FROM ratings WHERE reviewee_id = ?", [$userId]);
            } catch(Exception $e) {
                throw new Exception("Error fetching reviews: " . $e->getMessage());
            }
        }

        public function getReviewsByMealId($mealId) {
            try {
                return $this->conn->runQuery("SELECT * FROM ratings WHERE meal_id = ?", [$mealId]);
            } catch(Exception $e) {
                throw new Exception("Error fetching reviews: " . $e->getMessage());
            }
        }

    }
?>