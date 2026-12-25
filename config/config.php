<?php
/**
 * Centralized Database & Application Configuration Loader
 *
 * Priority:
 *  1. config/production.php (gitignored, recommended on Hostinger)
 *  2. Environment variables (DB_HOST, DB_USER, DB_PASS, DB_NAME, SMTP_*)
 *
 * Never exposes credentials or detailed SQL errors to public users.
 */

$__hms_prod_file = __DIR__ . '/production.php';
$__hms_cfg = [];
if (is_file($__hms_prod_file)) {
    $loaded = require $__hms_prod_file;
    if (is_array($loaded)) {
        $__hms_cfg = $loaded;
    }
}

$__hms_get = static function (string $key, $default = '') use ($__hms_cfg) {
    if (array_key_exists($key, $__hms_cfg) && $__hms_cfg[$key] !== null && $__hms_cfg[$key] !== '') {
        return $__hms_cfg[$key];
    }
    $env = getenv($key);
    return ($env !== false && $env !== '') ? $env : $default;
};

if (!defined('DB_HOST')) {
    define('DB_HOST', (string)$__hms_get('DB_HOST', 'localhost'));
}
if (!defined('DB_USER')) {
    define('DB_USER', (string)$__hms_get('DB_USER', ''));
}
if (!defined('DB_PASS')) {
    define('DB_PASS', (string)$__hms_get('DB_PASS', ''));
}
if (!defined('DB_NAME')) {
    define('DB_NAME', (string)$__hms_get('DB_NAME', ''));
}

// SMTP settings (optional)
if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', (string)$__hms_get('SMTP_HOST', 'smtp.hostinger.com'));
}
if (!defined('SMTP_PORT')) {
    define('SMTP_PORT', (int)$__hms_get('SMTP_PORT', 587));
}
if (!defined('SMTP_USERNAME')) {
    define('SMTP_USERNAME', (string)$__hms_get('SMTP_USERNAME', ''));
}
if (!defined('SMTP_PASSWORD')) {
    define('SMTP_PASSWORD', (string)$__hms_get('SMTP_PASSWORD', ''));
}
if (!defined('SMTP_ENCRYPTION')) {
    define('SMTP_ENCRYPTION', strtolower((string)$__hms_get('SMTP_ENCRYPTION', 'tls')));
}
if (!defined('SMTP_FROM_NAME')) {
    define('SMTP_FROM_NAME', (string)$__hms_get('SMTP_FROM_NAME', 'Global Hospitals'));
}
if (!defined('SESSION_TIMEOUT')) {
    define('SESSION_TIMEOUT', (int)$__hms_get('SESSION_TIMEOUT', 1800));
}

// Backwards-compatible aliases
if (!defined('DB_SERVER')) {
    define('DB_SERVER', DB_HOST);
}

// Prevent PHP from exposing errors publicly in production
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Fail safely if credentials are missing or still set to template placeholders
if (
    DB_USER === '' || DB_NAME === '' ||
    DB_USER === 'HOSTINGER_DATABASE_USERNAME' ||
    DB_NAME === 'HOSTINGER_DATABASE_NAME'
) {
    error_log('HMS config error: Database credentials are not configured in config/production.php.');
    http_response_code(503);
    die('Service temporarily unavailable. Database configuration is missing.');
}

// Reuse a single centralized mysqli connection
if (!isset($con) || !($con instanceof mysqli)) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $con = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$con) {
        error_log('HMS DB connection failed: ' . mysqli_connect_error());
        http_response_code(500);
        die('Database connection error. Please try again later.');
    }
    mysqli_set_charset($con, 'utf8mb4');
}
