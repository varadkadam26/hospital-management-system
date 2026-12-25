<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_require_role('admin');

$row = null;
$contact = '';
if (isset($_POST['patient_search_submit'])) {
    $contact = trim((string)($_POST['patient_contact'] ?? ''));
    $stmt = mysqli_prepare($con, 'SELECT pid, fname, lname, gender, email, contact FROM patreg WHERE contact = ? LIMIT 1');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $contact);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = 'Patient Search — Global Hospitals';
$isDashboard = true;
require __DIR__ . '/include/layout_head.php';
?>
<main class="hms-content" style="max-width:960px;margin:0 auto;">
  <div class="hms-page-header">
    <div><h1>Patient Search Results</h1><p>Lookup by contact: <strong><?php echo e($contact); ?></strong></p></div>
    <a href="admin-panel1.php#list-pat" class="hms-btn hms-btn-outline"><i data-lucide="arrow-left"></i> Back to Dashboard</a>
  </div>
  <div class="hms-card">
    <?php if (!$row): ?>
      <div class="hms-empty"><div class="hms-empty-icon"><i data-lucide="search-x"></i></div><h4>No patient found</h4><p>Verify the phone number and try again.</p></div>
    <?php else: ?>
      <div class="hms-table-wrap">
        <table class="hms-table">
          <thead><tr><th>Patient ID</th><th>Name</th><th>Gender</th><th>Email</th><th>Contact</th></tr></thead>
          <tbody>
            <tr>
              <td>#<?php echo e($row['pid']); ?></td>
              <td><strong><?php echo e($row['fname'] . ' ' . $row['lname']); ?></strong></td>
              <td><?php echo e($row['gender']); ?></td>
              <td><?php echo e($row['email']); ?></td>
              <td><?php echo e($row['contact']); ?></td>
            </tr>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/include/layout_footer.php'; ?>
