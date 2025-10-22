<?php
    class Chef {
        private $conn;

        public function __construct() {
            $this->conn = new Database();
        }

        public function getChefs() {
            $result = $this->conn->runQuery("SELECT * FROM cook_profiles", []);
            return $result;
        }

        public function getChefById($id) {
            $result = $this->conn->runQuery("SELECT * FROM cook_profiles WHERE user_id = ?", [$id]);
            return $result;
        }

        public function createChef($chefData) {
            try {
                $this->conn->runQuery("INSERT INTO cook_profiles (user_id) VALUES (?)", [$chefData['user_id']]);
            } catch(Exception $e) {
                throw new Exception("Error creating chef: " . $e->getMessage());
            }
        }
    }