<?php
    class Chef {
        private $conn;

        public function __construct() {
            global $db;
            $this->conn = $db;
        }

        public function getChefs() {
            $result = $this->conn->runQuery("SELECT * FROM cook_profiles", []);
            return $result;
        }

        public function getChefById($id) {
            $result = $this->conn->runQuery("SELECT * FROM cook_profiles WHERE user_id = ?", [$id]);
            return $result;
        }
    }