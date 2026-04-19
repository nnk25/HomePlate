<?php
    require_once __DIR__ . '/Database.php';

    class Notification {
        private $conn;

        public function __construct($db = null) {
            $this->conn = $db ?? new Database();
        }

        public function create(int $userId, string $userRole, string $type, string $title, string $message, $orderId = null) {
            $sql = "INSERT INTO notifications (user_id, user_role, type, title, message, order_id) VALUES (:user_id, :user_role, :type, :title, :message, :order_id)";
            $params = [
                'user_id' => $userId,
                'user_role' => $userRole,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'order_id' => $orderId
            ];
            return $this->conn->runQuery($sql, $params);
        }

        public function pushToUser(int $userId, string $type, string $title, string $message, $orderId = null) {
            $res = $this->conn->runQuery("SELECT user_role FROM users WHERE id = ? LIMIT 1", [$userId]);
            $role = ($res['success'] && !empty($res['data'])) ? ($res['data'][0]['user_role'] ?? 'customer') : 'customer';
            return $this->create($userId, $role, $type, $title, $message, $orderId);
        }

        public function markAsRead(int $notificationId) {
            return $this->conn->runQuery("UPDATE notifications SET is_read = 1 WHERE id = ?", [$notificationId]);
        }

        public function getUnseenCountForUser(int $userId): int {
            $r = $this->conn->runQuery("SELECT COUNT(*) AS c FROM notifications WHERE user_id = ? AND is_read = 0", [$userId]);
            if (!($r['success'] ?? false) || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
        }

        public function getRecentForUser(int $userId, int $limit = 20) {
            $limit = max(1, (int)$limit);
            $sql = "SELECT * FROM notifications WHERE user_id = ? AND is_read=0 ORDER BY created_at DESC LIMIT " . $limit;
            return $this->conn->runQuery($sql, [$userId]);
        }

        public function broadcast(string $role, string $type, string $title, string $message, $orderId = null) {
            $users = $this->conn->runQuery("SELECT id FROM users WHERE user_role = ?", [$role]);
            if (!($users['success'] ?? false) || empty($users['data'])) {
                return ['success' => true, 'inserted' => 0];
            }
            $this->conn->beginTransaction();
            try {
                $count = 0;
                foreach ($users['data'] as $u) {
                    $this->create((int) $u['id'], $role, $type, $title, $message, $orderId);
                    $count++;
                }
                $this->conn->commit();
                return ['success' => true, 'inserted' => $count];
            } catch (Exception $e) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }
    }
?>
