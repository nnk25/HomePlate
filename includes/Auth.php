<?php
require_once __DIR__.'/jwt.php';
require_once __DIR__.'/../config/database.php';

class Auth {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function authenticate() {
        $headers = getallheaders();
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
        
        if (!$authHeader) {
            return false;
        }
        
        $token = str_replace('Bearer ', '', $authHeader);
        $decoded = JWT::decode($token);
        
        if (!$decoded) {
            return false;
        }
        

        if ($decoded['exp'] < time()) {
            return false;
        }
        
        return $decoded;
    }

    public function checkUserExists($email) {
        $query = "SELECT u.id  FROM users u WHERE u.email=:email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            return Response::success($user['id']);
        }
            return Response::error("User not found");
    }
    
    public function login($email, $password) {
        $query = "SELECT u.id, u.email, u.password_hash, u.is_active, u.is_banned 
                  FROM users u WHERE u.email = :email";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user['is_banned']) {
                return ['error' => 'Account is banned'];
            }
            
            if (!$user['is_active']) {
                return ['error' => 'Account is inactive'];
            }
            
            if (password_verify($password, $user['password_hash'])) {

                $roleQuery = "SELECT role FROM user_roles WHERE user_id = :user_id AND is_active = 1";
                $roleStmt = $this->conn->prepare($roleQuery);
                $roleStmt->bindParam(':user_id', $user['id']);
                $roleStmt->execute();
                $roles = $roleStmt->fetchAll(PDO::FETCH_COLUMN);
                
                $payload = [
                    'user_id' => $user['id'],
                    'email' => $user['email'],
                    'roles' => $roles,
                    'exp' => time() + (24 * 60 * 60) // 24 hours
                ];
                
                $token = JWT::encode($payload);
                
                return [
                    'success' => true,
                    'token' => $token,
                    'user' => [
                        'id' => $user['id'],
                        'email' => $user['email'],
                        'roles' => $roles
                    ]
                ];
            }
        }
        
        return ['error' => 'Invalid credentials'];
    }
    
    public function register($email, $password, $role = 'customer') {

        $checkQuery = "SELECT id FROM users WHERE email = :email";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            return ['error' => 'Email already exists'];
        }
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $this->conn->beginTransaction();
            

            $userQuery = "INSERT INTO users (email, password_hash) VALUES (:email, :password_hash)";
            $userStmt = $this->conn->prepare($userQuery);
            $userStmt->bindParam(':email', $email);
            $userStmt->bindParam(':password_hash', $hashedPassword);
            $userStmt->execute();
            
            $userId = $this->conn->lastInsertId();
            

            $roleQuery = "INSERT INTO user_roles (user_id, role) VALUES (:user_id, :role)";
            $roleStmt = $this->conn->prepare($roleQuery);
            $roleStmt->bindParam(':user_id', $userId);
            $roleStmt->bindParam(':role', $role);
            $roleStmt->execute();
            
            $this->conn->commit();
            
            return ['success' => true, 'user_id' => $userId];
            
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['error' => 'Registration failed'];
        }
    }
}