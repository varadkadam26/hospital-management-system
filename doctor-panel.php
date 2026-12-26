<?php
include('func1.php');
require_once __DIR__ . '/config/config.php';
hms_require_role('doctor');

$doctor = (string)$_SESSION['dname'];
$flashMsg  = '';
$flashType = '';

if (isset($_GET['cancel']) && isset($_GET['ID'])) {
    $appid = (int)$_GET['ID'];
    $cStmt = mysqli_prepare($con, 'UPDATE appointmenttb SET doctorStatus = 0 WHERE ID = ? AND doctor = ?');
    $ok = false;
    if ($cStmt) {
        mysqli_stmt_bind_param($cStmt, 'is', $appid, $doctor);
        $ok = mysqli_stmt_execute($cStmt);
        mysqli_stmt_close($cStmt);
    }

    if ($ok) {
        require_once __DIR__ . '/include/mail.php';
        $qStmt = mysqli_prepare($con, 'SELECT email FROM appointmenttb WHERE ID = ? AND doctor = ? LIMIT 1');
        if ($qStmt) {
            mysqli_stmt_bind_param($qStmt, 'is', $appid, $doctor);
            mysqli_stmt_execute($qStmt);
            $q = mysqli_stmt_get_result($qStmt);
            if ($q && ($row = mysqli_fetch_assoc($q)) && !empty($row['email'])) {
                sendMail($row['email'], 'Appointment Cancelled', 'Your appointment has been cancelled by the doctor.');
            }
            mysqli_stmt_close($qStmt);
        }
        $flashMsg  = 'Appointment #' . $appid . ' has been cancelled.';
        $flashType = 'info';
    }
}

// Fetch doctor profile
$docProfile = ['email' => '', 'spec' => '', 'docFees' => ''];
$dpf = mysqli_prepare($con, 'SELECT email, spec, docFees FROM doctb WHERE username = ? LIMIT 1');
if ($dpf) {
    mysqli_stmt_bind_param($dpf, 's', $doctor);
    mysqli_stmt_execute($dpf);
    $r = mysqli_stmt_get_result($dpf);
    if ($r && ($row = mysqli_fetch_assoc($r))) {
        $docProfile = $row;
    }
    mysqli_stmt_close($dpf);
}

// Fetch assigned appointments
$appointments = [];
$activeCount = 0;
$cancelledCount = 0;
$daStmt = mysqli_prepare($con, 'SELECT pid, ID, fname, lname, gender, email, contact, appdate, apptime, userStatus, doctorStatus FROM appointmenttb WHERE doctor = ? ORDER BY appdate DESC, apptime DESC');
if ($daStmt) {
    mysqli_stmt_bind_param($daStmt, 's', $doctor);
    mysqli_stmt_execute($daStmt);
    $res = mysqli_stmt_get_result($daStmt);
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $appointments[] = $row;
        if ((int)$row['userStatus'] === 1 && (int)$row['doctorStatus'] === 1) {
            $activeCount++;
        } else {
            $cancelledCount++;
        }
    }
    mysqli_stmt_close($daStmt);
}

// Fetch prescriptions written by doctor
$prescriptions = [];
$dpStmt = mysqli_prepare($con, 'SELECT pid, fname, lname, ID, appdate, apptime, disease, allergy, prescription FROM prestb WHERE doctor = ? ORDER BY appdate DESC, apptime DESC');
if ($dpStmt) {
    mysqli_stmt_bind_param($dpStmt, 's', $doctor);
    mysqli_stmt_execute($dpStmt);
    $res = mysqli_stmt_get_result($dpStmt);
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $prescriptions[] = $row;
    }
    mysqli_stmt_close($dpStmt);
}

$pageTitle = 'Doctor Dashboard — Global Hospitals';
$isDashboard = true;
require __DIR__ . '/include/layout_head.php';
?>

<div class="hms-app">
  <div class="hms-sidebar-backdrop" id="hmsBackdrop"></div>

  <aside class="hms-sidebar" id="hmsSidebar" aria-label="Doctor navigation">
    <div class="hms-sidebar-brand">
      <a class="hms-brand" href="index.php">
        <span class="hms-wordmark-bars" aria-hidden="true"><span></span><span></span></span>
        <span>Global Hospitals</span>
      </a>
      <button type="button" class="hms-sidebar-close" id="hmsSidebarClose" aria-label="Close menu">
        <i data-lucide="x"></i>
      </button>
    </div>

    <div class="hms-sidebar-role">Doctor Portal</div>
    <ul class="hms-sidebar-nav">
      <li><button type="button" class="hms-sidebar-link active" data-hms-tab="overview" data-title="Doctor Dashboard"><i data-lucide="layout-dashboard"></i> Overview</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="appointments" data-title="Assigned Appointments"><i data-lucide="calendar-check"></i> Appointments</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="prescriptions" data-title="Prescriptions"><i data-lucide="file-text"></i> Prescriptions</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="profile" data-title="Doctor Profile"><i data-lucide="user"></i> Profile</button></li>
    </ul>

    <div class="hms-sidebar-footer">
      <a href="logout1.php" class="hms-sidebar-link">
        <i data-lucide="log-out"></i>
        Sign Out
      </a>
    </div>
  </aside>

  <div class="hms-main">
    <header class="hms-topbar">
      <div class="hms-topbar-left">
        <button type="button" class="hms-sidebar-toggle" id="hmsSidebarOpen" aria-label="Open menu">
          <i data-lucide="menu"></i>
        </button>
        <h2 class="hms-topbar-title" id="hmsTopbarTitle">Doctor Dashboard</h2>
      </div>
      <div class="hms-topbar-right">
        <div class="hms-profile-wrap">
          <button type="button" class="hms-user-chip" data-profile-toggle aria-expanded="false" aria-haspopup="menu">
            <span class="hms-avatar"><?php echo e(strtoupper(substr($doctor, 0, 2))); ?></span>
            <span class="hms-user-name">Dr. <?php echo e($doctor); ?></span>
          </button>
          <div class="hms-profile-dropdown" role="menu">
            <div class="hms-profile-dropdown-head">
              <strong>Dr. <?php echo e($doctor); ?></strong>
              <span>Doctor Account</span>
            </div>
            <button type="button" data-hms-goto="profile"><i data-lucide="user"></i> My Profile</button>
            <button type="button" data-hms-goto="appointments"><i data-lucide="calendar-check"></i> Appointments</button>
            <a href="logout1.php"><i data-lucide="log-out"></i> Sign Out</a>
          </div>
        </div>
      </div>
    </header>

    <main class="hms-content">
      <?php if ($flashMsg !== ''): ?>
      <div class="hms-alert hms-alert-info" role="alert">
        <i data-lucide="check-circle-2"></i>
        <span><?php echo e($flashMsg); ?></span>
      </div>
      <?php endif; ?>

      <!-- Overview -->
      <section class="hms-tab-panel active" data-hms-panel="overview">
        <div class="hms-page-header">
          <div>
            <h1>Welcome, Dr. <?php echo e($doctor); ?></h1>
            <p>Review assigned appointments, search patients, and manage prescriptions.</p>
          </div>
          <form class="hms-search-form" method="post" action="search.php">
            <input class="hms-input" type="text" name="contact" placeholder="Search patient by contact..." required>
            <button type="submit" name="search_submit" class="hms-btn hms-btn-primary">
              <i data-lucide="search"></i>
              Search
            </button>
          </form>
        </div>

        <div class="hms-stats-grid">
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Total Assigned</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo count($appointments); ?>\"><?php echo count($appointments); ?></div>
            </div>
            <span class="hms-stat-icon primary"><i data-lucide="calendar"></i></span>
          </div>
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Active Visits</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo $activeCount; ?>\"><?php echo $activeCount; ?></div>
            </div>
            <span class="hms-stat-icon success"><i data-lucide="calendar-check"></i></span>
          </div>
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Cancelled</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo $cancelledCount; ?>\"><?php echo $cancelledCount; ?></div>
            </div>
            <span class="hms-stat-icon danger"><i data-lucide="calendar-x"></i></span>
          </div>
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Prescriptions Issued</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo count($prescriptions); ?>\"><?php echo count($prescriptions); ?></div>
            </div>
            <span class="hms-stat-icon teal"><i data-lucide="file-text"></i></span>
          </div>
        </div>

        <div class="hms-card">
          <div class="hms-card-header">
            <div>
              <h3 class="hms-card-title">Upcoming &amp; Recent Appointments</h3>
              <p class="hms-card-subtitle">Manage your patient consultations</p>
            </div>
            <button type="button" class="hms-btn hms-btn-outline hms-btn-sm" data-hms-goto="appointments">View all</button>
          </div>
          <?php if (empty($appointments)): ?>
            <div class="hms-empty">
              <div class="hms-empty-icon"><i data-lucide="calendar"></i></div>
              <h4>No appointments assigned</h4>
              <p>Patient appointments scheduled with you will appear here.</p>
            </div>
          <?php else: ?>
            <ul class="hms-timeline">
              <?php foreach (array_slice($appointments, 0, 6) as $row):
                $u = (int)$row['userStatus'];
                $d = (int)$row['doctorStatus'];
                $isCancelled = !($u === 1 && $d === 1);
                if ($u === 1 && $d === 1) { $badge = 'hms-badge-success'; $label = 'Active'; }
                elseif ($u === 0) { $badge = 'hms-badge-warning'; $label = 'Cancelled by Patient'; }
                else { $badge = 'hms-badge-danger'; $label = 'Cancelled by You'; }
              ?>
              <li class="hms-timeline-item <?php echo $isCancelled ? 'cancelled' : ''; ?>">
                <div class="hms-timeline-date"><?php echo e($row['appdate']); ?><span><?php echo e($row['apptime']); ?></span></div>
                <div class="hms-timeline-body">
                  <strong><?php echo e($row['fname'] . ' ' . $row['lname']); ?></strong>
                  <span>Patient #<?php echo (int)$row['pid']; ?> · <?php echo e($row['gender']); ?> · <?php echo e($row['contact']); ?></span>
                </div>
                <div>
                  <?php if (!$isCancelled): ?>
                    <div class="hms-td-actions">
                      <a href="prescribe.php?pid=<?php echo (int)$row['pid']; ?>&ID=<?php echo (int)$row['ID']; ?>&fname=<?php echo urlencode($row['fname']); ?>&lname=<?php echo urlencode($row['lname']); ?>&appdate=<?php echo urlencode($row['appdate']); ?>&apptime=<?php echo urlencode($row['apptime']); ?>" class="hms-btn hms-btn-secondary hms-btn-sm">Prescribe</a>
                      <a href="doctor-panel.php?ID=<?php echo (int)$row['ID']; ?>&cancel=update" class="hms-btn hms-btn-danger hms-btn-sm" data-hms-confirm-title="Cancel appointment" data-hms-confirm="Cancel this appointment for <?php echo e($row['fname'] . ' ' . $row['lname']); ?>?">Cancel</a>
                    </div>
                  <?php else: ?>
                    <span class="hms-badge <?php echo $badge; ?>"><?php echo $label; ?></span>
                  <?php endif; ?>
                </div>
              </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </section>

      <!-- Full Appointments Tab -->
      <section class="hms-tab-panel" data-hms-panel="appointments">
        <div class="hms-page-header">
          <div>
            <h1>Assigned Appointments</h1>
            <p>Full list of patient appointments assigned to Dr. <?php echo e($doctor); ?>.</p>
          </div>
          <form class="hms-search-form" method="post" action="search.php">
            <input class="hms-input" type="text" name="contact" placeholder="Search by contact..." required>
            <button type="submit" name="search_submit" class="hms-btn hms-btn-primary">Search</button>
          </form>
        </div>

        <div class="hms-card">
          <?php if (empty($appointments)): ?>
            <div class="hms-empty">
              <div class="hms-empty-icon"><i data-lucide="calendar-off"></i></div>
              <h4>No appointments found</h4>
              <p>Scheduled consultations will appear here.</p>
            </div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>Patient ID</th>
                    <th>Appt ID</th>
                    <th>Patient Name</th>
                    <th>Gender</th>
                    <th>Email / Contact</th>
                    <th>Date &amp; Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($appointments as $row):
                    $u = (int)$row['userStatus'];
                    $d = (int)$row['doctorStatus'];
                    if ($u === 1 && $d === 1) { $badge = 'hms-badge-success'; $label = 'Active'; }
                    elseif ($u === 0) { $badge = 'hms-badge-warning'; $label = 'Cancelled by Patient'; }
                    else { $badge = 'hms-badge-danger'; $label = 'Cancelled by You'; }
                  ?>
                  <tr>
                    <td>#<?php echo (int)$row['pid']; ?></td>
                    <td>#<?php echo (int)$row['ID']; ?></td>
                    <td><strong><?php echo e($row['fname'] . ' ' . $row['lname']); ?></strong></td>
                    <td><?php echo e($row['gender']); ?></td>
                    <td><?php echo e($row['email']); ?><br><span style="font-size:12px;color:var(--hms-text-muted);"><?php echo e($row['contact']); ?></span></td>
                    <td><?php echo e($row['appdate']); ?><br><span style="font-size:12px;color:var(--hms-text-muted);"><?php echo e($row['apptime']); ?></span></td>
                    <td><span class="hms-badge <?php echo $badge; ?>"><?php echo $label; ?></span></td>
                    <td>
                      <?php if ($u === 1 && $d === 1): ?>
                        <div class="hms-td-actions">
                          <a href="prescribe.php?pid=<?php echo (int)$row['pid']; ?>&ID=<?php echo (int)$row['ID']; ?>&fname=<?php echo urlencode($row['fname']); ?>&lname=<?php echo urlencode($row['lname']); ?>&appdate=<?php echo urlencode($row['appdate']); ?>&apptime=<?php echo urlencode($row['apptime']); ?>" class="hms-btn hms-btn-secondary hms-btn-sm">Prescribe</a>
                          <a href="doctor-panel.php?ID=<?php echo (int)$row['ID']; ?>&cancel=update" class="hms-btn hms-btn-danger hms-btn-sm" onclick="return confirm('Are you sure you want to cancel this appointment?');">Cancel</a>
                        </div>
                      <?php else: ?>
                        <span class="hms-badge hms-badge-neutral">Closed</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- Prescriptions Tab -->
      <section class="hms-tab-panel" data-hms-panel="prescriptions">
        <div class="hms-page-header">
          <div>
            <h1>Prescription History</h1>
            <p>All prescriptions issued by Dr. <?php echo e($doctor); ?>.</p>
          </div>
        </div>

        <div class="hms-card">
          <?php if (empty($prescriptions)): ?>
            <div class="hms-empty">
              <div class="hms-empty-icon"><i data-lucide="file-text"></i></div>
              <h4>No prescriptions recorded</h4>
              <p>Use the Prescribe button on an active appointment to record one.</p>
            </div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>Patient ID</th>
                    <th>Patient Name</th>
                    <th>Appt ID</th>
                    <th>Date &amp; Time</th>
                    <th>Disease</th>
                    <th>Allergy</th>
                    <th>Prescription</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($prescriptions as $row): ?>
                  <tr>
                    <td>#<?php echo (int)$row['pid']; ?></td>
                    <td><strong><?php echo e($row['fname'] . ' ' . $row['lname']); ?></strong></td>
                    <td>#<?php echo (int)$row['ID']; ?></td>
                    <td><?php echo e($row['appdate']); ?><br><span style="font-size:12px;color:var(--hms-text-muted);"><?php echo e($row['apptime']); ?></span></td>
                    <td><?php echo e($row['disease']); ?></td>
                    <td><?php echo e($row['allergy']); ?></td>
                    <td><?php echo e($row['prescription']); ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- Profile Tab -->
      <section class="hms-tab-panel" data-hms-panel="profile">
        <div class="hms-page-header">
          <div>
            <h1>Doctor Profile</h1>
            <p>Your account information as configured by administration.</p>
          </div>
        </div>
        <div class="hms-card" style="max-width:720px;">
          <div class="hms-card-body">
            <div class="hms-profile-grid">
              <div class="hms-profile-field"><span>Username</span><strong>Dr. <?php echo e($doctor); ?></strong></div>
              <div class="hms-profile-field"><span>Specialization</span><strong><?php echo e($docProfile['spec'] ?: '—'); ?></strong></div>
              <div class="hms-profile-field"><span>Email Address</span><strong><?php echo e($docProfile['email'] ?: '—'); ?></strong></div>
              <div class="hms-profile-field"><span>Consultancy Fees</span><strong>Rs. <?php echo e($docProfile['docFees'] ?: '0'); ?></strong></div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>
</div>

<?php require __DIR__ . '/include/layout_footer.php'; ?>
