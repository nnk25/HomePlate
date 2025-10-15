<?php
    require_once __DIR__.'/../config.php';

    class Database {
        private $host;
        private $db_name;
        private $username;
        private $password;
        public $conn;

        public function __construct() {
            global $host, $db, $username, $password;
            $this->host = $host;
            $this->db_name = $db;
            $this->username = $username;
            $this->password = $password;

            $ds = "mysql:host=$host;dbname=$db";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_PERSISTENT => true,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            $this->conn = null;

            try {
                $this->conn = new PDO($ds, $this->username, $this->password, $options);

            } catch(PDOException $e) {
                throw new PDOException($e->getMessage(), (int)$e->getCode());
            }
        }

        public static function getConnection() {
            $instance = new self();
            return $instance->conn;
        }
        
        public function runQuery(string $query, array $params) {
            if($this->conn === null) {
                return ["success" => false, "error" => "Error_DB_CONNECT"];
            }
            try {
                $stmt = $this->conn->prepare($query);
                $stmt->execute($params);

                $queryType = strtoupper(strtok(trim($query), ' '));
                if ($queryType === 'SELECT') {
                    $data = $stmt->fetchAll();
                    $rowCount = $stmt->rowCount();
                    return ["success" => true, "data" => $data, "rowCount" => $rowCount];
                }
        
                return ["success" => true, "rowCount" => $stmt->rowCount()];
                
            } catch (PDOException $e) {
                throw new Error("Database query error: " . $e->getMessage());
            }
        }

        public function lastInsertId() {
            return $this->conn->lastInsertId();
        }

        public function beginTransaction() {
            return $this->conn->beginTransaction();
        }

        public function commit() {
            return $this->conn->commit();
        }

        public function rollBack() {
            return $this->conn->rollBack();
        }
    }
?>