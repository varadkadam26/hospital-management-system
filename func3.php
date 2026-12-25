<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_start_session();

if (isset($_POST['adsub'])) {
    if (!hms_verify_csrf()) {
        echo "<script>alert('Session expired. Please try again.'); window.location.href = 'index.php';</script>";
        exit;
    }

    $username = trim((string)($_POST['username1'] ?? ''));
    $password = (string)($_POST['password2'] ?? '');

    $stmt = mysqli_prepare($con, 'SELECT username, password FROM admintb WHERE username = ? LIMIT 1');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if ($row && hms_verify_and_upgrade_password($con, 'admintb', 'username', (string)$row['username'], 's', $password, (string)$row['password'], false)) {
            hms_login_regenerate('admin');
            $_SESSION['username'] = $row['username'];
            header('Location: admin-panel1.php');
            exit;
        }
    }

    echo "<script>alert('Invalid Username or Password. Try Again!'); window.location.href = 'index.php';</script>";
    exit;
}
