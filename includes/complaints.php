<?php

    class Complaint {
        private $conn;
        public function __construct() {
            $this->conn = new Database();
        }


        public function getAll() {
            $result = $this->conn->runQuery("SELECT complaints.*, users.username as complainant_name 
                                           FROM complaints 
                                           LEFT JOIN users ON complaints.complainant_id = users.id", []);
            return $result;
        }

        public function getById($id) {
            $result = $this->conn->runQuery("SELECT complaints.*, users.username as complainant_name 
                                           FROM complaints 
                                           LEFT JOIN users ON complaints.complainant_id = users.id 
                                           WHERE complaints.id = ?", [$id]);
            return $result;
        }

        public function resolve($id, $notes, $adminId) {
            $result = $this->conn->runQuery(
                "UPDATE complaints SET status = 'resolved', admin_notes = ?, resolved_by = ?, resolved_at = NOW() WHERE id = ?", 
                [$notes, $adminId, $id]
            );
            return $result;
        }

        public function delete($id) {
            $result = $this->conn->runQuery("DELETE FROM complaints WHERE id = ?", [$id]);
            return $result;
        }
    }