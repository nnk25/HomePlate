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
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
        }
        return $this->conn;
    }

    public function runQuery($query, $params=[]) {
        if($this->conn != null) {
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $result = null;
            if($stmt) {
                $rowCount = $stmt->rowCount();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                return ["result" => $result, "rowCount"=>$rowCount, "success"=>true];
            }
            return ["success"=>false];
        }
        return ["success"=>false];
        
    }
}