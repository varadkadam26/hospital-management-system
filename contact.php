<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_start_session();

if (isset($_POST['btnSubmit'])) {
    $name = trim((string)($_POST['txtName'] ?? ''));
    $email = trim((string)($_POST['txtEmail'] ?? ''));
    $contact = trim((string)($_POST['txtPhone'] ?? ''));
    $message = trim((string)($_POST['txtMsg'] ?? ''));

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $contact === '' || $message === '') {
        echo '<script>alert("Please fill in all fields with valid details."); window.location.href = "contact.html";</script>';
        exit;
    }

    $stmt = mysqli_prepare($con, 'INSERT INTO contact (name, email, contact, message) VALUES (?, ?, ?, ?)');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $contact, $message);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            echo '<script>alert("Message sent successfully!"); window.location.href = "contact.html";</script>';
            exit;
        }
    }

    echo '<script>alert("Unable to send message right now. Please try again."); window.location.href = "contact.html";</script>';
    exit;
}

header('Location: contact.html');
exit;
