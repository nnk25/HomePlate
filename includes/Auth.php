<?php

require_once __DIR__."/Database.php";

class Auth {
    private $conn = null;
    private $db = null;

    public function __construct() {
        if(!isset($_SESSION)) {
            session_start();
        }
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function isLoggedIn($role=null) {
        if(isset($_SESSION['user_id'])) {
            if(!$role || $_SESSION["role"] === $role) {
                return $_SESSION;
            } 
        }
        return false;
    }

    public function adminLogin($username, $password) {
        $checkIsAdmin = $this->db->runQuery("SELECT * FROM admins WHERE username=:username LIMIT 1", ["username"=>$username]);
        if($checkIsAdmin["rowCount"]>0) {
            $adminData = $checkIsAdmin["data"][0];
            if(password_verify($password, $adminData["password_hash"])) {
                $_SESSION["role"] = "admin";
                $_SESSION["user_id"] = $adminData["admin_id"];
                $_SESSION["username"] = $adminData["username"];
                return ["success" => true];
            } else {
                return ["error" => "Password is incorrect"];
            }
        } else {
            return ["error" => "Admin account doesn't exist"];
        }

    }

    public function login($username, $password, $role="customer") {

        $query = "SELECT u.id, u.email, u.password_hash, u.is_active, u.is_banned 
                  FROM users u WHERE u.email = :email";
        
        $result = $this->db->runQuery($query, ["email" => $username]);
        if ($result["rowCount"] > 0) {
            $user = $result["data"][0];
            
            if ($user['is_banned']) {
                return ['error' => 'Account is banned'];
            }
            
            if (!$user['is_active']) {
                return ['error' => 'Account is inactive'];
            }
            
            if (password_verify($password,$user['password_hash'])) {
                
                if($this->isLoggedIn()) {
                    $this->logout();
                }
            
                $roleQuery = "SELECT role FROM user_roles WHERE user_id = :user_id AND is_active = 1";
                $roleStmt = $this->db->runQuery($roleQuery, ["user_id"=>$user["id"]]);
                $roles = $roleStmt["data"][0];
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["role"] = $roles["role"];
                $_SESSION["username"] = $user["email"];
                return ["success" => true];
            }
            return ["error"=>"Password is incorrect"];
        }
        
        return ["error"=>"Account doesn't exist"];
    }

    public function register($username, $password, $role) {
        $query = "SELECT * FROM users WHERE email=:email";
        $result = $this->db->runQuery($query, ["email"=>$username]);
        if($result["rowCount"] > 0) {
            return ["error"=>"Account already exists"];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {

            $this->conn->beginTransaction();

            $userQuery = "INSERT INTO users (email, password_hash) VALUES (:email, :password_hash)";
            $userStmt = $this->conn->prepare($userQuery);
            $userStmt->bindParam(":email", $username);
            $userStmt->bindParam(":password_hash", $hashedPassword);
            $userStmt->execute();

            $userId = $this->conn->lastInsertId();

            $roleQuery = "INSERT INTO user_roles (user_id, role) VALUES (:id, :role)";
            $roleStmt = $this->conn->prepare($roleQuery);
            $roleStmt->bindParam(":id", $userId);
            $roleStmt->bindParam(":role", $role);
            $roleStmt->execute();
            $this->conn->commit();
            $_SESSION["user_id"] = $userId;
            $_SESSION["role"] = $role;
            $_SESSION["username"] = $username;
            return ["success"=>true];
        } catch(Exception $e) {
            $this->conn->rollback();
            return ["error"=>"Registration failed!"];
        }
    }

    public function logout() {
        unset($_SESSION);
        session_destroy();
    }

}