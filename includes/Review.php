<?php
    require_once 'Database.php';

    class Review {
        private $conn;

        public function __construct() {
            $this->conn = new Database();
        }

        // public function getReviewsCountByRevieweeId($userId, $startDate = null, $endDate = null) {
        //     try {
        //         $result = $this->conn->runQuery("SELECT COUNT(*) AS review_count FROM ratings WHERE reviewee_id = ?" . ($startDate ? " AND created_at >= ?" : "") . ($endDate ? " AND created_at <= ?" : ""), array_filter([$userId, $startDate, $endDate]));
        //         return $result[0]['review_count'] ?? 0;
        //     } catch(Exception $e) {
        //         throw new Exception("Error fetching review count: " . $e->getMessage());
        //     }
        // }

        public function getReviewsByRevieweeId($userId) {
            try {
                return $this->conn->runQuery("SELECT * FROM ratings WHERE reviewee_id = ?", [$userId]); 
            } catch(Exception $e) {
                throw new Exception("Error fetching reviews: " . $e->getMessage());
            }
        }

        public function getCookReviewsByCookId($cookId) {
            try{
                return $this->conn->runQuery("SELECT * FROM ratings WHERE reviewee_id = ? AND reviewee_type = 'cook'", [$cookId]);
            } catch(Exception $e) {
                throw new Exception("Error fetching cook reviews: " . $e->getMessage());

            }
        }

        public function getReviewsByMealId($mealId) {
            try {
                return $this->conn->runQuery("SELECT * FROM ratings WHERE reviewee_id = ? AND reviewee_type = 'meal'", [$mealId]);
            } catch(Exception $e) {
                throw new Exception("Error fetching reviews: " . $e->getMessage());
            }
        }

        public function getReviewsCountByRevieweeId($revieweeId, $startDate = null, $endDate = null) {
            try {
                $query = "SELECT COUNT(*) AS review_count FROM ratings WHERE reviewee_id = :reviewee_id AND created_at BETWEEN :start_date AND :end_date";
                $params = ['reviewee_id' => $revieweeId, 'start_date' => $startDate, 'end_date' => $endDate];
                return $this->conn->runQuery($query, $params);
            } catch(Exception $e) {
                throw new Exception("Error fetching review count: " . $e->getMessage());

            }
        }

    }
?>