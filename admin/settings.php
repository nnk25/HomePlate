<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/settings.css">
</head>
<body>
     <?php
          require_once __DIR__ . '/../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("admin")) {
            header("Location: ../login/");
            exit;
        }
    ?>

    <?php
        include "../includes/components/navbar.php";
        ?>
    <div class="container">
        <?php
        include "../includes/components/sidebar.php";
    ?> 

    <?php
        // Load settings from database
        require_once __DIR__ . '/../includes/Settings.php';
        $settingsObj = new Settings();
        $limit = 20;
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;
        $filters = ['q' => $_GET['q'] ?? ''];
        $totalRows = $settingsObj->countAllSettings($filters);

        $settingsResult = $settingsObj->getAllSettings($filters, $limit, $offset);
        $settingsData = $settingsResult['success'] ? ($settingsResult['data'] ?? []) : [];
    ?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Settings</h1>
            </div>

            <!-- System Settings Section -->
            <div class="settings-section">
                <div class="section-header">
                    <h2>System Settings</h2>
                    <p>Configure global application settings and parameters</p>
                </div>
                <div class="section-content">
                    <div class="controls">
                        <div class="search-filter">
                            <div class="search-box">
                                <input type="text" id="searchSettings" placeholder="Search settings...">
                            </div>
                        </div>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Key</th>
                                    <th>Value</th>
                                    <th>Description</th>
                                    <th>Last Updated</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($settingsData)) {
                                    foreach ($settingsData as $setting) {
                                        $displayValue = $setting['setting_value'];

                                        // Extract clean numeric value — handles corrupted stored values like 'Rs. 50.00'
                                        $cleanNumeric = (float) preg_replace('/[^0-9.\-]/', '', $setting['setting_value']);
                                        
                                        // Format display value based on key
                                        if (strpos($setting['setting_key'], 'commission_rate') !== false) {
                                            $displayValue = ($cleanNumeric * 100) . '%';
                                        } elseif (strpos($setting['setting_key'], 'fee') !== false || strpos($setting['setting_key'], 'threshold') !== false) {
                                            $displayValue = 'Rs. ' . number_format($cleanNumeric, 2);
                                        } elseif (strpos($setting['setting_key'], 'distance') !== false) {
                                            $displayValue = $cleanNumeric . ' km';
                                        }
                                        
                                        $updated = date('Y-m-d H:i:s', strtotime($setting['updated_at']));
                                        
                                        // data-raw always holds the clean numeric value for the edit modal
                                        $rawValue = htmlspecialchars((string)$cleanNumeric, ENT_QUOTES, 'UTF-8');
                                        echo "<tr>
                                                <td>{$setting['id']}</td>
                                                <td>{$setting['setting_key']}</td>
                                                <td data-raw=\"{$rawValue}\">{$displayValue}</td>
                                                <td>{$setting['description']}</td>
                                                <td>{$updated}</td>
                                                <td>
                                                    <button class='btn btn-outline btn-sm' onclick='editSetting(\"{$setting['setting_key']}\")'> Edit</button>
                                                </td>
                                            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' style='text-align: center;'>No settings found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                        <?php
                            include "../includes/components/pagination.php";
                        ?>
                    </div>
                </div>
            </div>


        </main>
    </div>

    <!-- Edit System Setting Modal -->
    <div id="editSettingModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit System Setting</h3>
                <span class="close" onclick="closeModal('editSettingModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form id="editSettingForm" onsubmit="saveSetting(event)">
                    <div class="form-group">
                        <label>Setting Key</label>
                        <input type="text" name="setting_key" readonly>
                    </div>
                    <div class="form-group">
                        <label>Value</label>
                        <input type="text" name="setting_value" placeholder="Enter setting value" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" placeholder="Enter setting description" readonly></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('editSettingModal')">Cancel</button>
                <button type="submit" form="editSettingForm" class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>

<script src="../assets/js/admin/table-filters.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.initTableFilters !== 'function') return;
        window.initTableFilters({
            bindings: [
                { selector: '#searchSettings', param: 'q' }
            ],
            debounceMs: 350
        });
    });
</script>
<script src="../assets/js/admin/admin-settings.js"></script>
</body>
</html>
