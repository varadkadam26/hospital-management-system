<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_start_session();

if (isset($_POST['patsub1'])) {
    if (!hms_verify_csrf()) {
        echo "<script>alert('Session expired. Please try again.'); window.location.href = 'index.php';</script>";
        exit;
    }

    $fname = trim((string)($_POST['fname'] ?? ''));
    $lname = trim((string)($_POST['lname'] ?? ''));
    $gender = trim((string)($_POST['gender'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $contact = trim((string)($_POST['contact'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $cpassword = (string)($_POST['cpassword'] ?? '');

    if ($password !== $cpassword) {
        header('Location: error1.php');
        exit;
    }

    if ($fname === '' || $lname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        echo "<script>alert('Please enter valid registration details (password min 6 chars).'); window.location.href = 'index.php';</script>";
        exit;
    }

    // Prevent duplicate email registrations
    $chk = mysqli_prepare($con, 'SELECT pid FROM patreg WHERE email = ? LIMIT 1');
    if ($chk) {
        mysqli_stmt_bind_param($chk, 's', $email);
        mysqli_stmt_execute($chk);
        $chkRes = mysqli_stmt_get_result($chk);
        $exists = $chkRes && mysqli_fetch_assoc($chkRes);
        mysqli_stmt_close($chk);
        if ($exists) {
            echo "<script>alert('An account with this email already exists. Please log in.'); window.location.href = 'index1.php';</script>";
            exit;
        }
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare(
        $con,
        'INSERT INTO patreg (fname, lname, gender, email, contact, password, cpassword) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sssssss', $fname, $lname, $gender, $email, $contact, $hashedPassword, $hashedPassword);
        $ok = mysqli_stmt_execute($stmt);
        $newPid = $ok ? (int)mysqli_insert_id($con) : 0;
        mysqli_stmt_close($stmt);

        if ($ok && $newPid > 0) {
            hms_login_regenerate('patient');
            $_SESSION['pid'] = $newPid;
            $_SESSION['username'] = $fname . ' ' . $lname;
            $_SESSION['fname'] = $fname;
            $_SESSION['lname'] = $lname;
            $_SESSION['gender'] = $gender;
            $_SESSION['contact'] = $contact;
            $_SESSION['email'] = $email;
            header('Location: admin-panel.php');
            exit;
        }
    }

    echo "<script>alert('Unable to register right now. Please try again.'); window.location.href = 'index.php';</script>";
    exit;
}
