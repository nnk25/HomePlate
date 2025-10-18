<?php
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Auth.php';
include_once __DIR__ . '/../../includes/Users/User.php';

class Admin {
    private $conn;
    public function __construct() {
        global $db;
        $this->conn = $db;
    }

    public function createAdminProfile($email, $password){ 
        $user = new User($this->conn);
        $auth = new Auth();

        try {

            $user->createUser([
                "email" => $email,
                "phone" => null,
                "role" => "admin"
            ]);

            $userId = $this->conn->lastInsertId();
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $this->conn->runQuery("UPDATE users SET password_hash = ? WHERE id = ?", [$hashed, $userId]);

            return $auth->validateLogin($email, $password);
        } catch(Exception $e) {
            throw new Error("Error creating account: " . $e->getMessage());
        }
    }
    
    public function deleteAdminProfile($id){ 

        $user = new User($this->conn);
        try {
            $user->deleteUser($id);
            return true;
        } catch(Exception $e) {
            throw new Error("Error deleting account: " . $e->getMessage());
        }
    }

    public function editAdminProfile($id,$userData){

        $user = new User($this->conn);
        try{
            $user->updateUser($id,$userData);
            return true;
        }catch(Exception $e) {
                throw new Error("Error updating account: " . $e->getMessage());
            }
    }

    public function getAdminProfile($id){
        $user = new User($this->conn);
        try{
            $result = $user->getById($id);
            return $result;
        }catch(Exception $e) {
                throw new Error("Error fetching account: " . $e->getMessage());
            }
    }


}
?>