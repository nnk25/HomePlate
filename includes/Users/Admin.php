<?php
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../Auth.php';
include_once __DIR__ . '/User.php';

class Admin {
    private $conn;
    public function __construct() {
        $this->conn = new Database();
    }

    public function createAdminProfile($email, $password, $phone = null){ 
        $user = new User($this->conn);
        $auth = new Auth();

        try {
            // Extract username from email (part before @)
            $username = strstr($email, '@', true);

            $user->createUser([
                "email" => $email,
                "username" => $username,
                "phone" => $phone,
                "role" => "admin"
            ]);

            $userId = $this->conn->lastInsertId();
            $user->setPassword($userId, $password);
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

    public function changeAdminPassword($id, $newPassword) {
        $user = new User($this->conn);
        try {
            $user->setPassword($id, $newPassword);
            return true;
        } catch (Exception $e) {
            throw new Error("Error changing password: " . $e->getMessage());
        }
    }

    public function getAdminProfileBYId($id){
        $user = new User($this->conn);
        try{
            $result = $user->getById($id);
            return $result;
        }catch(Exception $e) {
                throw new Error("Error fetching account: " . $e->getMessage());
            }
        }


    public function getAllAdminProfiles() {
        try {
            $result = $this->conn->runQuery("SELECT users.* FROM users WHERE users.user_role = 'admin'", []);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Error fetching all admin profiles: " . $e->getMessage());
        }
    }
}
?>
