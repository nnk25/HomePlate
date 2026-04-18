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
            $sql = "SELECT complaints.*, users.username as complainant_name
                FROM complaints
                LEFT JOIN users ON complaints.complainant_id = users.id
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
            $result = $this->conn->runQuery("SELECT complaints.*, users.username as complainant_name 
                                           FROM complaints 
                                           LEFT JOIN users ON complaints.complainant_id = users.id 
                                           WHERE complaints.complainant_id = ? ORDER BY complaints.created_at DESC", [$userId]);
            return $result;
        }

        public function countAll(array $filters = []): int {
            $sql = "SELECT COUNT(*) AS c
                FROM complaints
                LEFT JOIN users ON complaints.complainant_id = users.id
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

            $r = $this->conn->runQuery($sql, $params);
            if (!($r['success'] ?? false) || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
        }

        public function getById($id) {
            $result = $this->conn->runQuery("SELECT complaints.*, users.username as complainant_name 
                                           FROM complaints 
                                           LEFT JOIN users ON complaints.complainant_id = users.id 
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
            return $result;
        }

        public function delete($id) {
            $result = $this->conn->runQuery("DELETE FROM complaints WHERE id = ?", [$id]);
            return $result;
        }
    }