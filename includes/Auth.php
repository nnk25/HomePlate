<?php
    require_once __DIR__."/Database.php";
    require_once __DIR__."/../config.php";

    class Auth {
        private $conn = null;

        public function __construct() {
            if(!isset($_SESSION)) {
                session_start();
            }
            $this->conn = new Database();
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
                $this->conn->beginTransaction();
                $user->createUser([
                    "email" => $email,
                    "username" => explode("@", $email)[0],
                    "phone" => null,
                    "role" => $role
                ]);
                $userId = $this->conn->lastInsertId();
                $user->setPassword($userId, $password);
                
                switch($role) {
                    case 'customer':
                        include_once __DIR__.'/Users/Customer.php';
                        $customer = new Customer($this->conn);
                        try {$customer->createCustomer([
                            "user_id" => $userId,
                            "first_name" => null,
                            "last_name" => null,
                            "profile_image" => null
                        ]);} catch (Exception $e) {
                            throw new Exception("Error creating customer profile: " . $e->getMessage());
                        }
                        break;

                    case 'chef':
                        include_once __DIR__.'/Users/Chef.php';
                        $chef = new Chef($this->conn);
                        try {
                            $chef->createChef([
                                "user_id" => $userId,
                                "first_name" => "New",
                                "last_name" => "Chef",
                                "profile_image" => null,
                                "bio" => null
                            ]);
                        } catch(Exception $e) {
                            throw new Exception("Error creating chef profile: " . $e->getMessage());
                        }
                        break;

                    // case 'driver':
                    //     include_once __DIR__.'/Users/Driver.php';
                    //     $driver = new Driver($this->conn);
                    //     $driver->createDriver([
                    //         "user_id" => $userId,
                    //         "first_name" => "New",
                    //         "last_name" => "Driver",
                    //         "profile_image" => null,
                    //         "vehicle_info" => null
                    //     ]);
                        break;

                    default:
                        throw new Error("Invalid role specified");
                }
                $this->conn->commit();
                return $this->validateLogin($email, $password);
            } catch(Exception $e) {
                $this->conn->rollBack();
                throw new Error("Error creating account: " . $e->getMessage());
            }

        }

        public function logout() {
            session_unset();
            session_destroy();
            return true;
        }
    }