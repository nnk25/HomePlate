<?php

class Settings {
    private $conn;

    public function __construct() {
        require_once __DIR__ . '/../config.php';
        $this->conn = new Database();
    }

    /**
     * Get all system settings
     */
    public function getAllSettings(array $filters = [], int $limit = 0, int $offset = 0) {
        try {
            $query = "SELECT * FROM system_settings WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $query .= " AND (setting_key LIKE ? OR description LIKE ?)";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
            }

            $query .= " ORDER BY id ASC";

            $limit = (int) $limit;
            $offset = (int) $offset;
            if ($limit > 0) {
                $query .= " LIMIT " . max(0, $limit) . " OFFSET " . max(0, $offset);
            }

            return $this->conn->runQuery($query, $params);
        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Error fetching settings: ' . $e->getMessage()];
        }
    }

    public function countAllSettings(array $filters = []): int {
        try {
            $query = "SELECT COUNT(*) AS c FROM system_settings WHERE 1=1";
            $params = [];

            $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
            if ($q !== '') {
                $query .= " AND (setting_key LIKE ? OR description LIKE ?)";
                $like = '%' . $q . '%';
                $params[] = $like;
                $params[] = $like;
            }

            $r = $this->conn->runQuery($query, $params);
            if (!($r['success'] ?? false) || empty($r['data'])) {
                return 0;
            }
            return (int) ($r['data'][0]['c'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Get a specific setting by key
     */
    public function getSetting($key) {
        try {
            $query = "SELECT * FROM system_settings WHERE setting_key = :key LIMIT 1";
            $result = $this->conn->runQuery($query, ['key' => $key]);
            
            if ($result['success'] && !empty($result['data'])) {
                return ['success' => true, 'data' => $result['data'][0]];
            }
            
            return ['success' => false, 'message' => 'Setting not found'];
        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Error fetching setting: ' . $e->getMessage()];
        }
    }

    /**
     * Update a setting value
     */
    public function updateSetting($key, $value, $updatedBy = null) {
        try {
            // If value looks numeric after stripping currency/unit symbols, store the clean number
            $cleanValue = preg_replace('/[^0-9.\-]/', '', $value);
            if ($cleanValue !== '' && is_numeric($cleanValue)) {
                $value = $cleanValue;
            }

            $query = "UPDATE system_settings 
                     SET setting_value = :value, updated_by = :updated_by 
                     WHERE setting_key = :key";
            
            $params = [
                'key'        => $key,
                'value'      => $value,
                'updated_by' => $updatedBy
            ];
            
            $result = $this->conn->runQuery($query, $params);
            
            if ($result['success']) {
                return ['success' => true, 'message' => 'Setting updated successfully'];
            }
            
            return ['success' => false, 'message' => 'Failed to update setting'];
        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Error updating setting: ' . $e->getMessage()];
        }
    }

    /**
     * Get the current delivery fee
     */
    public function getDeliveryFee() {
        $result = $this->getSetting('default_delivery_fee');
        if ($result['success']) {
            return ['success' => true, 'fee' => $result['data']['setting_value']];
        }
        return $result;
    }

    /**
     * Update the delivery fee
     */
    public function updateDeliveryFee($amount, $updatedBy = null) {
        // Validate amount
        if (!is_numeric($amount) || $amount < 0) {
            return ['success' => false, 'message' => 'Invalid delivery fee amount'];
        }
        
        return $this->updateSetting('default_delivery_fee', $amount, $updatedBy);
    }
}

?>
