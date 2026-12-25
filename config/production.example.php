<?php
/**
 * Production Configuration Template for Hostinger Shared Hosting
 *
 * INSTRUCTIONS:
 * 1. Copy this file to: config/production.php
 * 2. Replace the placeholder values with your real Hostinger credentials
 *    from hPanel -> Databases -> Management.
 * 3. NEVER commit config/production.php to GitHub (it is in .gitignore).
 */

return [
    // Hostinger MySQL Database Credentials
    'DB_HOST' => 'localhost',
    'DB_USER' => 'HOSTINGER_DATABASE_USERNAME',
    'DB_PASS' => 'HOSTINGER_DATABASE_PASSWORD',
    'DB_NAME' => 'HOSTINGER_DATABASE_NAME',

    // Optional SMTP Email Configuration (leave SMTP_USERNAME/PASSWORD empty to disable)
    'SMTP_HOST'       => 'smtp.hostinger.com',
    'SMTP_PORT'       => 587,
    'SMTP_USERNAME'   => '',
    'SMTP_PASSWORD'   => '',
    'SMTP_ENCRYPTION' => 'tls', // 'tls' or 'ssl'
    'SMTP_FROM_NAME'  => 'Global Hospitals',

    // Session timeout in seconds (default: 1800 = 30 minutes)
    'SESSION_TIMEOUT' => 1800,
];

