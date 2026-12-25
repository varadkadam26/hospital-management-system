<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_require_role('admin');

$row = null;
$contact = '';
if (isset($_POST['app_search_submit'])) {
    $contact = trim((string)($_POST['app_contact'] ?? ''));
    $stmt = mysqli_prepare($con, 'SELECT fname, lname, email, contact, doctor, docFees, appdate, apptime, userStatus, doctorStatus FROM appointmenttb WHERE contact = ? LIMIT 1');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $contact);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = 'Appointment Search — Global Hospitals';
$isDashboard = true;
require __DIR__ . '/include/layout_head.php';
?>
<main class="hms-content" style="max-width:1080px;margin:0 auto;">
  <div class="hms-page-header">
    <div><h1>Appointment Search Results</h1><p>Lookup by contact: <strong><?php echo e($contact); ?></strong></p></div>
    <a href="admin-panel1.php#list-app" class="hms-btn hms-btn-outline"><i data-lucide="arrow-left"></i> Back to Dashboard</a>
  </div>
  <div class="hms-card">
    <?php if (!$row): ?>
      <div class="hms-empty"><div class="hms-empty-icon"><i data-lucide="search-x"></i></div><h4>No appointment found</h4><p>Verify the phone number and try again.</p></div>
    <?php else:
      $u = (int)$row['userStatus']; $d = (int)$row['doctorStatus'];
      if ($u === 1 && $d === 1) { $badge = 'hms-badge-success'; $status = 'Active'; }
      elseif ($u === 0) { $badge = 'hms-badge-warning'; $status = 'Cancelled by Patient'; }
      else { $badge = 'hms-badge-danger'; $status = 'Cancelled by Doctor'; }
    ?>
      <div class="hms-table-wrap">
        <table class="hms-table">
          <thead><tr><th>Patient</th><th>Contact</th><th>Doctor</th><th>Fees</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
          <tbody>
            <tr>
              <td><strong><?php echo e($row['fname'] . ' ' . $row['lname']); ?></strong><br><span style="font-size:12px;color:var(--hms-text-muted);"><?php echo e($row['email']); ?></span></td>
              <td><?php echo e($row['contact']); ?></td>
              <td>Dr. <?php echo e($row['doctor']); ?></td>
              <td>Rs. <?php echo e($row['docFees']); ?></td>
              <td><?php echo e($row['appdate']); ?></td>
              <td><?php echo e($row['apptime']); ?></td>
              <td><span class="hms-badge <?php echo $badge; ?>"><?php echo $status; ?></span></td>
            </tr>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/include/layout_footer.php'; ?>
