<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_require_role('doctor');

$rows = [];
$contact = '';
if (isset($_POST['search_submit'])) {
    $contact = trim((string)($_POST['contact'] ?? ''));
    $docname = (string)$_SESSION['dname'];
    $stmt = mysqli_prepare($con, 'SELECT fname, lname, email, contact, appdate, apptime FROM appointmenttb WHERE contact = ? AND doctor = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ss', $contact, $docname);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($result && ($row = mysqli_fetch_assoc($result))) { $rows[] = $row; }
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = 'Patient Search Results — Global Hospitals';
$isDashboard = true;
require __DIR__ . '/include/layout_head.php';
?>
<main class="hms-content" style="max-width:1040px;margin:0 auto;">
  <div class="hms-page-header">
    <div>
      <h1>Patient Search Results</h1>
      <p>Matching appointments for contact: <strong><?php echo e($contact); ?></strong></p>
    </div>
    <a href="doctor-panel.php" class="hms-btn hms-btn-outline"><i data-lucide="arrow-left"></i> Back to Dashboard</a>
  </div>
  <div class="hms-card">
    <?php if (empty($rows)): ?>
      <div class="hms-empty">
        <div class="hms-empty-icon"><i data-lucide="search-x"></i></div>
        <h4>No matching appointments found</h4>
        <p>Check the phone number and try again.</p>
      </div>
    <?php else: ?>
      <div class="hms-table-wrap">
        <table class="hms-table">
          <thead><tr><th>First Name</th><th>Last Name</th><th>Email</th><th>Contact</th><th>Date</th><th>Time</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
            <tr>
              <td><?php echo e($row['fname']); ?></td>
              <td><?php echo e($row['lname']); ?></td>
              <td><?php echo e($row['email']); ?></td>
              <td><?php echo e($row['contact']); ?></td>
              <td><?php echo e($row['appdate']); ?></td>
              <td><?php echo e($row['apptime']); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/include/layout_footer.php'; ?>
