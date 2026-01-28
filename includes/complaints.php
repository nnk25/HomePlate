<?php

    class Complaint {
        private $conn;
        public function __construct() {
            $this->conn = new Database();
        }


        public function getAll() {
            $result = $this->conn->runQuery("SELECT * FROM complaints ", []);
            return $result;
        }
    }