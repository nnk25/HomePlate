<?php
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../../config.php';

class Driver {
    private $conn;
    private const PROFILE_IMAGE_DIR = __DIR__ . '/../../uploads/driver/profile_pics';
    private const PROFILE_IMAGE_WEB_PATH = APP_BASE_PATH . '/uploads/driver/profile_pics/';
    private const PROFILE_IMAGE_FALLBACK = APP_BASE_PATH . '/assets/img/icons/user.png';
    private const MAX_PROFILE_IMAGE_BYTES = 5242880;

    public function __construct() {
        $this->conn = new Database();
    }

    /**
     * Get all delivery agents with their user data.
     */
    /**
     * Admin list of delivery agents with optional search + pagination.
     *
     * Supported filters: q
     */
    public function getAllDrivers(array $filters = [], int $limit = 0, int $offset = 0) {
        try {
            $sql = "SELECT users.*, delivery_profiles.*
                 FROM delivery_profiles
                 INNER JOIN users ON delivery_profiles.user_id = users.id
                 WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $sql .= " AND (
                    users.email LIKE ?
                    OR users.username LIKE ?
                    OR users.phone LIKE ?
                    OR delivery_profiles.first_name LIKE ?
                    OR delivery_profiles.last_name LIKE ?
                    OR delivery_profiles.vehicle_type LIKE ?
                    OR delivery_profiles.vehicle_plate LIKE ?
                )";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }

            $sql .= " ORDER BY users.id DESC";
            $limit = (int) $limit;
            $offset = (int) $offset;
            if ($limit > 0) {
                $sql .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
            }

            return $this->conn->runQuery($sql, $params);
        } catch (Exception $e) {
            throw new Exception("Error fetching all drivers: " . $e->getMessage());
        }
    }

    public function countAllDrivers(array $filters = []): int {
        $sql = "SELECT COUNT(*) AS c
            FROM delivery_profiles
            INNER JOIN users ON delivery_profiles.user_id = users.id
            WHERE 1=1";
        $params = [];

        $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
        if ($q !== '') {
            $sql .= " AND (
                users.email LIKE ?
                OR users.username LIKE ?
                OR users.phone LIKE ?
                OR delivery_profiles.first_name LIKE ?
                OR delivery_profiles.last_name LIKE ?
                OR delivery_profiles.vehicle_type LIKE ?
                OR delivery_profiles.vehicle_plate LIKE ?
            )";
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $r = $this->conn->runQuery($sql, $params);
        if (!($r['success'] ?? false) || empty($r['data'])) {
            return 0;
        }
        return (int) ($r['data'][0]['c'] ?? 0);
    }

    /**
     * Get a single delivery agent by user_id.
     */
    public function getDriverById($id) {
        try {
            $result = $this->conn->runQuery(
                "SELECT users.*, delivery_profiles.*
                 FROM delivery_profiles
                 INNER JOIN users ON delivery_profiles.user_id = users.id
                 WHERE delivery_profiles.user_id = ?",
                [$id]
            );
            return ['success' => true, 'data' => $result['data'] ?? []];
        } catch (Exception $e) {
            throw new Exception("Error fetching driver by ID: " . $e->getMessage());
        }
    }

    /**
     * Create a new delivery agent profile.
     *
     * @return int The user id (delivery_profiles.user_id).
     */
    public function createDriver($userId, $driverData = []) {
        try {
            $this->conn->runQuery(
                "INSERT INTO delivery_profiles (user_id, first_name, last_name, phone)
                 VALUES (:user_id, :first_name, :last_name, :phone)",
                [
                    'user_id' => $userId,
                    'first_name' => $driverData['first_name'] ?? '',
                    'last_name' => $driverData['last_name'] ?? '',
                    'phone' => $driverData['phone'] ?? '',
                ]
            );
            return (int) $userId;
        } catch (Exception $e) {
            throw new Exception("Error creating driver: " . $e->getMessage());
        }
    }

    /**
     * Update name/phone for the logged-in agent (does not touch stats/balance).
     */
    public function updateBasicProfile(int $userId, array $driverData) {
        try {
            $this->conn->runQuery(
                "UPDATE delivery_profiles
                 SET first_name = ?, last_name = ?, phone = ?
                 WHERE user_id = ?",
                [
                    $driverData['first_name'] ?? '',
                    $driverData['last_name'] ?? '',
                    $driverData['phone'] ?? '',
                    $userId,
                ]
            );
            return ['success' => true];
        } catch (Exception $e) {
            throw new Exception("Error updating driver profile: " . $e->getMessage());
        }
    }

    /**
     * Full update used by admin pages.
     */
    public function updateDriver($id, $driverData) {
        try {
            $this->conn->runQuery(
                "UPDATE delivery_profiles
                 SET first_name = ?, last_name = ?, phone = ?,
                     total_deliveries = ?, rating_average = ?, account_balance = ?
                 WHERE user_id = ?",
                [
                    $driverData['first_name'] ?? '',
                    $driverData['last_name'] ?? '',
                    $driverData['phone'] ?? '',
                    $driverData['total_deliveries'] ?? 0,
                    $driverData['rating_average'] ?? 0.00,
                    $driverData['account_balance'] ?? 0.00,
                    $id,
                ]
            );
            return ['success' => true];
        } catch (Exception $e) {
            throw new Exception("Error updating driver: " . $e->getMessage());
        }
    }

    public function deleteDriver($id) {
        try {
            $this->conn->runQuery(
                "DELETE FROM delivery_profiles WHERE user_id = ?",
                [$id]
            );
            return ['success' => true];
        } catch (Exception $e) {
            throw new Exception("Error deleting driver: " . $e->getMessage());
        }
    }

    public function banDriver($id, $banStatus = true) {
        try {
            $this->conn->runQuery(
                "UPDATE users SET is_banned = ? WHERE id = ?",
                [$banStatus ? 1 : 0, $id]
            );
            return [
                'success' => true,
                'message' => $banStatus ? 'Driver banned successfully' : 'Driver unbanned successfully',
            ];
        } catch (Exception $e) {
            throw new Exception("Error banning/unbanning driver: " . $e->getMessage());
        }
    }

    public function getProfileWithUser(int $userId): array {
        try {
            $result = $this->conn->runQuery(
                "SELECT
                    dp.user_id,
                    dp.first_name,
                    dp.last_name,
                    dp.phone,
                    dp.profile_image,
                    dp.vehicle_type,
                    dp.vehicle_plate,
                    dp.total_deliveries,
                    dp.account_balance,
                    dp.rating_average,
                    dp.is_online,
                    u.email
                 FROM delivery_profiles dp
                 INNER JOIN users u ON dp.user_id = u.id
                 WHERE dp.user_id = ?
                 LIMIT 1",
                [$userId]
            );
            $row = !empty($result['data']) ? $result['data'][0] : null;
            return ['success' => true, 'data' => $row];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching driver profile: ' . $e->getMessage()];
        }
    }

    public function updateProfileAndEmail(int $userId, array $data): array {
        $first = trim((string) ($data['first_name'] ?? ''));
        $last = trim((string) ($data['last_name'] ?? ''));
        $phone = trim((string) ($data['phone'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        if ($first === '' || $last === '') {
            return ['success' => false, 'message' => 'first_name and last_name are required'];
        }
        try {
            $this->conn->runQuery(
                "UPDATE delivery_profiles SET first_name = ?, last_name = ?, phone = ? WHERE user_id = ?",
                [$first, $last, $phone, $userId]
            );
            if ($email !== '') {
                $this->conn->runQuery(
                    "UPDATE users SET email = ? WHERE id = ?",
                    [$email, $userId]
                );
            }
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error updating profile: ' . $e->getMessage()];
        }
    }

    public function updateVehicleInfo(int $userId, string $vehicleType, string $licensePlate): array {
        $vehicleType = trim($vehicleType);
        $licensePlate = trim($licensePlate);
        if ($vehicleType === '' || $licensePlate === '') {
            return ['success' => false, 'message' => 'vehicle_type and license_plate are required'];
        }
        try {
            $this->conn->runQuery(
                "UPDATE delivery_profiles SET vehicle_type = ?, vehicle_plate = ? WHERE user_id = ?",
                [$vehicleType, $licensePlate, $userId]
            );
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error updating vehicle: ' . $e->getMessage()];
        }
    }

    public function setOnlineStatus(int $userId, int $isOnline): array {
        try {
            $this->conn->runQuery(
                "UPDATE delivery_profiles SET is_online = ? WHERE user_id = ?",
                [$isOnline ? 1 : 0, $userId]
            );
            return ['success' => true, 'is_online' => (int) ($isOnline ? 1 : 0)];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error updating online status: ' . $e->getMessage()];
        }
    }

    public function getEarningsSummary(int $userId): array {
        try {
            $profileRes = $this->conn->runQuery(
                "SELECT account_balance FROM delivery_profiles WHERE user_id = ? LIMIT 1",
                [$userId]
            );
            if (empty($profileRes['data'])) {
                return ['success' => false, 'message' => 'Delivery profile not found.'];
            }

            $recentRes = $this->conn->runQuery(
                "SELECT
                    o.id, o.order_number, o.delivery_fee, o.order_status, o.created_at, o.actual_delivery_time,
                    CONCAT(cp.first_name, ' ', cp.last_name) as customer_name,
                    ckp.business_name as restaurant_name
                 FROM orders o
                 LEFT JOIN customer_profiles cp ON o.customer_id = cp.user_id
                 LEFT JOIN cook_profiles ckp ON o.cook_id = ckp.user_id
                 WHERE o.delivery_agent_id = ? AND o.order_status = 'delivered'
                 ORDER BY o.actual_delivery_time DESC
                 LIMIT 10",
                [$userId]
            );

            $todayRes = $this->conn->runQuery(
                "SELECT COUNT(*) as deliveries_count, SUM(o.delivery_fee) as total_earnings
                 FROM orders o
                 WHERE o.delivery_agent_id = ? AND o.order_status = 'delivered' AND DATE(o.actual_delivery_time) = ?",
                [$userId, date('Y-m-d')]
            );

            $week = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = date('Y-m-d', strtotime("-$i days"));
                $row = $this->conn->runQuery(
                    "SELECT SUM(o.delivery_fee) as day_earnings
                     FROM orders o
                     WHERE o.delivery_agent_id = ? AND o.order_status = 'delivered' AND DATE(o.actual_delivery_time) = ?",
                    [$userId, $date]
                );
                $week[] = [
                    'label' => date('D', strtotime("-$i days")),
                    'value' => (float) (($row['data'][0]['day_earnings'] ?? 0) ?: 0),
                ];
            }

            $month = [];
            for ($i = 3; $i >= 0; $i--) {
                $start = date('Y-m-d', strtotime("-" . (($i + 1) * 7) . " days"));
                $end = date('Y-m-d', strtotime("-" . ($i * 7) . " days"));
                $row = $this->conn->runQuery(
                    "SELECT SUM(o.delivery_fee) as week_earnings
                     FROM orders o
                     WHERE o.delivery_agent_id = ? AND o.order_status = 'delivered'
                     AND DATE(o.actual_delivery_time) BETWEEN ? AND ?",
                    [$userId, $start, $end]
                );
                $month[] = [
                    'label' => 'Week ' . (4 - $i),
                    'value' => (float) (($row['data'][0]['week_earnings'] ?? 0) ?: 0),
                ];
            }

            $year = [];
            for ($i = 11; $i >= 0; $i--) {
                $yearMonth = date('Y-m', strtotime("-$i months"));
                $row = $this->conn->runQuery(
                    "SELECT SUM(o.delivery_fee) as month_earnings
                     FROM orders o
                     WHERE o.delivery_agent_id = ? AND o.order_status = 'delivered'
                     AND DATE_FORMAT(o.actual_delivery_time, '%Y-%m') = ?",
                    [$userId, $yearMonth]
                );
                $year[] = [
                    'label' => date('M', strtotime("-$i months")),
                    'value' => (float) (($row['data'][0]['month_earnings'] ?? 0) ?: 0),
                ];
            }

            return [
                'success' => true,
                'data' => [
                    'account_balance' => (float) (($profileRes['data'][0]['account_balance'] ?? 0) ?: 0),
                    'today_deliveries' => (int) (($todayRes['data'][0]['deliveries_count'] ?? 0) ?: 0),
                    'today_earnings' => (float) (($todayRes['data'][0]['total_earnings'] ?? 0) ?: 0),
                    'today_tips' => 0.0,
                    'tips_from_customers' => 0,
                    'week_earnings' => $week,
                    'month_earnings' => $month,
                    'year_earnings' => $year,
                    'recent_deliveries' => $recentRes['data'] ?? [],
                ],
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error loading earnings summary: ' . $e->getMessage()];
        }
    }

    public function updateProfileImage(int $userId, array $file): array {
        try {
            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                return ['success' => true, 'message' => 'No new image uploaded'];
            }

            if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                return ['success' => false, 'message' => 'Image upload failed'];
            }

            $tmpPath = $file['tmp_name'] ?? '';
            $origName = $file['name'] ?? '';
            $size = (int) ($file['size'] ?? 0);
            if ($tmpPath === '' || $origName === '') {
                return ['success' => false, 'message' => 'Invalid upload payload'];
            }
            if ($size <= 0 || $size > self::MAX_PROFILE_IMAGE_BYTES) {
                return ['success' => false, 'message' => 'Image must be between 1B and 5MB'];
            }

            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowedExts, true)) {
                return ['success' => false, 'message' => 'Only JPG, PNG, and WEBP are allowed'];
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = strtolower((string) $finfo->file($tmpPath));
            $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($mime, $allowedMime, true)) {
                return ['success' => false, 'message' => 'Invalid image MIME type'];
            }

            if (!is_dir(self::PROFILE_IMAGE_DIR) && !mkdir(self::PROFILE_IMAGE_DIR, 0775, true) && !is_dir(self::PROFILE_IMAGE_DIR)) {
                return ['success' => false, 'message' => 'Failed to create profile image directory'];
            }

            $currentRes = $this->conn->runQuery("SELECT profile_image FROM delivery_profiles WHERE user_id = ? LIMIT 1", [$userId]);
            $oldFilename = ($currentRes['success'] && !empty($currentRes['data'])) ? (string) ($currentRes['data'][0]['profile_image'] ?? '') : '';

            $unique = sprintf('drv_%d_%s.%s', $userId, bin2hex(random_bytes(8)), $ext);
            $destPath = self::PROFILE_IMAGE_DIR . DIRECTORY_SEPARATOR . $unique;
            if (!move_uploaded_file($tmpPath, $destPath)) {
                return ['success' => false, 'message' => 'Failed to move uploaded image'];
            }

            $this->conn->runQuery("UPDATE delivery_profiles SET profile_image = ? WHERE user_id = ?", [$unique, $userId]);

            if ($oldFilename !== '') {
                $oldBase = basename($oldFilename);
                $oldPath = self::PROFILE_IMAGE_DIR . DIRECTORY_SEPARATOR . $oldBase;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            return ['success' => true, 'filename' => $unique, 'url' => self::PROFILE_IMAGE_WEB_PATH . $unique];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error updating profile image: ' . $e->getMessage()];
        }
    }

    public function buildProfileImageUrl(?string $filename): string {
        $name = trim((string) $filename);
        if ($name === '') {
            return self::PROFILE_IMAGE_FALLBACK;
        }
        $base = basename($name);
        $path = self::PROFILE_IMAGE_DIR . DIRECTORY_SEPARATOR . $base;
        if (!is_file($path)) {
            return self::PROFILE_IMAGE_FALLBACK;
        }
        return self::PROFILE_IMAGE_WEB_PATH . rawurlencode($base);
    }
}
