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
                 try {
                     $this->conn = new Database();
                 } catch (\Throwable $e) {
                     error_log('Auth::__construct error: ' . $e->getMessage());
                     throw $e;
                 }
        }

        public static function isLoggedIn($role=null) {
                try {
                    self::normalizeSessionRole();
                    if(isset($_SESSION['user_id'])) {
                        if(!$role || self::rolesMatch($_SESSION["role"] ?? null, $role)) {
                            return $_SESSION;
                        }
                    }
                    return false;
                } catch (\Throwable $e) {
                    error_log('Auth::isLoggedIn error: ' . $e->getMessage());
                    throw $e;
                }
        }   

        private static function normalizeSessionRole(): void {
                try {
                    if (!isset($_SESSION['role'])) {
                        return;
                    }
                    $originalRole = $_SESSION['role'];
                    $normalizedRole = self::normalizeRole($originalRole);
                    if ($originalRole === 'delivery_agent') {
                        error_log('Auth: normalized legacy session role delivery_agent to driver');
                    }
                    $_SESSION['role'] = $normalizedRole;
                } catch (\Throwable $e) {
                    error_log('Auth::normalizeSessionRole error: ' . $e->getMessage());
                    throw $e;
                }
        }

        private static function isDriverRole(?string $role): bool {
                try {
                    return in_array($role, self::DRIVER_ROLE_ALIASES, true);
                } catch (\Throwable $e) {
                    error_log('Auth::isDriverRole error: ' . $e->getMessage());
                    throw $e;
                }
        }

        private static function normalizeRole(?string $role): ?string {
                try {
                    if ($role === null) {
                        return null;
                    }
                    return self::isDriverRole($role) ? 'driver' : $role;
                } catch (\Throwable $e) {
                    error_log('Auth::normalizeRole error: ' . $e->getMessage());
                    throw $e;
                }
        }

        private static function rolesMatch(?string $sessionRole, string $requiredRole): bool {
                try {
                    if ($sessionRole === $requiredRole) {
                        return true;
                    }
                    return self::isDriverRole($sessionRole) && self::isDriverRole($requiredRole);
                } catch (\Throwable $e) {
                    error_log('Auth::rolesMatch error: ' . $e->getMessage());
                    throw $e;
                }
        }

        public function userExists($email) {
            try {
                $checkUser = $this->conn->runQuery("SELECT * FROM users WHERE email=:email LIMIT 1", ["email"=>$email]);
                if($checkUser["rowCount"]>0) {
                    return $checkUser["data"];
                }
                return false;
            } catch (\Throwable $e) {
                error_log('Auth::userExists error: ' . $e->getMessage());
                throw $e;
            }
        }

        public function validateLogin($email, $password) {
            try {
                if(!$checkUser = $this->userExists($email)) {
                throw new Exception("Invalid email or password");
            }
            $userData = $checkUser[0];
            if(!password_verify($password, $userData["password_hash"])) {
                throw new Exception("Invalid email or password");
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
            } catch(Exception $e) {
                throw new Exception("Login failed: " . $e->getMessage());
            }
            
        }

        private function setDeliveryAgentOnlineStatus(int $userId, int $isOnline): void {
            try {
                $this->conn->runQuery(
                    "UPDATE delivery_profiles SET is_online = ? WHERE user_id = ?",
                    [$isOnline, $userId]
                );
            } catch (\Throwable $e) {
                error_log('Auth::setDeliveryAgentOnlineStatus error: ' . $e->getMessage());
                throw $e;
            }
        }

        public function createSession($userData) {
            try {
                $_SESSION["role"] = self::normalizeRole($userData["user_role"] ?? null);
                $_SESSION["user_id"] = $userData["id"];
                $_SESSION["email"] = $userData["email"];
                $_SESSION["username"] = $userData["username"];
                $_SESSION["phone"] = $userData["phone"];
                return true;
            } catch (\Throwable $e) {
                error_log('Auth::createSession error: ' . $e->getMessage());
                throw $e;
            }
        }

        public function createLogin($email, $password, $role = 'customer', $additionalData = []) { 
            try {
                $role = self::normalizeRole($role);
                if($this->userExists($email)) {
                    throw new Exception("Account already exists");
                }

                include_once __DIR__.'/Users/User.php';
                $user = new User();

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
                            try {
                                $customer->createCustomer([
                                    "user_id" => $userId,
                                    "first_name" => null,
                                    "last_name" => null,
                                    "profile_image" => null
                                ]);
                            } catch (Exception $e) {
                                throw new Exception("Error creating customer profile: " . $e->getMessage());
                            }
                            break;

                        case 'chef':
                            break;

                        case 'driver':
                            include_once __DIR__.'/Users/Driver.php';
                            $driver = new Driver();
                            $driver->createDriver($userId, [
                                "first_name" => $additionalData['first_name'] ?? '',
                                "last_name" => $additionalData['last_name'] ?? '',
                                "phone" => $additionalData['phone'] ?? null
                            ]);
                            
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
                            throw new Exception("Invalid role specified");
                    }
                    $this->conn->commit();
                    return $this->validateLogin($email, $password);
                } catch(Exception $e) {
                    $this->conn->rollBack();
                    throw new Exception("Error creating account: " . $e->getMessage());
                }
            } catch (\Throwable $e) {
                error_log('Auth::createLogin error: ' . $e->getMessage());
                throw $e;
            }

        }

        public function logout() {
            try {
                if (
                    isset($_SESSION['role'], $_SESSION['user_id']) &&
                    self::isDriverRole($_SESSION['role'])
                ) {
                    $this->setDeliveryAgentOnlineStatus((int) $_SESSION['user_id'], 0);
                }
                session_unset();
                session_destroy();
                return true;
            } catch (\Throwable $e) {
                error_log('Auth::logout error: ' . $e->getMessage());
                throw $e;
            }
        }

        private static function denyAccess(string $message = 'Unauthorized', int $statusCode = 401): void {
            try {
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
            } catch (\Throwable $e) {
                error_log('Auth::denyAccess error: ' . $e->getMessage());
                throw $e;
            }
        }

        public static function requireLogin(): void {
            try {
                if (!isset($_SESSION['user_id'])) {
                    self::denyAccess('Login required', 401);
                }
                self::normalizeSessionRole();
            } catch (\Throwable $e) {
                error_log('Auth::requireLogin error: ' . $e->getMessage());
                throw $e;
            }
        }

        public static function requireRole(string $role): void {
            try {
                self::requireLogin();
                if (!self::rolesMatch($_SESSION['role'] ?? null, $role)) {
                    self::denyAccess('Forbidden', 403);
                }
            } catch (\Throwable $e) {
                error_log('Auth::requireRole error: ' . $e->getMessage());
                throw $e;
            }
        }

        public static function enforcePathAccess(): void {
            try {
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
                    $basePath . '/index.php'
                ];
                if (in_array($path, $exempt, true)) {
                    return;
                }

                $rules = [
                    $basePath . '/admin/' => 'admin',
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
            } catch (\Throwable $e) {
                error_log('Auth::enforcePathAccess error: ' . $e->getMessage());
                throw $e;
            }
        }
    }

    Auth::enforcePathAccess();
