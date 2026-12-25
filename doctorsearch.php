<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_require_role('admin');

$row = null;
$email = '';
if (isset($_POST['doctor_search_submit'])) {
    $email = trim((string)($_POST['doctor_contact'] ?? ''));
    $stmt = mysqli_prepare($con, 'SELECT username, email, spec, docFees FROM doctb WHERE email = ? LIMIT 1');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = 'Doctor Search — Global Hospitals';
$isDashboard = true;
require __DIR__ . '/include/layout_head.php';
?>
<main class="hms-content" style="max-width:960px;margin:0 auto;">
  <div class="hms-page-header">
    <div><h1>Doctor Search Results</h1><p>Lookup by email: <strong><?php echo e($email); ?></strong></p></div>
    <a href="admin-panel1.php#list-doc" class="hms-btn hms-btn-outline"><i data-lucide="arrow-left"></i> Back to Dashboard</a>
  </div>
  <div class="hms-card">
    <?php if (!$row): ?>
      <div class="hms-empty"><div class="hms-empty-icon"><i data-lucide="search-x"></i></div><h4>No doctor found</h4><p>Verify the email address and try again.</p></div>
    <?php else: ?>
      <div class="hms-table-wrap">
        <table class="hms-table">
          <thead><tr><th>Username</th><th>Specialization</th><th>Email</th><th>Consultancy Fees</th></tr></thead>
          <tbody>
            <tr>
              <td><strong>Dr. <?php echo e($row['username']); ?></strong></td>
              <td><span class="hms-badge hms-badge-info"><?php echo e($row['spec']); ?></span></td>
              <td><?php echo e($row['email']); ?></td>
              <td>Rs. <?php echo e($row['docFees']); ?></td>
            </tr>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/include/layout_footer.php'; ?>
