<?php
    require_once __DIR__.'/../config.php';
    class Database {
        private $host;
        private $db_name;
        private $username;
        private $password;
        private $port;
        public $conn;

        public function __construct() {
            $this->host = DBHOST;
            $this->port = DBPORT;
            $this->db_name = DBNAME;
            $this->username = DBUSERNAME;
            $this->password = DBPASSWORD;

            $ds = "mysql:host=$this->host;port=$this->port;dbname=$this->db_name";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_PERSISTENT => true,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            $this->conn = null;

            try {
                $this->conn = new PDO($ds, $this->username, $this->password, $options);

                // Attempt to set the session timezone to Asia/Colombo so TIMESTAMP/CURRENT_TIMESTAMP
                // behave in Asia/Colombo. If the named timezone is not available, fall back to offset.
                try {
                    $this->conn->exec("SET time_zone = 'Asia/Colombo'");
                } catch (Exception $e) {
                    try {
                        $this->conn->exec("SET time_zone = '+05:30'");
                    } catch (Exception $e2) {
                        // ignore: connection still valid, but timezone not set
                    }
                }

            } catch(PDOException $e) {
                print("<p style='color:red;text-align:center;'>Error connecting to db: ".$e->getMessage()."</p>");
                throw new PDOException($e->getMessage(), (int)$e->getCode());
            }
        }

        public function getConnection() {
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
                $queryType = trim(strtoupper(strtok(trim($query),' ')));
               
                if ($queryType === "SELECT") {
                    $data = $stmt->fetchAll();
                    $rowCount = $stmt->rowCount();
                    return ["success" => true, "data" => $data, "rowCount" => $rowCount];
                }
                else {
                    return ["success" => true, "rowCount" => $stmt->rowCount(), "lastInsertId" => $this->conn->lastInsertId()];
                }
                
            } catch (PDOException $e) {
                throw new Exception("Database query error: " . $e->getMessage());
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