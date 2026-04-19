<?php

    require_once __DIR__ . '/../Database.php';

    class User {
        private $conn;
        /**
         * @param Database|null $dbConnection Optional injected DB connection
         */
        public function __construct($dbConnection = null) {
            $this->conn = $dbConnection ?: new Database();
        }
        public function allUsers(){
            $result = $this->conn->runQuery("SELECT COUNT(*) AS total_users FROM user_roles WHERE role != 'admin'", []);
            return $result;
        }

        public function getById($id) {
            $result = $this->conn->runQuery("SELECT * FROM users WHERE id = ? LIMIT 1", [$id]);
            return $result;
        }

        public function createUser($userData) { 
            try {
                $this->conn->runQuery("INSERT INTO users (email, username, phone, user_role) VALUES (?, ?, ?, ?)", [$userData['email'], $userData["username"], $userData['phone'], $userData['role']]);
            } catch(Exception $e) {
                throw new Exception("Error creating user: " . $e->getMessage());
            }
        }

        public function setIsSetupComplete($id) {
            try {
                $this->conn->runQuery("UPDATE users SET is_setup = 1 WHERE id = ?", [$id]);
            } catch(Exception $e) {
                throw new Exception("Error setting setup complete: " . $e->getMessage());
            }
        }

        public function setPassword($id, $password) {
            try {
                if(empty($password)) {
                    throw new Exception("Password cannot be empty");
                }
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $this->conn->runQuery("UPDATE users SET password_hash = ? WHERE id = ?", [$hashedPassword, $id]);
            } catch(Exception $e) {
                throw new Exception("Error setting password: " . $e->getMessage());
            }
        }

        public function changeRole($id, $role) {
            try {
                $this->conn->runQuery("UPDATE users SET user_role = ? WHERE id = ?", [$role, $id]);
            } catch(Exception $e) {
                throw new Exception("Error changing role: " . $e->getMessage());
            }
        }

        public function updateUser($id, $userData) {
            try {
                $this->conn->runQuery("UPDATE users SET email = ?, phone = ? WHERE id = ?", [$userData['email'], $userData['phone'], $id]);
            } catch(Exception $e) {
                throw new Exception("Error updating user: " . $e->getMessage());
            }
        }

        public function deleteUser($id) {
            try {
                $this->conn->runQuery("DELETE FROM users WHERE id = ?", [$id]);
            } catch(Exception $e) {
                throw new Exception("Error deleting user: " . $e->getMessage());
            }
        }
    }