<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_start_session();

if (isset($_POST['docsub1'])) {
    if (!hms_verify_csrf()) {
        echo "<script>alert('Session expired. Please try again.'); window.location.href = 'index.php';</script>";
        exit;
    }

    $dname = trim((string)($_POST['username3'] ?? ''));
    $dpass = (string)($_POST['password3'] ?? '');

    $stmt = mysqli_prepare($con, 'SELECT username, password FROM doctb WHERE username = ? LIMIT 1');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $dname);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if ($row && hms_verify_and_upgrade_password($con, 'doctb', 'username', (string)$row['username'], 's', $dpass, (string)$row['password'], false)) {
            hms_login_regenerate('doctor');
            $_SESSION['dname'] = $row['username'];
            header('Location: doctor-panel.php');
            exit;
        }
    }

    echo "<script>alert('Invalid Username or Password. Try Again!'); window.location.href = 'index.php';</script>";
    exit;
}

function display_docs()
{
    global $con;
    $query = 'SELECT username FROM doctb ORDER BY username ASC';
    $result = mysqli_query($con, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $name = e($row['username']);
            echo '<option value="' . $name . '">' . $name . '</option>';
        }
    }
}
