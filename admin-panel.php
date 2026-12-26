<?php
include('func.php');
include('newfunc.php');
require_once __DIR__ . '/config/config.php';
hms_require_role('patient', 'index1.php');

$pid      = (int)$_SESSION['pid'];
$username = (string)$_SESSION['username'];
$email    = (string)$_SESSION['email'];
$fname    = (string)$_SESSION['fname'];
$lname    = (string)$_SESSION['lname'];
$gender   = (string)$_SESSION['gender'];
$contact  = (string)$_SESSION['contact'];

$flashMsg  = '';
$flashType = '';

// Book Appointment
if (isset($_POST['app-submit'])) {
    if (!hms_verify_csrf()) {
        $flashMsg  = 'Session expired. Please refresh and try again.';
        $flashType = 'warning';
    } else {
        $doctor  = trim((string)($_POST['doctor'] ?? ''));
        $docFees = (int)($_POST['docFees'] ?? 0);
        $appdate = trim((string)($_POST['appdate'] ?? ''));
        $apptime = trim((string)($_POST['apptime'] ?? ''));

        date_default_timezone_set('Asia/Kolkata');
        $cur_date = date('Y-m-d');
        $cur_time = date('H:i:s');
        $apptime1 = strtotime($apptime);
        $appdate1 = strtotime($appdate);

        if ($appdate1 && $apptime1 && date('Y-m-d', $appdate1) >= $cur_date) {
            if ((date('Y-m-d', $appdate1) === $cur_date && date('H:i:s', $apptime1) > $cur_time) || date('Y-m-d', $appdate1) > $cur_date) {
                $chkStmt = mysqli_prepare($con, 'SELECT apptime FROM appointmenttb WHERE doctor = ? AND appdate = ? AND apptime = ? LIMIT 1');
                $slotTaken = 0;
                if ($chkStmt) {
                    mysqli_stmt_bind_param($chkStmt, 'sss', $doctor, $appdate, $apptime);
                    mysqli_stmt_execute($chkStmt);
                    $chkRes = mysqli_stmt_get_result($chkStmt);
                    $slotTaken = $chkRes ? mysqli_num_rows($chkRes) : 0;
                    mysqli_stmt_close($chkStmt);
                }

                if ($slotTaken === 0) {
                    $insStmt = mysqli_prepare($con, 'INSERT INTO appointmenttb (pid, fname, lname, gender, email, contact, doctor, docFees, appdate, apptime, userStatus, doctorStatus) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 1)');
                    if ($insStmt) {
                        mysqli_stmt_bind_param($insStmt, 'issssssiss', $pid, $fname, $lname, $gender, $email, $contact, $doctor, $docFees, $appdate, $apptime);
                        if (mysqli_stmt_execute($insStmt)) {
                            $flashMsg  = 'Your appointment has been booked successfully.';
                            $flashType = 'info';
                        } else {
                            $flashMsg  = 'Unable to book your appointment. Please try again.';
                            $flashType = 'warning';
                        }
                        mysqli_stmt_close($insStmt);
                    }
                } else {
                    $flashMsg  = 'That doctor is not available at the selected date and time. Please choose another slot.';
                    $flashType = 'warning';
                }
            } else {
                $flashMsg  = 'Please select a future date and time.';
                $flashType = 'warning';
            }
        } else {
            $flashMsg  = 'Please select a valid future date and time.';
            $flashType = 'warning';
        }
    }
}

// Cancel Appointment (ownership enforced)
if (isset($_GET['cancel']) && isset($_GET['ID'])) {
    $cancelId = (int)$_GET['ID'];
    $cStmt = mysqli_prepare($con, 'UPDATE appointmenttb SET userStatus = 0 WHERE ID = ? AND pid = ?');
    if ($cStmt) {
        mysqli_stmt_bind_param($cStmt, 'ii', $cancelId, $pid);
        if (mysqli_stmt_execute($cStmt)) {
            $flashMsg  = 'Your appointment has been cancelled.';
            $flashType = 'info';
        }
        mysqli_stmt_close($cStmt);
    }
}

// TCPDF Bill Generation
function generate_bill(): string
{
    global $con, $pid;
    $billId = isset($_GET['ID']) ? (int)$_GET['ID'] : 0;
    $output = '';
    $bStmt = mysqli_prepare(
        $con,
        'SELECT p.pid, p.ID, p.fname, p.lname, p.doctor, p.appdate, p.apptime, p.disease, p.allergy, p.prescription, a.docFees
         FROM prestb p
         INNER JOIN appointmenttb a ON p.ID = a.ID
         WHERE p.pid = ? AND p.ID = ?'
    );
    if ($bStmt) {
        mysqli_stmt_bind_param($bStmt, 'ii', $pid, $billId);
        mysqli_stmt_execute($bStmt);
        $query = mysqli_stmt_get_result($bStmt);
        while ($query && ($row = mysqli_fetch_assoc($query))) {
            $output .= '
            <table cellpadding="6" border="0">
              <tr><td><b>Patient ID:</b></td><td>' . e($row['pid']) . '</td></tr>
              <tr><td><b>Appointment ID:</b></td><td>' . e($row['ID']) . '</td></tr>
              <tr><td><b>Patient Name:</b></td><td>' . e($row['fname'] . ' ' . $row['lname']) . '</td></tr>
              <tr><td><b>Doctor Name:</b></td><td>' . e($row['doctor']) . '</td></tr>
              <tr><td><b>Appointment Date:</b></td><td>' . e($row['appdate']) . '</td></tr>
              <tr><td><b>Appointment Time:</b></td><td>' . e($row['apptime']) . '</td></tr>
              <tr><td><b>Disease:</b></td><td>' . e($row['disease']) . '</td></tr>
              <tr><td><b>Allergies:</b></td><td>' . e($row['allergy']) . '</td></tr>
              <tr><td><b>Prescription:</b></td><td>' . e($row['prescription']) . '</td></tr>
              <tr><td><b>Fees Paid:</b></td><td>Rs. ' . e($row['docFees']) . '</td></tr>
            </table>';
        }
        mysqli_stmt_close($bStmt);
    }
    return $output;
}

if (isset($_GET['generate_bill'])) {
    require_once __DIR__ . '/TCPDF/tcpdf.php';
    $obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $obj_pdf->SetCreator(PDF_CREATOR);
    $obj_pdf->SetTitle('Consultation Bill — Global Hospitals');
    $obj_pdf->SetPrintHeader(false);
    $obj_pdf->SetPrintFooter(false);
    $obj_pdf->SetDefaultMonospacedFont('helvetica');
    $obj_pdf->SetMargins(15, 15, 15);
    $obj_pdf->SetAutoPageBreak(true, 10);
    $obj_pdf->SetFont('helvetica', '', 11);
    $obj_pdf->AddPage();

    $content = '<h2 style="color:#123B52;text-align:center;">Global Hospitals</h2>
                <h3 style="color:#168F83;text-align:center;">Consultation &amp; Prescription Bill</h3><hr><br>';
    $content .= generate_bill();
    $obj_pdf->writeHTML($content);
    ob_end_clean();
    $obj_pdf->Output('bill.pdf', 'I');
    exit;
}

// Fetch real data for dashboard KPIs & tables
$appointments = [];
$activeCount = 0;
$cancelledCount = 0;
$aStmt = mysqli_prepare($con, 'SELECT ID, doctor, docFees, appdate, apptime, userStatus, doctorStatus FROM appointmenttb WHERE pid = ? ORDER BY appdate DESC, apptime DESC');
if ($aStmt) {
    mysqli_stmt_bind_param($aStmt, 'i', $pid);
    mysqli_stmt_execute($aStmt);
    $res = mysqli_stmt_get_result($aStmt);
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $appointments[] = $row;
        if ((int)$row['userStatus'] === 1 && (int)$row['doctorStatus'] === 1) {
            $activeCount++;
        } else {
            $cancelledCount++;
        }
    }
    mysqli_stmt_close($aStmt);
}

$prescriptions = [];
$pStmt = mysqli_prepare($con, 'SELECT doctor, ID, appdate, apptime, disease, allergy, prescription FROM prestb WHERE pid = ? ORDER BY appdate DESC, apptime DESC');
if ($pStmt) {
    mysqli_stmt_bind_param($pStmt, 'i', $pid);
    mysqli_stmt_execute($pStmt);
    $res = mysqli_stmt_get_result($pStmt);
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $prescriptions[] = $row;
    }
    mysqli_stmt_close($pStmt);
}

$initials = strtoupper(substr($fname, 0, 1) . substr($lname, 0, 1));
$pageTitle = 'Patient Dashboard — Global Hospitals';
$isDashboard = true;
require __DIR__ . '/include/layout_head.php';
?>

<div class="hms-app">
  <div class="hms-sidebar-backdrop" id="hmsBackdrop"></div>

  <aside class="hms-sidebar" id="hmsSidebar" aria-label="Patient navigation">
    <div class="hms-sidebar-brand">
      <a class="hms-brand" href="index.php">
        <span class="hms-wordmark-bars" aria-hidden="true"><span></span><span></span></span>
        <span>Global Hospitals</span>
      </a>
      <button type="button" class="hms-sidebar-close" id="hmsSidebarClose" aria-label="Close menu">
        <i data-lucide="x"></i>
      </button>
    </div>

    <div class="hms-sidebar-role">Patient Portal</div>
    <ul class="hms-sidebar-nav">
      <li><button type="button" class="hms-sidebar-link active" data-hms-tab="overview" data-title="Patient Dashboard"><i data-lucide="layout-dashboard"></i> Overview</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="book" data-title="Book Appointment"><i data-lucide="calendar-plus"></i> Book Appointment</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="history" data-title="Appointment History"><i data-lucide="calendar-clock"></i> Appointments</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="prescriptions" data-title="Prescriptions & Bills"><i data-lucide="file-text"></i> Prescriptions</button></li>
      <li><button type="button" class="hms-sidebar-link" data-hms-tab="profile" data-title="My Profile"><i data-lucide="user"></i> Profile</button></li>
    </ul>

    <div class="hms-sidebar-footer">
      <a href="logout.php" class="hms-sidebar-link">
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
        <h2 class="hms-topbar-title" id="hmsTopbarTitle">Patient Dashboard</h2>
      </div>
      <div class="hms-topbar-right">
        <div class="hms-profile-wrap">
          <button type="button" class="hms-user-chip" data-profile-toggle aria-expanded="false" aria-haspopup="menu">
            <span class="hms-avatar"><?php echo e($initials ?: 'P'); ?></span>
            <span class="hms-user-name"><?php echo e($username); ?></span>
          </button>
          <div class="hms-profile-dropdown" role="menu">
            <div class="hms-profile-dropdown-head">
              <strong><?php echo e($username); ?></strong>
              <span>Patient Account</span>
            </div>
            <button type="button" data-hms-goto="profile"><i data-lucide="user"></i> My Profile</button>
            <button type="button" data-hms-goto="book"><i data-lucide="calendar-plus"></i> Book Appointment</button>
            <a href="logout.php"><i data-lucide="log-out"></i> Sign Out</a>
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

      <!-- Overview Panel -->
      <section class="hms-tab-panel active" data-hms-panel="overview">
        <div class="hms-page-header">
          <div>
            <h1>Welcome back, <?php echo e($fname); ?></h1>
            <p>Manage your appointments, prescriptions, and consultation bills.</p>
          </div>
          <button type="button" class="hms-btn hms-btn-primary" data-hms-goto="book">
            <i data-lucide="calendar-plus"></i>
            Book Appointment
          </button>
        </div>

        <div class="hms-stats-grid">
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Total Appointments</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo count($appointments); ?>\"><?php echo count($appointments); ?></div>
            </div>
            <span class="hms-stat-icon primary"><i data-lucide="calendar"></i></span>
          </div>
          <div class="hms-stat-card">
            <div>
              <div class="hms-stat-label">Active Appointments</div>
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
              <div class="hms-stat-label">Prescriptions</div>
              <div class=\"hms-stat-value\" data-count-to=\"<?php echo count($prescriptions); ?>\"><?php echo count($prescriptions); ?></div>
            </div>
            <span class="hms-stat-icon teal"><i data-lucide="file-text"></i></span>
          </div>
        </div>

        <div class="hms-quick-grid" style="margin-bottom:24px;">
          <button type="button" class="hms-quick-card" data-hms-goto="book">
            <span class="hms-stat-icon teal"><i data-lucide="calendar-plus"></i></span>
            <h3>Book Appointment</h3>
            <p>Choose a specialization, doctor, date, and time slot.</p>
          </button>
          <button type="button" class="hms-quick-card" data-hms-goto="history">
            <span class="hms-stat-icon primary"><i data-lucide="calendar-clock"></i></span>
            <h3>Appointment History</h3>
            <p>Track appointment statuses or cancel active visits.</p>
          </button>
          <button type="button" class="hms-quick-card" data-hms-goto="prescriptions">
            <span class="hms-stat-icon success"><i data-lucide="download"></i></span>
            <h3>Prescriptions &amp; Bills</h3>
            <p>View doctor prescriptions and download PDF bills.</p>
          </button>
        </div>

        <div class="hms-card">
          <div class="hms-card-header">
            <div>
              <h3 class="hms-card-title">Recent Appointments</h3>
              <p class="hms-card-subtitle">Your latest scheduled consultations</p>
            </div>
            <button type="button" class="hms-btn hms-btn-outline hms-btn-sm" data-hms-goto="history">View all</button>
          </div>
          <?php if (empty($appointments)): ?>
            <div class="hms-empty">
              <div class="hms-empty-icon"><i data-lucide="calendar"></i></div>
              <h4>No appointments yet</h4>
              <p>Book your first consultation to see it listed here.</p>
            </div>
          <?php else: ?>
            <ul class="hms-timeline">
              <?php foreach (array_slice($appointments, 0, 5) as $row):
                $u = (int)$row['userStatus'];
                $d = (int)$row['doctorStatus'];
                $isCancelled = !($u === 1 && $d === 1);
                if ($u === 1 && $d === 1) { $badge = 'hms-badge-success'; $label = 'Active'; }
                elseif ($u === 0) { $badge = 'hms-badge-warning'; $label = 'Cancelled by You'; }
                else { $badge = 'hms-badge-danger'; $label = 'Cancelled by Doctor'; }
              ?>
              <li class="hms-timeline-item <?php echo $isCancelled ? 'cancelled' : ''; ?>">
                <div class="hms-timeline-date"><?php echo e($row['appdate']); ?><span><?php echo e($row['apptime']); ?></span></div>
                <div class="hms-timeline-body">
                  <strong>Dr. <?php echo e($row['doctor']); ?></strong>
                  <span>Consultation fee: Rs. <?php echo e($row['docFees']); ?></span>
                </div>
                <div><span class="hms-badge <?php echo $badge; ?>"><?php echo $label; ?></span></div>
              </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </section>

      <!-- Book Appointment Panel -->
      <section class="hms-tab-panel" data-hms-panel="book">
        <div class="hms-page-header">
          <div>
            <h1>Book an Appointment</h1>
            <p>Select your preferred specialization, doctor, date, and available time slot.</p>
          </div>
        </div>

        <div class="hms-card" style="max-width:720px;">
          <div class="hms-card-header">
            <h3 class="hms-card-title">Appointment Details</h3>
          </div>
          <div class="hms-card-body">
            <form method="post" action="admin-panel.php" data-hms-form>
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="spec">Specialization <span class="hms-required">*</span></label>
                  <select name="spec" class="hms-select" id="spec" required>
                    <option value="" disabled selected>Select Specialization</option>
                    <?php display_specs(); ?>
                  </select>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="doctor">Doctor <span class="hms-required">*</span></label>
                  <select name="doctor" class="hms-select" id="doctor" required>
                    <option value="" disabled selected>Select Doctor</option>
                    <?php display_docs(); ?>
                  </select>
                </div>
              </div>

              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="docFees">Consultancy Fees</label>
                  <input class="hms-input" type="text" name="docFees" id="docFees" placeholder="Auto-filled on selection" readonly>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="appdate">Appointment Date <span class="hms-required">*</span></label>
                  <input id="appdate" type="date" class="hms-input" name="appdate" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
              </div>

              <div class="hms-form-group">
                <label class="hms-label" for="apptime">Appointment Time <span class="hms-required">*</span></label>
                <select name="apptime" class="hms-select" id="apptime" required>
                  <option value="" disabled selected>Select Time Slot</option>
                  <option value="08:00:00">8:00 AM</option>
                  <option value="10:00:00">10:00 AM</option>
                  <option value="12:00:00">12:00 PM</option>
                  <option value="14:00:00">2:00 PM</option>
                  <option value="16:00:00">4:00 PM</option>
                </select>
              </div>

              <button type="submit" name="app-submit" id="inputbtn" class="hms-btn hms-btn-primary hms-btn-lg">
                <i data-lucide="calendar-check"></i>
                Confirm Appointment
              </button>
            </form>
          </div>
        </div>
      </section>

      <!-- Appointment History Panel -->
      <section class="hms-tab-panel" data-hms-panel="history">
        <div class="hms-page-header">
          <div>
            <h1>Appointment History</h1>
            <p>View all booked appointments and cancel upcoming visits if needed.</p>
          </div>
          <button type="button" class="hms-btn hms-btn-primary" data-hms-goto="book">
            <i data-lucide="plus"></i>
            New Appointment
          </button>
        </div>

        <div class="hms-card">
          <?php if (empty($appointments)): ?>
            <div class="hms-empty">
              <div class="hms-empty-icon"><i data-lucide="calendar-off"></i></div>
              <h4>No appointments found</h4>
              <p>You have not booked any appointments yet.</p>
            </div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>Doctor</th>
                    <th>Consultancy Fees</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($appointments as $row):
                    $u = (int)$row['userStatus'];
                    $d = (int)$row['doctorStatus'];
                    if ($u === 1 && $d === 1) { $badge = 'hms-badge-success'; $label = 'Active'; }
                    elseif ($u === 0) { $badge = 'hms-badge-warning'; $label = 'Cancelled by You'; }
                    else { $badge = 'hms-badge-danger'; $label = 'Cancelled by Doctor'; }
                  ?>
                  <tr>
                    <td><strong><?php echo e($row['doctor']); ?></strong></td>
                    <td>Rs. <?php echo e($row['docFees']); ?></td>
                    <td><?php echo e($row['appdate']); ?></td>
                    <td><?php echo e($row['apptime']); ?></td>
                    <td><span class="hms-badge <?php echo $badge; ?>"><?php echo $label; ?></span></td>
                    <td>
                      <?php if ($u === 1 && $d === 1): ?>
                        <a href="admin-panel.php?ID=<?php echo (int)$row['ID']; ?>&cancel=update"
                           class="hms-btn hms-btn-danger hms-btn-sm"
                           data-hms-confirm-title="Cancel appointment"
                           data-hms-confirm="Are you sure you want to cancel your appointment with Dr. <?php echo e($row['doctor']); ?>?">
                          <i data-lucide="x"></i>
                          Cancel
                        </a>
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

      <!-- Prescriptions Panel -->
      <section class="hms-tab-panel" data-hms-panel="prescriptions">
        <div class="hms-page-header">
          <div>
            <h1>Prescriptions &amp; Billing</h1>
            <p>Review prescriptions from your doctors and download PDF bills.</p>
          </div>
        </div>

        <div class="hms-card">
          <?php if (empty($prescriptions)): ?>
            <div class="hms-empty">
              <div class="hms-empty-icon"><i data-lucide="file-text"></i></div>
              <h4>No prescriptions available</h4>
              <p>Prescriptions issued after your consultations will appear here.</p>
            </div>
          <?php else: ?>
            <div class="hms-table-wrap">
              <table class="hms-table">
                <thead>
                  <tr>
                    <th>Doctor</th>
                    <th>Appt ID</th>
                    <th>Date</th>
                    <th>Disease</th>
                    <th>Allergies</th>
                    <th>Prescription</th>
                    <th>Bill</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($prescriptions as $row): ?>
                  <tr>
                    <td><strong><?php echo e($row['doctor']); ?></strong></td>
                    <td>#<?php echo (int)$row['ID']; ?></td>
                    <td><?php echo e($row['appdate']); ?><br><span style="font-size:12px;color:var(--hms-text-muted);"><?php echo e($row['apptime']); ?></span></td>
                    <td><?php echo e($row['disease']); ?></td>
                    <td><?php echo e($row['allergy']); ?></td>
                    <td><?php echo e($row['prescription']); ?></td>
                    <td>
                      <a href="admin-panel.php?ID=<?php echo (int)$row['ID']; ?>&generate_bill=1" class="hms-btn hms-btn-secondary hms-btn-sm">
                        <i data-lucide="download"></i>
                        PDF Bill
                      </a>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- Profile Panel -->
      <section class="hms-tab-panel" data-hms-panel="profile">
        <div class="hms-page-header">
          <div>
            <h1>Patient Profile</h1>
            <p>Your registered account details.</p>
          </div>
        </div>

        <div class="hms-card" style="max-width:720px;">
          <div class="hms-card-body">
            <div class="hms-profile-grid">
              <div class="hms-profile-field"><span>Patient ID</span><strong>#<?php echo $pid; ?></strong></div>
              <div class="hms-profile-field"><span>Full Name</span><strong><?php echo e($username); ?></strong></div>
              <div class="hms-profile-field"><span>Email Address</span><strong><?php echo e($email); ?></strong></div>
              <div class="hms-profile-field"><span>Phone Number</span><strong><?php echo e($contact); ?></strong></div>
              <div class="hms-profile-field"><span>Gender</span><strong><?php echo e($gender); ?></strong></div>
              <div class="hms-profile-field"><span>Account Role</span><strong>Patient</strong></div>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>
</div>

<script>
// Filter doctors by specialization & auto-fill consultancy fees
document.addEventListener('DOMContentLoaded', function () {
  var specSelect = document.getElementById('spec');
  var docSelect  = document.getElementById('doctor');
  var feesInput  = document.getElementById('docFees');
  if (!specSelect || !docSelect || !feesInput) return;

  var allOptions = Array.prototype.slice.call(docSelect.options).slice(1);

  specSelect.addEventListener('change', function () {
    var chosen = this.value;
    docSelect.innerHTML = '<option value="" disabled selected>Select Doctor</option>';
    feesInput.value = '';
    allOptions.forEach(function (opt) {
      if (opt.getAttribute('data-spec') === chosen) {
        docSelect.appendChild(opt.cloneNode(true));
      }
    });
  });

  docSelect.addEventListener('change', function () {
    var selected = this.options[this.selectedIndex];
    feesInput.value = selected ? (selected.getAttribute('data-value') || '') : '';
  });
});
</script>

<?php require __DIR__ . '/include/layout_footer.php'; ?>
