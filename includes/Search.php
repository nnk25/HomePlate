<?php 
    require_once __DIR__.'/Database.php';
    class Search {
        private $conn;

        public function __construct() {
            $this->conn = new Database();
        }

        public function searchAll($keyword) {
            try {
                $categoriesResults = $mealsResults = $chefsResults = ["data" => null];
            if(!empty($keyword["categoriesQuery"])) {
                $categoriesResults = $this->searchCategories($keyword["categoriesQuery"]);
            }
            if(!empty($keyword["mealsQuery"])) {
                $mealsResults = $this->getMealsByFilter($keyword["mealsQuery"]);
            }
            if(!empty($keyword["chefsQuery"])) {
                $chefsResults = $this->getChefsByNameOrAddress($keyword["chefsQuery"]);
            }
            return [
                "categories" => $categoriesResults["data"] ?: 0,
                "meals" => $mealsResults["data"] ?: 0,
                "chefs" => $chefsResults["data"] ?: 0
            ];
            } catch (Exception $e) {
                error_log("Search error: " . $e->getMessage());
                return [
                    "categories" => 0,
                    "meals" => 0,
                    "chefs" => 0
                ];
            }
            
        }

        public function searchCategories($keyword) {
            $query = "SELECT * FROM categories WHERE LOWER(name) LIKE ? OR LOWER(description) LIKE ? ";
            $param = "%" . strtolower($keyword) . "%";
            $result = $this->conn->runQuery($query, [$param, $param]);
            return $result; 
        }

        public function getMealsByFilter($filters) {
            $query = "SELECT 
                m.*, 
                c.business_name, 
                c.profile_image, 
                c.rating_average as cook_rating_average, 
                c.ratings_count, 
                c.total_orders, 
                c.user_id AS cook_id 
            FROM meals AS m 
            INNER JOIN cook_profiles AS c 
                ON m.cook_id = c.user_id 
            WHERE c.is_online = 1";

            $params = [];

            if (!empty($filters['search'])) {
            $query .= " AND (LOWER(m.name) LIKE ? OR LOWER(m.description) LIKE ?)";
            $searchTerm = '%' . strtolower($filters['search']) . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            }

            if(!empty($filters['available'])) {
                $pattern = '';
                $dateIndex = date('N', strtotime($filters['available'])); 
                for ($i = 1; $i <= 7; $i++) {
                    $pattern .= intval($dateIndex) == $i ? '1' : '_';
                }
                $query .= " AND m.available_days LIKE '$pattern'";
            }
                
            if (!empty($filters['is_active'])) {
                $query .= " AND m.is_active = ?";
                $params[] = $filters['is_active'];
            }
            if (!empty($filters['max_price'])) {
                $query .= " AND m.price <= ?";
                $params[] = $filters['max_price'];
            }

            if (!empty($filters['min_price'])) {
                $query .= " AND m.price >= ?";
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
                $query .= " AND m.rating_average >= ?";
                $params[] = $filters['min_rating'];
                if(empty($filters['sortBy'])) {
                    $filters['sortBy'] = 'rating_desc';
                }
            }

            // if(!empty($filters['max_prep_time'])) {
            //     $query .= " AND prep_time <= ?";
            //     $params[] = $filters['max_prep_time'];
            // }

            if (!empty($filters['sortBy'])) {
                if ($filters['sortBy'] == 'price_asc') {
                    $query .= " ORDER BY m.price ASC";
                } elseif ($filters['sortBy'] == 'price_desc') {
                    $query .= " ORDER BY m.price DESC";
                } elseif ($filters['sortBy'] == 'popularity') {
                    $query .= " ORDER BY m.total_orders DESC";
                } elseif($filters['sortBy'] == 'newest') {
                    $query .= " ORDER BY m.created_at DESC";
                } elseif($filters['sortBy'] == 'rating_desc') {
                    $query .= " ORDER BY m.rating_average DESC";
                }
            }

            if(!empty($filters["limit"])) {
                $query .= " LIMIT ".$filters["limit"];
            }
            try {
                $result = $this->conn->runQuery($query, $params);
            } catch (Exception $e) {
                error_log("Error fetching meals with filters: " . $e->getMessage());
                die($e->getMessage());
            }
            return $result;
        }

        public function getChefsByNameOrAddress($keyword) {
            $query = "SELECT * FROM cook_profiles WHERE (LOWER(business_name) LIKE ? OR LOWER(first_name) LIKE ? OR LOWER(last_name) LIKE ? OR LOWER(kitchen_address) LIKE ?)";
            $param = "%" . strtolower($keyword) . "%";
            $result = $this->conn->runQuery($query, [$param, $param, $param, $param]);
            return $result;
        }

    }

?>