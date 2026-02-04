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
    public function getAllSettings() {
        try {
            $query = "SELECT * FROM system_settings ORDER BY id ASC";
            return $this->conn->runQuery($query, []);
        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Error fetching settings: ' . $e->getMessage()];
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
            $query = "UPDATE system_settings 
                     SET setting_value = :value, updated_by = :updated_by 
                     WHERE setting_key = :key";
            
            $params = [
                'key' => $key,
                'value' => $value,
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
