<?php

    class Complaint {
        private $conn;
        public function __construct() {
            $this->conn = new Database();
        }


        /**
         * Admin list of complaints with optional filters + pagination.
         *
         * Supported filters: q, status, from, to
         */
        public function getAll(array $filters = [], int $limit = 0, int $offset = 0) {
            $sql = "SELECT complaints.*, u1.username as complainant_name, u2.username as against_name
                FROM complaints
                LEFT JOIN users u1 ON complaints.complainant_id = u1.id
                LEFT JOIN users u2 ON complaints.complaint_against_id = u2.id
                WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (
                    complaints.description LIKE ?
                    OR complaints.order_id LIKE ?
                    OR complaints.complaint_against_type LIKE ?
                    OR users.username LIKE ?
                )";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $status = isset($filters['status']) ? trim((string) $filters['status']) : '';
            if ($status !== '') {
                $sql .= " AND complaints.status = ?";
                $params[] = $status;
            }

            $from = isset($filters['from']) ? trim((string) $filters['from']) : '';
            if ($from !== '') {
                $sql .= " AND DATE(complaints.created_at) >= ?";
                $params[] = $from;
            }
            $to = isset($filters['to']) ? trim((string) $filters['to']) : '';
            if ($to !== '') {
                $sql .= " AND DATE(complaints.created_at) <= ?";
                $params[] = $to;
            }

            $sql .= " ORDER BY complaints.created_at DESC";

            $limit = (int) $limit;
            $offset = (int) $offset;
            if ($limit > 0) {
                $sql .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
            }

            return $this->conn->runQuery($sql, $params);
        }

        public function getComplaintsByUserId($userId) {
            $result = $this->conn->runQuery("SELECT complaints.*, u1.username as complainant_name, u2.username as against_name 
                                           FROM complaints 
                                           LEFT JOIN users u1 ON complaints.complainant_id = u1.id 
                                           LEFT JOIN users u2 ON complaints.complaint_against_id = u2.id 
                                           WHERE complaints.complainant_id = ? ORDER BY complaints.created_at DESC", [$userId]);
            return $result;
        }

        public function countAll(array $filters = []): int {
            $sql = "SELECT COUNT(*) AS c
                FROM complaints
                LEFT JOIN users u1 ON complaints.complainant_id = u1.id
                WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (
                    complaints.description LIKE ?
                    OR complaints.order_id LIKE ?
                    OR complaints.complaint_against_type LIKE ?
                    OR u1.username LIKE ?
                )";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $status = isset($filters['status']) ? trim((string) $filters['status']) : '';
            if ($status !== '') {
                $sql .= " AND complaints.status = ?";
                $params[] = $status;
            }

            $from = isset($filters['from']) ? trim((string) $filters['from']) : '';
            if ($from !== '') {
                $sql .= " AND DATE(complaints.created_at) >= ?";
                $params[] = $from;
            }
            $to = isset($filters['to']) ? trim((string) $filters['to']) : '';
            if ($to !== '') {
                $sql .= " AND DATE(complaints.created_at) <= ?";
                $params[] = $to;
            }

            $r = $this->conn->runQuery($sql, $params);
            if (!($r['success'] ?? false) || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
        }

        public function getById($id) {
            $result = $this->conn->runQuery("SELECT complaints.*, u1.username as complainant_name, u2.username as against_name 
                                           FROM complaints 
                                           LEFT JOIN users u1 ON complaints.complainant_id = u1.id 
                                           LEFT JOIN users u2 ON complaints.complaint_against_id = u2.id 
                                           WHERE complaints.id = ?", [$id]);
            return $result;
        }

        public function getByComplainantId($complainantId) {
            $result = $this->conn->runQuery("SELECT * FROM complaints WHERE complainant_id = ? ORDER BY created_at DESC", [$complainantId]);
            return $result;
        }

        public function resolve($id, $notes, $adminId) {
            $result = $this->conn->runQuery(
                "UPDATE complaints SET status = 'resolved', admin_notes = ?, resolved_by = ?, resolved_at = NOW() WHERE id = ?",
                [$notes, $adminId, $id]
            );

            if (($result['success'] ?? false)) {
                try {
                    $compl = $this->getById($id);
                    if (($compl['success'] ?? false) && !empty($compl['data'])) {
                        $c = $compl['data'][0];
                        require_once __DIR__ . '/Notification.php';
                        $notif = new Notification($this->conn);
                        $title = "Complaint #{$id} resolved";
                        $message = "Your complaint regarding order {$c['order_id']} has been resolved.";

                        if (!empty($c['complainant_id'])) {
                            $notif->create((int)$c['complainant_id'], 'customer', 'system', $title, $message, null);
                        }

                        if (!empty($c['complaint_against_id']) && in_array($c['complaint_against_type'], ['chef', 'driver', 'customer', 'cook', 'driver'], true)) {
                            $targetRole = $c['complaint_against_type'];
                            $targetMsg = "A complaint filed against you for order {$c['order_id']} has been resolved.";
                            $notif->create((int)$c['complaint_against_id'], $targetRole, $title, $targetMsg, null);
                        }
                    }
                } catch (Exception $e) {
                    error_log('Notification error on complaint resolve: ' . $e->getMessage());
                }
            }

            return $result;
        }

        public function fileComplaint($complainantId, $orderId, $againstType, $againstId, $description) {
            try {
                $againstType = strtolower(trim($againstType));
                if (!in_array($againstType, ['chef', 'driver', 'customer', 'cook', 'driver'], true)) {
                    return ['success' => false, 'message' => 'Invalid complaint against type'];
                }
                $result = $this->conn->runQuery(
                    "INSERT INTO complaints (complainant_id, order_id, complaint_against_type, complaint_against_id, description) VALUES (?, ?, ?, ?, ?)",
                    [$complainantId, $orderId, $againstType, $againstId, $description]
                );
                if (($result['success'] ?? false)) {
                    require_once __DIR__ . '/Notification.php';
                    $notif = new Notification($this->conn);
                    $title = "New Complaint Filed";
                    $message = "A new complaint has been filed against you for order {$orderId}.";

                    if (!empty($againstId) && in_array($againstType, ['chef', 'driver', 'customer', 'cook', 'driver'], true)) {
                        $targetRole = $againstType;
                        $notif->create((int)$againstId, $targetRole, $title, $message, null);
                    }
                }
                return $result;
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function delete($id) {
            $result = $this->conn->runQuery("DELETE FROM complaints WHERE id = ?", [$id]);
            return $result;
        }
    }