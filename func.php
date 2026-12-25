<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_start_session();

if (isset($_POST['patsub'])) {
    if (!hms_verify_csrf()) {
        echo "<script>alert('Session expired. Please try again.'); window.location.href = 'index1.php';</script>";
        exit;
    }

    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password2'] ?? '');

    $stmt = mysqli_prepare($con, 'SELECT pid, fname, lname, gender, email, contact, password FROM patreg WHERE email = ? LIMIT 1');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if ($row && hms_verify_and_upgrade_password($con, 'patreg', 'pid', (int)$row['pid'], 'i', $password, (string)$row['password'], true)) {
            hms_login_regenerate('patient');
            $_SESSION['pid'] = (int)$row['pid'];
            $_SESSION['username'] = $row['fname'] . ' ' . $row['lname'];
            $_SESSION['fname'] = $row['fname'];
            $_SESSION['lname'] = $row['lname'];
            $_SESSION['gender'] = $row['gender'];
            $_SESSION['contact'] = $row['contact'];
            $_SESSION['email'] = $row['email'];
            header('Location: admin-panel.php');
            exit;
        }
    }

    echo "<script>alert('Invalid Username or Password. Try Again!'); window.location.href = 'index1.php';</script>";
    exit;
}
