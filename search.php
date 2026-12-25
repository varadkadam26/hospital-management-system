<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_require_role('doctor');

if (isset($_POST['search_submit'])) {
    $contact = trim((string)($_POST['contact'] ?? ''));
    $docname = (string)$_SESSION['dname'];

    $stmt = mysqli_prepare(
        $con,
        'SELECT fname, lname, email, contact, appdate, apptime FROM appointmenttb WHERE contact = ? AND doctor = ?'
    );
    $rows = [];
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ss', $contact, $docname);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
        }
        mysqli_stmt_close($stmt);
    }

    echo '<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Search Results</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css" integrity="sha384-/Y6pD6FV/Vv2HJnA6t+vslU6fwYXjCFtcEpHbNJ0lyAFsXTsjBbfaDjzALeQsN6M" crossorigin="anonymous">
  </head>
  <body style="background-color:#342ac1;color:white;text-align:center;padding-top:50px;">
  <div class="container" style="text-align:left;">
  <center><h3>Search Results</h3></center><br>
  <table class="table table-hover">
  <thead>
    <tr>
      <th>First Name</th>
      <th>Last Name</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Appointment Date</th>
      <th>Appointment Time</th>
    </tr>
  </thead>
  <tbody>';

    foreach ($rows as $row) {
        echo '<tr>
      <td>' . e($row['fname']) . '</td>
      <td>' . e($row['lname']) . '</td>
      <td>' . e($row['email']) . '</td>
      <td>' . e($row['contact']) . '</td>
      <td>' . e($row['appdate']) . '</td>
      <td>' . e($row['apptime']) . '</td>
    </tr>';
    }

    echo '</tbody></table></div>
<div><a href="doctor-panel.php" class="btn btn-light">Go Back</a></div>
</body>
</html>';
}
