<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_require_role('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Messages</title>
  <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css" integrity="sha384-/Y6pD6FV/Vv2HJnA6t+vslU6fwYXjCFtcEpHbNJ0lyAFsXTsjBbfaDjzALeQsN6M" crossorigin="anonymous">
</head>
<body>
<?php
if (isset($_POST['mes_search_submit'])) {
    $contact = trim((string)($_POST['mes_contact'] ?? ''));
    $stmt = mysqli_prepare($con, 'SELECT name, email, contact, message FROM contact WHERE contact = ? LIMIT 1');
    $row = null;
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $contact);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
    }

    if (!$row) {
        echo "<script>alert('No entries found! Please enter valid details'); window.location.href = 'admin-panel1.php#list-mes';</script>";
    } else {
        echo "<div class='container-fluid' style='margin-top:50px;'>
<div class='card'>
<div class='card-body' style='background-color:#342ac1;color:#ffffff;'>
<table class='table table-hover'>
  <thead>
    <tr>
      <th scope='col'>User Name</th>
      <th scope='col'>Email</th>
      <th scope='col'>Contact</th>
      <th scope='col'>Message</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>" . e($row['name']) . "</td>
      <td>" . e($row['email']) . "</td>
      <td>" . e($row['contact']) . "</td>
      <td>" . e($row['message']) . "</td>
    </tr>
  </tbody>
</table>
<center><a href='admin-panel1.php' class='btn btn-light'>Back to Dashboard</a></center>
</div></div></div>";
    }
}
?>
</body>
</html>
