<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/include/security.php';
hms_require_role('admin');

$row = null;
$contact = '';
if (isset($_POST['mes_search_submit'])) {
    $contact = trim((string)($_POST['mes_contact'] ?? ''));
    $stmt = mysqli_prepare($con, 'SELECT name, email, contact, message FROM contact WHERE contact = ? LIMIT 1');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $contact);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = 'Message Search — Global Hospitals';
$isDashboard = true;
require __DIR__ . '/include/layout_head.php';
?>
<main class="hms-content" style="max-width:960px;margin:0 auto;">
  <div class="hms-page-header">
    <div><h1>Message Search Results</h1><p>Lookup by contact: <strong><?php echo e($contact); ?></strong></p></div>
    <a href="admin-panel1.php#list-mes" class="hms-btn hms-btn-outline"><i data-lucide="arrow-left"></i> Back to Dashboard</a>
  </div>
  <div class="hms-card">
    <?php if (!$row): ?>
      <div class="hms-empty"><div class="hms-empty-icon"><i data-lucide="search-x"></i></div><h4>No message found</h4><p>Verify the phone number and try again.</p></div>
    <?php else: ?>
      <div class="hms-table-wrap">
        <table class="hms-table">
          <thead><tr><th>Name</th><th>Email</th><th>Contact</th><th>Message</th></tr></thead>
          <tbody>
            <tr>
              <td><strong><?php echo e($row['name']); ?></strong></td>
              <td><?php echo e($row['email']); ?></td>
              <td><?php echo e($row['contact']); ?></td>
              <td><?php echo e($row['message']); ?></td>
            </tr>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/include/layout_footer.php'; ?>
