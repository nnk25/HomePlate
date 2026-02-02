<?php
    require_once __DIR__.'/Database.php';
    class Message {
        private $conn;

        public function __construct() {
            $this->conn = new Database();
        }

        public function sendMessage($senderId, $receiverId, $orderId, $content) {
            $query = "INSERT INTO messages (sender_id, receiver_id, order_number, message_text, is_read) VALUES (?, ?, ?, ?, 0)";
            $params = [$senderId, $receiverId, $orderId, $content];
            try {
                return $this->conn->runQuery($query, $params);
            } catch(Exception $e) {
                throw new Exception("Error fetching messages: ", $e->getMessage());
            }
        }

        public function getAllMessageByUser($clientId, $userId, $orderNumber) {
            $query = "SELECT m.* FROM messages as m
            WHERE ((m.sender_id = ? AND m.receiver_id=?) OR (m.sender_id = ? AND m.receiver_id=?)) AND m.order_number = ? ORDER BY m.created_at DESC";
            $params = [$clientId, $userId, $userId, $clientId, $orderNumber];
            try{
                return $this->conn->runQuery($query, $params);
            } catch(Exception $e) {
                throw new Exception("Error fetching messages: ".$e->getMessage());
        }
        }

        public function markMessagesAsRead($messageId){
            $query = "UPDATE messages SET is_read = 1 WHERE id = ?";
            $params = [$messageId];
            try {
                return $this->conn->runQuery($query, $params);
            } catch(Exception $e) {
                throw new Exception("Error fetching messages: ", $e->getMessage());
        }
        }
        
    }

?>