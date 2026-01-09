<?php 
    require_once '../includes/Database.php';
    class Search {
        private $conn;
        public function __construct() {
            $this->conn = new Database();
        }

        
    }

?>