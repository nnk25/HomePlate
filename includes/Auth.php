<?php
    if(!isset($_SESSION)) {
        session_start();
    }
    require_once __DIR__ . '/../config.php';
    require_once __DIR__."/Database.php";
    class Auth {
        private $conn = null;
        private const DRIVER_ROLE_ALIASES = ['driver', 'delivery_agent'];

        public function __construct() {
           
            $this->conn = new Database();
        }

        public static function isLoggedIn($role=null) {
            self::normalizeSessionRole();
            if(isset($_SESSION['user_id'])) {
                if(!$role || self::rolesMatch($_SESSION["role"] ?? null, $role)) {
                    return $_SESSION;
                } 
            }
            return false;
        }   

        private static function normalizeSessionRole(): void {
            if (!isset($_SESSION['role'])) {
                return;
            }
            $originalRole = $_SESSION['role'];
            $normalizedRole = self::normalizeRole($originalRole);
            if ($originalRole === 'delivery_agent') {
                error_log('Auth: normalized legacy session role delivery_agent to driver');
            }
            $_SESSION['role'] = $normalizedRole;
        }

        private static function isDriverRole(?string $role): bool {
            return in_array($role, self::DRIVER_ROLE_ALIASES, true);
        }

        private static function normalizeRole(?string $role): ?string {
            if ($role === null) {
                return null;
            }
            return self::isDriverRole($role) ? 'driver' : $role;
        }

        private static function rolesMatch(?string $sessionRole, string $requiredRole): bool {
            if ($sessionRole === $requiredRole) {
                return true;
            }
            return self::isDriverRole($sessionRole) && self::isDriverRole($requiredRole);
        }

        public function userExists($email) {
            $checkUser = $this->conn->runQuery("SELECT * FROM users WHERE email=:email LIMIT 1", ["email"=>$email]);
            if($checkUser["rowCount"]>0) {
                return $checkUser["data"];
            } return false;
        }

        public function validateLogin($email, $password) {
            if(!$checkUser = $this->userExists($email)) {
                throw new Exception("Account doesn't exist");
            }
            $userData = $checkUser[0];
            if(!password_verify($password, $userData["password_hash"])) {
                throw new Exception("Password is incorrect");
            }
            
            if($userData["is_banned"]) {
                throw new Exception("Account is banned");
            }
            if(!$userData["is_active"]) {
                throw new Exception("Account is inactive");
            }
            $this->createSession($userData);
            if (self::isDriverRole($userData['user_role'] ?? null)) {
                $this->setDeliveryAgentOnlineStatus((int) $userData['id'], 1);
            }

            return true;
        }

        private function setDeliveryAgentOnlineStatus(int $userId, int $isOnline): void {
            $this->conn->runQuery(
                "UPDATE delivery_profiles SET is_online = ? WHERE user_id = ?",
                [$isOnline, $userId]
            );
        }

        public function createSession($userData) {
            $_SESSION["role"] = self::normalizeRole($userData["user_role"] ?? null);
            $_SESSION["user_id"] = $userData["id"];
            $_SESSION["email"] = $userData["email"];
            $_SESSION["username"] = $userData["username"];
            $_SESSION["phone"] = $userData["phone"];
            return true;
        }

        public function createLogin($email, $password, $role = 'customer', $additionalData = []) { 
            $role = self::normalizeRole($role);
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
                        // include_once __DIR__.'/Users/Chef.php';
                        // $chef = new Chef();
                        // $chef->createChef($userId, $additionalData['kitchenName'] ? $additionalData['kitchenName'] : "");
                        break;

                    case 'driver':
                        include_once __DIR__.'/Users/Driver.php';
                        $driver = new Driver();
                        $driver->createDriver($userId, [
                            "first_name" => $additionalData['first_name'] ?? '',
                            "last_name" => $additionalData['last_name'] ?? '',
                            "phone" => $additionalData['phone'] ?? null
                        ]);
                        
                        // Save vehicle details directly on delivery_profiles.
                        if (!empty($additionalData['vehicleType'])) {
                            $this->conn->runQuery(
                                "UPDATE delivery_profiles SET vehicle_type = ?, vehicle_plate = ? WHERE user_id = ?",
                                [
                                    $additionalData['vehicleType'],
                                    $additionalData['licensePlate'] ?? '',
                                    $userId,
                                ]
                            );
                        }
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
            if (
                isset($_SESSION['role'], $_SESSION['user_id']) &&
                self::isDriverRole($_SESSION['role'])
            ) {
                $this->setDeliveryAgentOnlineStatus((int) $_SESSION['user_id'], 0);
            }
            session_unset();
            session_destroy();
            return true;
        }

        private static function denyAccess(string $message = 'Unauthorized', int $statusCode = 401): void {
            $path = strtolower(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? ''));
            $isApi = strpos($path, '/api/') !== false;
            if ($isApi) {
                http_response_code($statusCode);
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => $message]);
                exit;
            }
            header('Location: ' . base_path('login/index.php'));
            exit;
        }

        public static function requireLogin(): void {
            if (!isset($_SESSION['user_id'])) {
                self::denyAccess('Login required', 401);
            }
            self::normalizeSessionRole();
        }

        public function isChefSetupComplete($userId){
            $userChef = $this->conn->runQuery("SELECT is_setup FROM users WHERE id = ? AND user_role = 'chef'", [$userId]);
            return $userChef['rowCount'] > 0 && $userChef['data'][0]['is_setup'] == 1;
        } 

        public static function requireRole(string $role): void {
            self::requireLogin();
            if (!self::rolesMatch($_SESSION['role'] ?? null, $role)) {
                self::denyAccess('Forbidden', 403);
            }
        }

        public static function enforcePathAccess(): void {
            static $done = false;
            if ($done || PHP_SAPI === 'cli') {
                return;
            }
            $done = true;

            $path = strtolower(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? ''));
            if ($path === '') {
                return;
            }

            $basePath = strtolower(app_base_path());
            $exempt = [
                $basePath . '/login/index.php',
                $basePath . '/register/index.php',
                $basePath . '/logout.php',
                $basePath . '/admin/',
                $basePath . '/admin/login.php',
                $basePath . '/index.php'
            ];
            if (in_array($path, $exempt, true)) {
                return;
            }

            $rules = [
                $basePath . '/admin/handle/' => 'admin',
                $basePath . '/api/driver/' => 'driver',
                $basePath . '/driver/' => 'driver',
                $basePath . '/api/chef/' => 'chef',
                $basePath . '/chef/' => 'chef',
                $basePath . '/api/customer/' => 'customer',
                $basePath . '/meals/orders/' => 'customer',
                $basePath . '/meals/orders/complaints/' => 'customer',
                $basePath . '/meals/explore/' => 'customer',
                $basePath . '/messages/' => null,
                $basePath . '/profile/' => null,
            ];

            foreach ($rules as $prefix => $role) {
                if (strpos($path, $prefix) === 0) {
                    if ($role === null) {
                        self::requireLogin();
                    } else {
                        self::requireRole($role);
                    }
                    return;
                }
            }
        }
    }

    Auth::enforcePathAccess();
