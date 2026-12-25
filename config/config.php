<?php
/**
 * Database Configuration (Hostinger / Production Ready)
 *
 * Update these values with your Hostinger MySQL credentials from:
 * hPanel -> Databases -> Management
 *
 * Alternatively, set environment variables DB_HOST, DB_USER, DB_PASS, DB_NAME.
 */

if (!defined('DB_SERVER')) {
    define('DB_SERVER', getenv('DB_HOST') ?: 'localhost');
}
if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: 'your_db_username');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', getenv('DB_PASS') ?: 'your_db_password');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'your_db_name');
}

mysqli_report(MYSQLI_REPORT_OFF);

$con = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

if (!$con) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    die('Database connection error. Please check config/config.php.');
}

mysqli_set_charset($con, 'utf8mb4');

