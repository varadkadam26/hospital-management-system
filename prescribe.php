<?php
include('func1.php');
hms_require_role('doctor');

$pid = '';
$ID = '';
$appdate = '';
$apptime = '';
$fname = '';
$lname = '';
$doctor = (string)$_SESSION['dname'];
$flashMsg = '';
$flashType = '';

if (isset($_GET['pid'], $_GET['ID'], $_GET['appdate'], $_GET['apptime'], $_GET['fname'], $_GET['lname'])) {
    $pid     = (string)$_GET['pid'];
    $ID      = (string)$_GET['ID'];
    $fname   = (string)$_GET['fname'];
    $lname   = (string)$_GET['lname'];
    $appdate = (string)$_GET['appdate'];
    $apptime = (string)$_GET['apptime'];
}

if (isset($_POST['prescribe'], $_POST['pid'], $_POST['ID'], $_POST['appdate'], $_POST['apptime'], $_POST['lname'], $_POST['fname'])) {
    $appdate      = trim((string)$_POST['appdate']);
    $apptime      = trim((string)$_POST['apptime']);
    $disease      = trim((string)($_POST['disease'] ?? ''));
    $allergy      = trim((string)($_POST['allergy'] ?? ''));
    $fname        = trim((string)$_POST['fname']);
    $lname        = trim((string)$_POST['lname']);
    $pid          = (string)$_POST['pid'];
    $ID           = (string)$_POST['ID'];
    $prescription = trim((string)($_POST['prescription'] ?? ''));

    if (!hms_verify_csrf()) {
        $flashMsg = 'Session expired. Please try again.';
        $flashType = 'warning';
    } else {
        $stmt = mysqli_prepare($con, 'INSERT INTO prestb (doctor, pid, ID, fname, lname, appdate, apptime, disease, allergy, prescription) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        if ($stmt) {
            $pidInt = (int)$pid;
            $idInt  = (int)$ID;
            mysqli_stmt_bind_param($stmt, 'siisssssss', $doctor, $pidInt, $idInt, $fname, $lname, $appdate, $apptime, $disease, $allergy, $prescription);
            if (mysqli_stmt_execute($stmt)) {
                $flashMsg = 'Prescription saved successfully.';
                $flashType = 'info';
            } else {
                $flashMsg = 'Unable to save prescription. Please try again.';
                $flashType = 'warning';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

$pageTitle = 'Write Prescription — Global Hospitals';
$isDashboard = true;
require __DIR__ . '/include/layout_head.php';
?>

<div class="hms-app">
  <aside class="hms-sidebar" id="hmsSidebar" aria-label="Doctor navigation">
    <div class="hms-sidebar-brand">
      <a class="hms-brand" href="index.php">
        <span class="hms-wordmark-bars" aria-hidden="true"><span></span><span></span></span>
        <span>Global Hospitals</span>
      </a>
    </div>
    <div class="hms-sidebar-role">Doctor Portal</div>
    <ul class="hms-sidebar-nav">
      <li><a href="doctor-panel.php" class="hms-sidebar-link"><i data-lucide="arrow-left"></i> Back to Dashboard</a></li>
      <li><a href="doctor-panel.php#appointments" class="hms-sidebar-link"><i data-lucide="calendar-check"></i> Appointments</a></li>
      <li><a href="doctor-panel.php#prescriptions" class="hms-sidebar-link active"><i data-lucide="file-text"></i> Write Prescription</a></li>
    </ul>
    <div class="hms-sidebar-footer">
      <a href="logout1.php" class="hms-sidebar-link"><i data-lucide="log-out"></i> Sign Out</a>
    </div>
  </aside>

  <div class="hms-main">
    <header class="hms-topbar">
      <div class="hms-topbar-left">
        <a href="doctor-panel.php" class="hms-btn hms-btn-outline hms-btn-sm">
          <i data-lucide="arrow-left"></i> Back
        </a>
        <h2 class="hms-topbar-title">Write Prescription</h2>
      </div>
      <div class="hms-topbar-right">
        <div class="hms-user-chip">
          <span class="hms-avatar"><?php echo e(strtoupper(substr($doctor, 0, 2))); ?></span>
          <span class="hms-user-name">Dr. <?php echo e($doctor); ?></span>
        </div>
      </div>
    </header>

    <main class="hms-content">
      <?php if ($flashMsg !== ''): ?>
      <div class="hms-alert <?php echo $flashType === 'warning' ? 'hms-alert-warning' : 'hms-alert-info'; ?>" role="alert">
        <i data-lucide="<?php echo $flashType === 'warning' ? 'alert-circle' : 'check-circle-2'; ?>"></i>
        <span><?php echo e($flashMsg); ?></span>
      </div>
      <?php endif; ?>

      <div class="hms-card" style="max-width:780px;">
        <div class="hms-card-header">
          <div>
            <h3 class="hms-card-title">Patient Consultation Details</h3>
            <p class="hms-card-subtitle">
              <?php echo e(trim($fname . ' ' . $lname) ?: 'Selected Patient'); ?>
              <?php if ($ID !== ''): ?> · Appointment #<?php echo e($ID); ?><?php endif; ?>
              <?php if ($appdate !== ''): ?> · <?php echo e($appdate . ' ' . $apptime); ?><?php endif; ?>
            </p>
          </div>
        </div>
        <div class="hms-card-body">
          <form name="prescribeform" method="post" action="prescribe.php" data-hms-form>
            <?php echo hms_csrf_field(); ?>
            <input type="hidden" name="fname" value="<?php echo e($fname); ?>">
            <input type="hidden" name="lname" value="<?php echo e($lname); ?>">
            <input type="hidden" name="appdate" value="<?php echo e($appdate); ?>">
            <input type="hidden" name="apptime" value="<?php echo e($apptime); ?>">
            <input type="hidden" name="pid" value="<?php echo e($pid); ?>">
            <input type="hidden" name="ID" value="<?php echo e($ID); ?>">

            <div class="hms-form-group">
              <label class="hms-label" for="disease">Diagnosis / Disease <span class="hms-required">*</span></label>
              <textarea id="disease" name="disease" class="hms-textarea" placeholder="Enter diagnosed condition or symptoms..." required></textarea>
            </div>

            <div class="hms-form-group">
              <label class="hms-label" for="allergy">Allergies <span class="hms-required">*</span></label>
              <textarea id="allergy" name="allergy" class="hms-textarea" placeholder="List known allergies or write 'None'..." required></textarea>
            </div>

            <div class="hms-form-group">
              <label class="hms-label" for="prescription">Prescription &amp; Instructions <span class="hms-required">*</span></label>
              <textarea id="prescription" name="prescription" class="hms-textarea" style="min-height:160px;" placeholder="Enter medicines, dosage, duration, and follow-up advice..." required></textarea>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;">
              <button type="submit" name="prescribe" class="hms-btn hms-btn-primary hms-btn-lg">
                <i data-lucide="file-check"></i>
                Save Prescription
              </button>
              <a href="doctor-panel.php" class="hms-btn hms-btn-outline hms-btn-lg">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</div>

<?php require __DIR__ . '/include/layout_footer.php'; ?>
