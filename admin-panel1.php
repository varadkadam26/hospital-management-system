<?php
require_once __DIR__ . '/config/config.php';
include('newfunc.php');
hms_require_role('admin');

$adminUser = (string)$_SESSION['username'];
$flashMsg  = '';
$flashType = '';

// Add Doctor
if (isset($_POST['docsub'])) {
    if (!hms_verify_csrf()) {
        $flashMsg  = 'Session expired. Please try again.';
        $flashType = 'warning';
    } else {
        $doctor    = trim((string)($_POST['doctor'] ?? ''));
        $dpassword = (string)($_POST['dpassword'] ?? '');
        $cdpassword = (string)($_POST['cdpassword'] ?? '');
        $demail    = trim((string)($_POST['demail'] ?? ''));
        $spec      = trim((string)($_POST['special'] ?? ''));
        $feesInt   = (int)($_POST['docFees'] ?? 0);

        if ($dpassword !== $cdpassword) {
            $flashMsg  = 'Doctor passwords do not match.';
            $flashType = 'warning';
        } elseif ($doctor === '' || !filter_var($demail, FILTER_VALIDATE_EMAIL) || $spec === '' || strlen($dpassword) < 6) {
            $flashMsg  = 'Please fill all fields correctly (password min 6 characters).';
            $flashType = 'warning';
        } else {
            $hashedDocPass = password_hash($dpassword, PASSWORD_DEFAULT);
            $addStmt = mysqli_prepare($con, 'INSERT INTO doctb (username, password, email, spec, docFees) VALUES (?, ?, ?, ?, ?)');
            if ($addStmt) {
                mysqli_stmt_bind_param($addStmt, 'ssssi', $doctor, $hashedDocPass, $demail, $spec, $feesInt);
                if (mysqli_stmt_execute($addStmt)) {
                    $flashMsg  = 'Doctor added successfully.';
                    $flashType = 'info';
                } else {
                    $flashMsg  = 'Unable to add doctor. Please try again.';
                    $flashType = 'warning';
                }
                mysqli_stmt_close($addStmt);
            }
        }
    }
}

// Remove Doctor
if (isset($_POST['docsub1'])) {
    if (!hms_verify_csrf()) {
        $flashMsg  = 'Session expired. Please try again.';
        $flashType = 'warning';
    } else {
        $demail = trim((string)($_POST['demail'] ?? ''));
        $delStmt = mysqli_prepare($con, 'DELETE FROM doctb WHERE email = ?');
        if ($delStmt) {
            mysqli_stmt_bind_param($delStmt, 's', $demail);
            mysqli_stmt_execute($delStmt);
            if (mysqli_stmt_affected_rows($delStmt) > 0) {
                $flashMsg  = 'Doctor removed successfully.';
                $flashType = 'info';
            } else {
                $flashMsg  = 'No doctor found with that email address.';
                $flashType = 'warning';
            }
            mysqli_stmt_close($delStmt);
        }
    }
}

// Fetch real database records for tables, KPIs & Chart.js
$doctors = [];
$r = mysqli_query($con, 'SELECT username, spec, email, docFees FROM doctb ORDER BY username ASC');
while ($r && ($row = mysqli_fetch_assoc($r))) { $doctors[] = $row; }

$patients = [];
$r = mysqli_query($con, 'SELECT pid, fname, lname, gender, email, contact FROM patreg ORDER BY pid DESC');
while ($r && ($row = mysqli_fetch_assoc($r))) { $patients[] = $row; }

$appointments = [];
$activeApps = 0;
$cancelledByPat = 0;
$cancelledByDoc = 0;
$appsByDate = [];
$r = mysqli_query($con, 'SELECT ID, pid, fname, lname, gender, email, contact, doctor, docFees, appdate, apptime, userStatus, doctorStatus FROM appointmenttb ORDER BY appdate DESC, apptime DESC');
while ($r && ($row = mysqli_fetch_assoc($r))) {
    $appointments[] = $row;
    $u = (int)$row['userStatus'];
    $d = (int)$row['doctorStatus'];
    if ($u === 1 && $d === 1) $activeApps++;
    elseif ($u === 0) $cancelledByPat++;
    else $cancelledByDoc++;

    $dt = (string)$row['appdate'];
    if ($dt !== '') {
        $appsByDate[$dt] = ($appsByDate[$dt] ?? 0) + 1;
    }
}
ksort($appsByDate);
$trendLabels = array_keys(array_slice($appsByDate, -10, 10, true));
$trendValues = array_values(array_slice($appsByDate, -10, 10, true));

$prescriptions = [];
$r = mysqli_query($con, 'SELECT doctor, pid, ID, fname, lname, appdate, apptime, disease, allergy, prescription FROM prestb ORDER BY appdate DESC');
while ($r && ($row = mysqli_fetch_assoc($r))) { $prescriptions[] = $row; }

$messages = [];
$r = mysqli_query($con, 'SELECT name, email, contact, message FROM contact');
while ($r && ($row = mysqli_fetch_assoc($r))) { $messages[] = $row; }

$pageTitle = 'Admin Dashboard — Global Hospitals';
$isDashboard = true;
$useCharts = true;
require __DIR__ . '/include/layout_head.php';
?>

<div class="hms-app">
  <div class="hms-sidebar-backdrop" id="hmsBackdrop"></div>

  <aside class="hms-sidebar" id="hmsSidebar" aria-label="Admin navigation">
    <div class="hms-sidebar-brand">
      <a class="hms-brand" href="index.php">
        <span class="hms-wordmark-bars" aria-hidden="true"><span></span><span></span></span>
        <span>Global Hospitals</span>
      </a>
      <button type="button" class="hms-sidebar-close" id="hmsSidebarClose" aria-label="Close menu">
        <i data-lucide="x"></i>
      </button>
    </div>

    <div class="hms-sidebar-role">Admin Portal</div>
    <ul class="hms-sidebar-nav">
      <li><button type="button" class="hms-sidebar-link active" data-hms-tab="overview" data-title="Admin Dashboard"><i data-lucide="layout-dashboard"></i> Overview</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="list-doc" data-title="Doctors"><i data-lucide="stethoscope"></i> Doctors</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="list-pat" data-title="Patients"><i data-lucide="users"></i> Patients</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="list-app" data-title="Appointments"><i data-lucide="calendar-check"></i> Appointments</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="list-pres" data-title="Prescriptions"><i data-lucide="file-text"></i> Prescriptions</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="add-doc" data-title="Add Doctor"><i data-lucide="user-plus"></i> Add Doctor</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="del-doc" data-title="Remove Doctor"><i data-lucide="user-minus"></i> Remove Doctor</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="list-mes" data-title="Contact Messages"><i data-lucide="message-square"></i> Messages</button></li>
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
        <h2 class="hms-topbar-title" id="hmsTopbarTitle">Admin Dashboard</h2>
      </div>
      <div class="hms-topbar-right">
        <div class="hms-profile-wrap">
          <button type="button" class="hms-user-chip" data-profile-toggle aria-expanded="false" aria-haspopup="menu">
            <span class="hms-avatar"><?php echo e(strtoupper(substr($adminUser, 0, 2))); ?></span>
            <span class="hms-user-name"><?php echo e($adminUser); ?></span>
          </button>
          <div class="hms-profile-dropdown" role="menu">
            <div class="hms-profile-dropdown-head">
              <strong><?php echo e($adminUser); ?></strong>
              <span>Administrator</span>
            </div>
            <button type="button" data-hms-goto="list-doc"><i data-lucide="stethoscope"></i> Doctors</button>
            <button type="button" data-hms-goto="list-app"><i data-lucide="calendar-check"></i> Appointments</button>
            <a href="logout1.php"><i data-lucide="log-out"></i> Sign Out</a>
          </div>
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

      <!-- Overview Panel with Real KPIs & Charts -->
      <section class="hms-tab-panel active" data-hms-panel="overview">
        <div class="hms-page-header">
          <div>
            <h1>Hospital Overview</h1>
            <p>Live summary metrics calculated directly from the database.</p>
          </div>
          <button type="button" class="hms-btn hms-btn-primary" data-hms-goto="add-doc">
            <i data-lucide="user-plus"></i>
            Add Doctor
          </button>
        </div>

        <div class="hms-stats-grid">
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Total Patients</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo count($patients); ?>\"><?php echo count($patients); ?></div>
            </div>
            <span class="hms-stat-icon primary"><i data-lucide="users"></i></span>
          </div>
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Total Doctors</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo count($doctors); ?>\"><?php echo count($doctors); ?></div>
            </div>
            <span class="hms-stat-icon teal"><i data-lucide="stethoscope"></i></span>
          </div>
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Total Appointments</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo count($appointments); ?>\"><?php echo count($appointments); ?></div>
            </div>
            <span class="hms-stat-icon warning"><i data-lucide="calendar"></i></span>
          </div>
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Active Appointments</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo $activeApps; ?>\"><?php echo $activeApps; ?></div>
            </div>
            <span class="hms-stat-icon success"><i data-lucide="calendar-check"></i></span>
          </div>
        </div>

        <div class="hms-charts-grid">
          <div class="hms-card">
            <div class="hms-card-header">
              <div>
                <h3 class="hms-card-title">Appointments by Date</h3>
                <p class="hms-card-subtitle">Actual scheduled appointments from database</p>
              </div>
            </div>
            <div class="hms-card-body">
              <div class="hms-chart-box"><canvas id="hmsTrendChart"></canvas></div>
            </div>
          </div>

          <div class="hms-card">
            <div class="hms-card-header">
              <div>
                <h3 class="hms-card-title">Appointment Status</h3>
                <p class="hms-card-subtitle">Distribution across active and cancelled</p>
              </div>
            </div>
            <div class="hms-card-body">
              <div class="hms-chart-box"><canvas id="hmsStatusChart"></canvas></div>
            </div>
          </div>
        </div>

        <div class="hms-quick-grid">
          <button type="button" class="hms-quick-card" data-hms-goto="list-doc">
            <span class="hms-stat-icon teal"><i data-lucide="stethoscope"></i></span>
            <h3>Manage Doctors</h3>
            <p><?php echo count($doctors); ?> doctors registered in the directory.</p>
          </button>
          <button type="button" class="hms-quick-card" data-hms-goto="list-pat">
            <span class="hms-stat-icon primary"><i data-lucide="users"></i></span>
            <h3>Patient Directory</h3>
            <p><?php echo count($patients); ?> registered patient accounts.</p>
          </button>
          <button type="button" class="hms-quick-card" data-hms-goto="list-mes">
            <span class="hms-stat-icon warning"><i data-lucide="message-square"></i></span>
            <h3>Contact Inquiries</h3>
            <p><?php echo count($messages); ?> messages received via contact form.</p>
          </button>
        </div>
      </section>

      <!-- Doctors List -->
      <section class="hms-tab-panel" data-hms-panel="list-doc">
        <div class="hms-page-header">
          <div>
            <h1>Doctors Directory</h1>
            <p>All active physicians and consultancy fees.</p>
          </div>
          <form class="hms-search-form" action="doctorsearch.php" method="post">
            <input type="text" name="doctor_contact" placeholder="Search doctor by email..." class="hms-input" required>
            <button type="submit" name="doctor_search_submit" class="hms-btn hms-btn-primary">Search</button>
          </form>
        </div>

        <div class="hms-card">
          <?php if (empty($doctors)): ?>
            <div class="hms-empty"><h4>No doctors found</h4><p>Use Add Doctor to register a physician.</p></div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>Doctor Name</th>
                    <th>Specialization</th>
                    <th>Email</th>
                    <th>Consultancy Fees</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($doctors as $row): ?>
                  <tr>
                    <td><strong>Dr. <?php echo e($row['username']); ?></strong></td>
                    <td><span class="hms-badge hms-badge-info"><?php echo e($row['spec']); ?></span></td>
                    <td><?php echo e($row['email']); ?></td>
                    <td>Rs. <?php echo e($row['docFees']); ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- Patients List (no passwords exposed) -->
      <section class="hms-tab-panel" data-hms-panel="list-pat">
        <div class="hms-page-header">
          <div>
            <h1>Registered Patients</h1>
            <p>Passwords are securely hashed and never displayed.</p>
          </div>
          <form class="hms-search-form" action="patientsearch.php" method="post">
            <input type="text" name="patient_contact" placeholder="Search patient by contact..." class="hms-input" required>
            <button type="submit" name="patient_search_submit" class="hms-btn hms-btn-primary">Search</button>
          </form>
        </div>

        <div class="hms-card">
          <?php if (empty($patients)): ?>
            <div class="hms-empty"><h4>No patients registered</h4><p>Patient signups will appear here.</p></div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>Patient ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Contact</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($patients as $row): ?>
                  <tr>
                    <td>#<?php echo (int)$row['pid']; ?></td>
                    <td><strong><?php echo e($row['fname'] . ' ' . $row['lname']); ?></strong></td>
                    <td><?php echo e($row['gender']); ?></td>
                    <td><?php echo e($row['email']); ?></td>
                    <td><?php echo e($row['contact']); ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- Appointments List -->
      <section class="hms-tab-panel" data-hms-panel="list-app">
        <div class="hms-page-header">
          <div>
            <h1>All Appointments</h1>
            <p>Complete appointment log across all doctors and patients.</p>
          </div>
          <form class="hms-search-form" action="appsearch.php" method="post">
            <input type="text" name="app_contact" placeholder="Search by patient contact..." class="hms-input" required>
            <button type="submit" name="app_search_submit" class="hms-btn hms-btn-primary">Search</button>
          </form>
        </div>

        <div class="hms-card">
          <?php if (empty($appointments)): ?>
            <div class="hms-empty"><h4>No appointments found</h4><p>Booked appointments will appear here.</p></div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Contact</th>
                    <th>Doctor</th>
                    <th>Fees</th>
                    <th>Date &amp; Time</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($appointments as $row):
                    $u = (int)$row['userStatus'];
                    $d = (int)$row['doctorStatus'];
                    if ($u === 1 && $d === 1) { $badge = 'hms-badge-success'; $label = 'Active'; }
                    elseif ($u === 0) { $badge = 'hms-badge-warning'; $label = 'Cancelled by Patient'; }
                    else { $badge = 'hms-badge-danger'; $label = 'Cancelled by Doctor'; }
                  ?>
                  <tr>
                    <td>#<?php echo (int)$row['ID']; ?></td>
                    <td><strong><?php echo e($row['fname'] . ' ' . $row['lname']); ?></strong><br><span style="font-size:12px;color:var(--hms-text-muted);"><?php echo e($row['gender']); ?></span></td>
                    <td><?php echo e($row['contact']); ?></td>
                    <td>Dr. <?php echo e($row['doctor']); ?></td>
                    <td>Rs. <?php echo e($row['docFees']); ?></td>
                    <td><?php echo e($row['appdate']); ?><br><span style="font-size:12px;color:var(--hms-text-muted);"><?php echo e($row['apptime']); ?></span></td>
                    <td><span class="hms-badge <?php echo $badge; ?>"><?php echo $label; ?></span></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- Prescriptions List -->
      <section class="hms-tab-panel" data-hms-panel="list-pres">
        <div class="hms-page-header">
          <div>
            <h1>Prescriptions &amp; Billing Records</h1>
            <p>Digital prescriptions recorded by doctors.</p>
          </div>
        </div>

        <div class="hms-card">
          <?php if (empty($prescriptions)): ?>
            <div class="hms-empty"><h4>No prescriptions found</h4><p>Issued prescriptions will appear here.</p></div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>Doctor</th>
                    <th>Patient</th>
                    <th>Appt ID</th>
                    <th>Date</th>
                    <th>Disease</th>
                    <th>Allergies</th>
                    <th>Prescription</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($prescriptions as $row): ?>
                  <tr>
                    <td><strong>Dr. <?php echo e($row['doctor']); ?></strong></td>
                    <td><?php echo e($row['fname'] . ' ' . $row['lname']); ?><br><span style="font-size:12px;color:var(--hms-text-muted);">ID #<?php echo (int)$row['pid']; ?></span></td>
                    <td>#<?php echo (int)$row['ID']; ?></td>
                    <td><?php echo e($row['appdate']); ?></td>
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

      <!-- Add Doctor -->
      <section class="hms-tab-panel" data-hms-panel="add-doc">
        <div class="hms-page-header">
          <div>
            <h1>Add New Doctor</h1>
            <p>Passwords are encrypted using bcrypt before saving.</p>
          </div>
        </div>

        <div class="hms-card" style="max-width:720px;">
          <div class="hms-card-body">
            <form method="post" action="admin-panel1.php" data-hms-form>
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="add-doc-name">Doctor Username <span class="hms-required">*</span></label>
                  <input id="add-doc-name" type="text" class="hms-input" name="doctor" placeholder="e.g. Sharma" required>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="special">Specialization <span class="hms-required">*</span></label>
                  <select name="special" class="hms-select" id="special" required>
                    <option value="" disabled selected>Select Specialization</option>
                    <option value="General">General</option>
                    <option value="Cardiologist">Cardiologist</option>
                    <option value="Neurologist">Neurologist</option>
                    <option value="Pediatrician">Pediatrician</option>
                  </select>
                </div>
              </div>

              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="add-doc-email">Email Address <span class="hms-required">*</span></label>
                  <input id="add-doc-email" type="email" class="hms-input" name="demail" placeholder="doctor@hospital.com" required>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="add-doc-fees">Consultancy Fees <span class="hms-required">*</span></label>
                  <input id="add-doc-fees" type="number" class="hms-input" name="docFees" min="0" placeholder="e.g. 500" required>
                </div>
              </div>

              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="dpassword">Password <span class="hms-required">*</span></label>
                  <div class="hms-input-wrap">
                    <input id="dpassword" type="password" class="hms-input" name="dpassword" minlength="6" onkeyup="checkDocPw();" placeholder="Min. 6 characters" required>
                    <button type="button" class="hms-pw-toggle" data-pw-toggle="dpassword" aria-label="Show password"><i data-lucide="eye"></i></button>
                  </div>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="cdpassword">Confirm Password <span class="hms-required">*</span></label>
                  <div class="hms-input-wrap">
                    <input id="cdpassword" type="password" class="hms-input" name="cdpassword" minlength="6" onkeyup="checkDocPw();" placeholder="Re-enter password" required>
                    <button type="button" class="hms-pw-toggle" data-pw-toggle="cdpassword" aria-label="Show password"><i data-lucide="eye"></i></button>
                  </div>
                  <span id="message" class="hms-help"></span>
                </div>
              </div>

              <button type="submit" name="docsub" class="hms-btn hms-btn-primary hms-btn-lg">
                <i data-lucide="user-plus"></i>
                Add Doctor
              </button>
            </form>
          </div>
        </div>
      </section>

      <!-- Remove Doctor -->
      <section class="hms-tab-panel" data-hms-panel="del-doc">
        <div class="hms-page-header">
          <div>
            <h1>Remove Doctor</h1>
            <p>Remove a doctor account using their registered email address.</p>
          </div>
        </div>

        <div class="hms-card" style="max-width:540px;">
          <div class="hms-card-body">
            <form method="post" action="admin-panel1.php" onsubmit="return confirm('Do you really want to delete this doctor?');">
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-group">
                <label class="hms-label" for="del-doc-email">Doctor Email Address <span class="hms-required">*</span></label>
                <input id="del-doc-email" type="email" class="hms-input" name="demail" placeholder="doctor@hospital.com" required>
              </div>
              <button type="submit" name="docsub1" class="hms-btn hms-btn-danger hms-btn-lg">
                <i data-lucide="trash-2"></i>
                Delete Doctor
              </button>
            </form>
          </div>
        </div>
      </section>

      <!-- Contact Messages -->
      <section class="hms-tab-panel" data-hms-panel="list-mes">
        <div class="hms-page-header">
          <div>
            <h1>Contact Messages</h1>
            <p>Inquiries submitted via the public Contact page.</p>
          </div>
          <form class="hms-search-form" action="messearch.php" method="post">
            <input type="text" name="mes_contact" placeholder="Search by contact..." class="hms-input" required>
            <button type="submit" name="mes_search_submit" class="hms-btn hms-btn-primary">Search</button>
          </form>
        </div>

        <div class="hms-card">
          <?php if (empty($messages)): ?>
            <div class="hms-empty"><h4>No messages yet</h4><p>Contact submissions will appear here.</p></div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>Sender</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Message</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($messages as $row): ?>
                  <tr>
                    <td><strong><?php echo e($row['name']); ?></strong></td>
                    <td><?php echo e($row['email']); ?></td>
                    <td><?php echo e($row['contact']); ?></td>
                    <td><?php echo e($row['message']); ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </main>
  </div>
</div>

<script>
function checkDocPw() {
  var p1 = document.getElementById('dpassword').value;
  var p2 = document.getElementById('cdpassword').value;
  var msg = document.getElementById('message');
  if (!p2) { msg.textContent = ''; msg.className = 'hms-help'; return; }
  if (p1 === p2) { msg.textContent = 'Passwords match'; msg.className = 'hms-help ok'; }
  else { msg.textContent = 'Passwords do not match'; msg.className = 'hms-help err'; }
}

document.addEventListener('DOMContentLoaded', function () {
  if (!window.Chart) return;
  var trendCtx = document.getElementById('hmsTrendChart');
  if (trendCtx) {
    new Chart(trendCtx, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($trendLabels); ?>,
        datasets: [{
          label: 'Appointments',
          data: <?php echo json_encode($trendValues); ?>,
          backgroundColor: '#168F83',
          borderRadius: 3,
          maxBarThickness: 36
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: '#E5EAE7' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  var statusCtx = document.getElementById('hmsStatusChart');
  if (statusCtx) {
    new Chart(statusCtx, {
      type: 'doughnut',
      data: {
        labels: ['Active', 'Cancelled by Patient', 'Cancelled by Doctor'],
        datasets: [{
          data: [<?php echo (int)$activeApps; ?>, <?php echo (int)$cancelledByPat; ?>, <?php echo (int)$cancelledByDoc; ?>],
          backgroundColor: ['#168F83', '#B87D28', '#C44848'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '64%',
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14 } } }
      }
    });
  }
});
</script>

<?php require __DIR__ . '/include/layout_footer.php'; ?>
