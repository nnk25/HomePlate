<?php
    require_once __DIR__."/Database.php";
    require_once __DIR__."/../config.php";

    class Auth {
        private $conn = null;

        public function __construct() {
            if(!isset($_SESSION)) {
                session_start();
            }
            global $db;
            $this->conn = $db;
        }

        public static function isLoggedIn($role=null) {
            if(isset($_SESSION['user_id'])) {
                if(!$role || $_SESSION["role"] === $role) {
                    return $_SESSION;
                } 
            }
            return false;
        }   

        public function userExists($email) {
            $checkUser = $this->conn->runQuery("SELECT * FROM users WHERE email=:email LIMIT 1", ["email"=>$email]);
            if($checkUser["rowCount"]>0) {
                return $checkUser["data"];
            } return false;
        }

        public function validateLogin($email, $password) {
            if(!$checkUser = $this->userExists($email)) {
                throw new Error("Account doesn't exist");
            }
            $userData = $checkUser[0];
            if(!password_verify($password, $userData["password_hash"])) {
                throw new Error("Password is incorrect");
            }
            
            if($userData["is_banned"]) {
                throw new Error("Account is banned");
            }
            if(!$userData["is_active"]) {
                throw new Error("Account is inactive");
            }
            $this->createSession($userData);

            return true;
        }

        public function createSession($userData) {
            $_SESSION["role"] = $userData["user_role"];
            $_SESSION["user_id"] = $userData["id"];
            $_SESSION["email"] = $userData["email"];
            $_SESSION["username"] = $userData["username"];
            $_SESSION["phone"] = $userData["phone"];
            return true;
        }

        public function createLogin($email, $password, $role = 'customer') { 
            if($this->userExists($email)) {
                throw new Error("Account already exists");
            }

            include_once 'Users/User.php';
            $user = new User($this->conn);

            try {
                $user->createUser([
                    "email" => $email,
                    "phone" => null,
                    "role" => $role
                ]);
                $userId = $this->conn->lastInsertId();
                $user->setPassword($userId, $password);
                return $this->validateLogin($email, $password);
            } catch(Exception $e) {
                throw new Error("Error creating account: " . $e->getMessage());
            }

        }

        public function logout() {
            session_unset();
            session_destroy();
            return true;
        }
    }