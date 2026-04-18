<?php
    require_once 'Database.php';

    class Rating {
        private $conn;

        public function __construct() {
            $this->conn = new Database();
        }

        public function addRating($orderId, $reviewerId, $reviewerType, $revieweeId, $revieweeType, $rating, $review_text=null) {
            $sql = "INSERT INTO ratings (order_number, reviewer_id, reviewer_type, reviewee_id, reviewee_type, rating, review_text, created_at) 
                    VALUES (:order_number, :reviewer_id, :reviewer_type, :reviewee_id, :reviewee_type, :rating, :review_text, NOW()) 
                    ON DUPLICATE KEY UPDATE rating = :rating, review_text = :review_text";
            $params = [
                ':order_number' => $orderId,
                ':reviewer_id' => $reviewerId,
                ':reviewer_type' => $reviewerType,
                ':reviewee_id' => $revieweeId,
                ':reviewee_type' => $revieweeType,
                ':rating' => $rating,
                ':review_text' => $review_text
            ];
            try {
                return $this->conn->runQuery($sql, $params);
            } catch(Exception $e) {
                throw new Exception("Error adding rating: " . $e->getMessage());
            }
        }

        public function modifyAverageRating($revieweeId, $revieweeType, $newRating) {
            switch($revieweeType) {
                case 'cook':
                    $sql = "UPDATE cook_profiles SET rating_average = (SELECT AVG(rating) FROM ratings WHERE reviewee_id=? AND reviewee_type=?), ratings_count = (SELECT count(*) FROM ratings WHERE reviewee_id=? AND reviewee_type=?) WHERE user_id=? ";
                    $params = [$revieweeId, $revieweeType, $revieweeId, $revieweeType, $revieweeId];
                    break;
                case 'meal':
                    $sql = "UPDATE meals SET rating_average = (SELECT AVG(rating) FROM ratings WHERE reviewee_id=? AND reviewee_type=?), ratings_count = (SELECT count(*) FROM ratings WHERE reviewee_id=? AND reviewee_type=?) WHERE id=? ";
                    $params = [$revieweeId, $revieweeType, $revieweeId, $revieweeType, $revieweeId];
                    break;
                case 'driver':
                    $sql = "UPDATE delivery_profiles SET rating_average = (SELECT AVG(rating) FROM ratings WHERE reviewee_id=? AND reviewee_type=?), ratings_count = (SELECT count(*) FROM ratings WHERE reviewee_id=? AND reviewee_type=?) WHERE user_id=? ";
                    $params = [$revieweeId, $revieweeType, $revieweeId, $revieweeType, $revieweeId];
                    break;
            }
            try {
                return $this->conn->runQuery($sql, $params);
            } catch(Exception $e) {
                throw new Exception("Error adding rating: " . $e->getMessage());
            }
        }

        public function getRatingsByFilter(array $filters) {
            $sql = "SELECT * FROM ratings WHERE 1=1";
            $params = [];
            $excludeKeys = ['sort_by', 'with_text'];
            foreach ($filters as $key => $value) {
                if(!in_array($key, $excludeKeys)) {
                    $sql .= " AND $key = :$key";
                    $params[":$key"] = $value;
                    
                } else {
                    if($key === 'with_text' && $value === true) {
                        $sql .= " AND review_text IS NOT NULL AND review_text != ''";
                    } else if($key === 'sort_by') {
                        switch($value) {
                            case 'rating_asc':
                                $sql .= " ORDER BY rating ASC";
                                break;
                            case 'rating_desc':
                                $sql .= " ORDER BY rating DESC";
                                break;
                            case 'newest':
                                $sql .= " ORDER BY created_at DESC";
                                break;
                        }
                    }
                }
            }
            try {
                return $this->conn->runQuery($sql, $params);
            } catch(Exception $e) {
                throw new Exception("Errot getting ratings. ". e->getMessage());
            }
        }

    }