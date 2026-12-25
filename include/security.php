<?php
/**
 * Security Helpers: Sessions, Role Guards, CSRF, XSS, Password Migration
 */

if (!function_exists('hms_start_session')) {
    function hms_start_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            hms_enforce_session_timeout();
            return;
        }

        $isHttps = (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) ||
            (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        );

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_start();
        hms_enforce_session_timeout();
    }
}

if (!function_exists('hms_enforce_session_timeout')) {
    function hms_enforce_session_timeout(): void
    {
        $timeout = defined('SESSION_TIMEOUT') ? (int)SESSION_TIMEOUT : 1800;
        if (isset($_SESSION['last_activity']) && (time() - (int)$_SESSION['last_activity']) > $timeout) {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
            }
            session_destroy();
            header('Location: index.php?timeout=1');
            exit;
        }
        $_SESSION['last_activity'] = time();
    }
}

if (!function_exists('hms_login_regenerate')) {
    function hms_login_regenerate(string $role): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['role'] = $role;
        $_SESSION['last_activity'] = time();
    }
}

if (!function_exists('hms_require_role')) {
    function hms_require_role(string $expectedRole, string $redirectTo = 'index.php'): void
    {
        hms_start_session();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== $expectedRole) {
            header('Location: ' . $redirectTo);
            exit;
        }
    }
}

if (!function_exists('hms_csrf_token')) {
    function hms_csrf_token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            hms_start_session();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('hms_csrf_field')) {
    function hms_csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(hms_csrf_token()) . '">';
    }
}

if (!function_exists('hms_verify_csrf')) {
    function hms_verify_csrf(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            hms_start_session();
        }
        $sent = $_POST['csrf_token'] ?? '';
        $known = $_SESSION['csrf_token'] ?? '';
        return ($sent !== '' && $known !== '' && hash_equals($known, $sent));
    }
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Verifies a password against a stored bcrypt/argon2 hash.
 *
 * Safe one-time migration: if the stored value is not yet hashed by
 * password_hash() (legacy import), verifies using hash_equals() and
 * immediately upgrades the stored value in MySQL to password_hash().
 *
 * Returns true if the password matches, false otherwise.
 */
if (!function_exists('hms_verify_and_upgrade_password')) {
    function hms_verify_and_upgrade_password(
        mysqli $con,
        string $table,
        string $keyCol,
        $keyVal,
        string $keyType,
        string $inputPassword,
        string $storedHash,
        bool $alsoUpdateCpassword = false
    ): bool {
        $info = password_get_info($storedHash);

        if (!empty($info['algo'])) {
            if (!password_verify($inputPassword, $storedHash)) {
                return false;
            }
            if (password_needs_rehash($storedHash, PASSWORD_DEFAULT)) {
                $newHash = password_hash($inputPassword, PASSWORD_DEFAULT);
                hms_update_password_hash($con, $table, $keyCol, $keyVal, $keyType, $newHash, $alsoUpdateCpassword);
            }
            return true;
        }

        // Legacy plaintext account: one-time upgrade to password_hash() on valid login
        if ($storedHash !== '' && hash_equals($storedHash, $inputPassword)) {
            $newHash = password_hash($inputPassword, PASSWORD_DEFAULT);
            hms_update_password_hash($con, $table, $keyCol, $keyVal, $keyType, $newHash, $alsoUpdateCpassword);
            return true;
        }

        return false;
    }
}

if (!function_exists('hms_update_password_hash')) {
    function hms_update_password_hash(
        mysqli $con,
        string $table,
        string $keyCol,
        $keyVal,
        string $keyType,
        string $newHash,
        bool $alsoUpdateCpassword
    ): void {
        $allowedTables = ['admintb', 'doctb', 'patreg'];
        $allowedCols = ['username', 'email', 'pid'];
        if (!in_array($table, $allowedTables, true) || !in_array($keyCol, $allowedCols, true)) {
            return;
        }
        if ($alsoUpdateCpassword) {
            $sql = "UPDATE `$table` SET `password` = ?, `cpassword` = ? WHERE `$keyCol` = ?";
            $stmt = mysqli_prepare($con, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ss' . $keyType, $newHash, $newHash, $keyVal);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $sql = "UPDATE `$table` SET `password` = ? WHERE `$keyCol` = ?";
            $stmt = mysqli_prepare($con, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 's' . $keyType, $newHash, $keyVal);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }
}

