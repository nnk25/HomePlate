<?php

    class User {
        private $conn;
        public function __construct($dbConnection) {
            $this->conn = $dbConnection;
        }

        public function getById($id) {
            $result = $this->conn->runQuery("SELECT * FROM users WHERE id = ?", [$id]);
            return $result;
        }

        public function createUser($userData) {
            $this->conn->runQuery("INSERT INTO users (email, phone, user_role) VALUES (?, ?, ?)", [$userData['email'], $userData['phone'], $userData['role']]);
        }

        public function setPassword($id, $password) {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $this->conn->runQuery("UPDATE users SET password = ? WHERE id = ?", [$hashedPassword, $id]);
        }

        public function changeRole($id, $role) {
            $this->conn->runQuery("UPDATE users SET user_role = ? WHERE id = ?", [$role, $id]);
        }

        public function updateUser($id, $userData) {
            $this->conn->runQuery("UPDATE users SET email = ?, phone = ? WHERE id = ?", [$userData['email'], $userData['phone]'], $id]);
        }

        public function deleteUser($id) {
            $this->conn->runQuery("DELETE FROM users WHERE id = ?", [$id]);
        }
    }