<?php
const DBHOST = "homeplate-db-1";
const DBPORT = "3306";
const DBNAME = "homeplate";
const DBUSERNAME = "root";
const DBPASSWORD = "toor";

// Ensure application uses Asia/Colombo timezone
date_default_timezone_set('Asia/Colombo');


if (!defined('APP_SCHEME')) {
    define('APP_SCHEME', 'http');
}
if (!defined('APP_HOST')) {
    define('APP_HOST', $_SERVER['HTTP_HOST'] ?? 'localhost');
}
if (!defined('APP_BASE_PATH')) {
    define('APP_BASE_PATH', '/homeplate');
}
if (!defined('APP_BASE_URL')) {
    define('APP_BASE_URL', APP_SCHEME . '://' . APP_HOST . APP_BASE_PATH);
}

require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/url_helpers.php';

$db = new Database();
?>