<?php

class Database {
    private $host = "localhost";
    private $db_name = "homeplate";
    private $username = "root";
    private $password = "";
    public $conn;

    public function __construct() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                                $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_PERSISTENT, true);
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }
    
    public function runQuery($query, $params=[]) {
        if($this->conn === null) {
            return ["success" => false, "error" => "Error_DB_CONNECT"];
        }
        $stmt = $this->conn->prepare($query);
        if(!$stmt) {
            return ["success" => false, "error" => $this->conn->errorInfo()]; 
        }
        if(!$stmt->execute($params)) {
            return ["success" => false, "error" => $stmt->errorInfo()]; 
        }
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $rowCount = $stmt->rowCount();
        
        return ["success" => true, "data"=>$result, "rowCount"=>$rowCount];
    }
}