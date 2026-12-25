<?php
require_once __DIR__ . '/include/security.php';
hms_start_session();

$pageTitle = 'Global Hospitals — Healthcare Management, Simplified';
$activeNav = 'home';
$showPublicFooter = true;
$timedOut = isset($_GET['timeout']);

require __DIR__ . '/include/layout_head.php';
require __DIR__ . '/include/navbar.php';
?>

<main>
  <?php if ($timedOut): ?>
  <div class="hms-container" style="padding-top:20px;">
    <div class="hms-alert hms-alert-warning" role="alert">
      <i data-lucide="clock"></i>
      <span>Your session expired due to inactivity. Please sign in again to continue.</span>
    </div>
  </div>
  <?php endif; ?>

  <!-- Hero Section -->
  <section class="hms-hero">
    <div class="hms-container hms-hero-grid">
      <div>
        <span class="hms-eyebrow">
          <i data-lucide="shield-check" style="width:14px;height:14px;"></i>
          Digital Healthcare Platform
        </span>
        <h1>Healthcare Management, Simplified.</h1>
        <p class="hms-hero-lead">
          Connecting patients, doctors and healthcare administrators through one seamless digital healthcare platform.
        </p>
        <div class="hms-hero-actions">
          <a href="#patient-portal" class="hms-btn hms-btn-primary hms-btn-lg" data-jump-portal="patient">
            <i data-lucide="user-plus"></i>
            Register as Patient
          </a>
          <a href="index1.php" class="hms-btn hms-btn-outline hms-btn-lg">
            <i data-lucide="log-in"></i>
            Patient Login
          </a>
        </div>
      </div>
      <div class="hms-hero-media">
        <img src="images/hero-healthcare.jpg" alt="Healthcare professionals reviewing patient records on a tablet in a modern hospital" loading="eager">
      </div>
    </div>
  </section>

  <!-- Trust Section (no fabricated statistics) -->
  <section class="hms-trust" aria-label="Platform highlights">
    <div class="hms-container hms-trust-grid">
      <div class="hms-trust-item">
        <span class="hms-trust-icon"><i data-lucide="heart-pulse"></i></span>
        <span>Patient-focused healthcare</span>
      </div>
      <div class="hms-trust-item">
        <span class="hms-trust-icon"><i data-lucide="calendar-check"></i></span>
        <span>Simplified appointment management</span>
      </div>
      <div class="hms-trust-item">
        <span class="hms-trust-icon"><i data-lucide="stethoscope"></i></span>
        <span>Connected healthcare professionals</span>
      </div>
      <div class="hms-trust-item">
        <span class="hms-trust-icon"><i data-lucide="lock"></i></span>
        <span>Secure patient information</span>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="hms-section" id="features">
    <div class="hms-container">
      <div class="hms-section-head">
        <h2>Everything needed to coordinate care</h2>
        <p>Dedicated, role-based workspaces keep appointments, prescriptions, and hospital operations organized in one place.</p>
      </div>
      <div class="hms-grid-3">
        <div class="hms-feature-card">
          <div class="hms-feature-icon"><i data-lucide="calendar-plus"></i></div>
          <h3>Online Appointment Booking</h3>
          <p>Patients can choose a specialization, select an available doctor, view consultancy fees, and schedule visits effortlessly.</p>
        </div>
        <div class="hms-feature-card">
          <div class="hms-feature-icon"><i data-lucide="user-cog"></i></div>
          <h3>Doctor Management</h3>
          <p>Administrators can add or remove doctors, manage specializations, and maintain up-to-date consultancy fee records.</p>
        </div>
        <div class="hms-feature-card">
          <div class="hms-feature-icon"><i data-lucide="folder-heart"></i></div>
          <h3>Patient Records</h3>
          <p>Keep patient registrations, contact details, and consultation histories cleanly structured and easy to look up.</p>
        </div>
        <div class="hms-feature-card">
          <div class="hms-feature-icon"><i data-lucide="file-text"></i></div>
          <h3>Digital Prescriptions</h3>
          <p>Doctors record diagnosis, allergies, and prescriptions directly after consultations, with downloadable PDF bills.</p>
        </div>
        <div class="hms-feature-card">
          <div class="hms-feature-icon"><i data-lucide="clock"></i></div>
          <h3>Appointment Tracking</h3>
          <p>Clear appointment statuses let patients, doctors, and administrators see active and cancelled visits at a glance.</p>
        </div>
        <div class="hms-feature-card">
          <div class="hms-feature-icon"><i data-lucide="layout-dashboard"></i></div>
          <h3>Hospital Administration</h3>
          <p>Centralized administrative dashboard for overseeing appointments, reviewing patient inquiries, and searching records.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works Section -->
  <section class="hms-section hms-section-alt" id="how-it-works">
    <div class="hms-container">
      <div class="hms-section-head">
        <h2>How it works</h2>
        <p>From registration to accessing your digital prescription in five straightforward steps.</p>
      </div>
      <div class="hms-steps">
        <div class="hms-step">
          <span class="hms-step-num">1</span>
          <h4>Register as a patient</h4>
          <p>Create your account using the Patient Portal below.</p>
        </div>
        <div class="hms-step">
          <span class="hms-step-num">2</span>
          <h4>Access your dashboard</h4>
          <p>Sign in securely to view appointments and records.</p>
        </div>
        <div class="hms-step">
          <span class="hms-step-num">3</span>
          <h4>Book an appointment</h4>
          <p>Select specialization, doctor, date, and preferred time.</p>
        </div>
        <div class="hms-step">
          <span class="hms-step-num">4</span>
          <h4>Consult your doctor</h4>
          <p>Meet your assigned physician at the scheduled slot.</p>
        </div>
        <div class="hms-step">
          <span class="hms-step-num">5</span>
          <h4>Access prescriptions</h4>
          <p>View prescriptions and download your PDF bill anytime.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Portal Access Section -->
  <section class="hms-section" id="patient-portal">
    <div id="doctor-portal"></div>
    <div id="admin-portal"></div>
    <div class="hms-container">
      <div class="hms-section-head">
        <h2>Access your portal</h2>
        <p>Select your role to register as a new patient or sign in to your workspace.</p>
      </div>

      <div style="text-align:center;">
        <div class="hms-portal-tabs" role="tablist" aria-label="Portal selection">
          <button type="button" class="hms-portal-tab active" role="tab" aria-selected="true" data-portal-tab="patient">
            <i data-lucide="user"></i>
            Patient Portal
          </button>
          <button type="button" class="hms-portal-tab" role="tab" aria-selected="false" data-portal-tab="doctor">
            <i data-lucide="stethoscope"></i>
            Doctor Portal
          </button>
          <button type="button" class="hms-portal-tab" role="tab" aria-selected="false" data-portal-tab="admin">
            <i data-lucide="shield"></i>
            Admin Portal
          </button>
        </div>
      </div>

      <!-- Patient Registration Panel -->
      <div class="hms-portal-panel active" data-portal-panel="patient" role="tabpanel">
        <div class="hms-auth-shell">
          <aside class="hms-auth-aside">
            <div>
              <h3>Patient Portal</h3>
              <p>Create your patient account to book appointments, track visit status, and view prescriptions online.</p>
              <ul class="hms-auth-list">
                <li><i data-lucide="check-circle-2"></i> Book appointments with live fee lookup</li>
                <li><i data-lucide="check-circle-2"></i> Track &amp; cancel upcoming visits</li>
                <li><i data-lucide="check-circle-2"></i> View prescriptions &amp; PDF bills</li>
              </ul>
            </div>
            <div style="margin-top:28px;">
              <p style="margin-bottom:10px;font-size:13px;">Already have an account?</p>
              <a href="index1.php" class="hms-btn hms-btn-secondary hms-btn-block">
                <i data-lucide="log-in"></i>
                Sign in as Patient
              </a>
            </div>
          </aside>
          <div class="hms-auth-body">
            <h3 style="margin-bottom:4px;">Register as a Patient</h3>
            <p style="font-size:13.5px;margin-bottom:22px;">Complete the form below to create your account.</p>

            <form method="post" action="func2.php" data-hms-form onsubmit="return checkPatientForm();">
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="reg-fname">First Name <span class="hms-required">*</span></label>
                  <input id="reg-fname" type="text" class="hms-input" name="fname" placeholder="Enter first name" required>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="reg-lname">Last Name <span class="hms-required">*</span></label>
                  <input id="reg-lname" type="text" class="hms-input" name="lname" placeholder="Enter last name" required>
                </div>
              </div>

              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="reg-email">Email Address <span class="hms-required">*</span></label>
                  <input id="reg-email" type="email" class="hms-input" name="email" placeholder="you@example.com" required>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="reg-contact">Phone Number <span class="hms-required">*</span></label>
                  <input id="reg-contact" type="tel" class="hms-input" name="contact" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="10-digit mobile number" required>
                </div>
              </div>

              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="password">Password <span class="hms-required">*</span></label>
                  <div class="hms-input-wrap">
                    <input id="password" type="password" class="hms-input" name="password" minlength="6" placeholder="Min. 6 characters" onkeyup="checkPwMatch();" required>
                    <button type="button" class="hms-pw-toggle" data-pw-toggle="password" aria-label="Show password">
                      <i data-lucide="eye"></i>
                    </button>
                  </div>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="cpassword">Confirm Password <span class="hms-required">*</span></label>
                  <div class="hms-input-wrap">
                    <input id="cpassword" type="password" class="hms-input" name="cpassword" minlength="6" placeholder="Re-enter password" onkeyup="checkPwMatch();" required>
                    <button type="button" class="hms-pw-toggle" data-pw-toggle="cpassword" aria-label="Show password">
                      <i data-lucide="eye"></i>
                    </button>
                  </div>
                  <span id="message" class="hms-help" aria-live="polite"></span>
                </div>
              </div>

              <div class="hms-form-group">
                <span class="hms-label">Gender <span class="hms-required">*</span></span>
                <div class="hms-radio-group">
                  <label class="hms-radio"><input type="radio" name="gender" value="Male" checked> Male</label>
                  <label class="hms-radio"><input type="radio" name="gender" value="Female"> Female</label>
                </div>
              </div>

              <button type="submit" name="patsub1" class="hms-btn hms-btn-primary hms-btn-lg hms-btn-block">
                <i data-lucide="user-plus"></i>
                Create Patient Account
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Doctor Login Panel -->
      <div class="hms-portal-panel" data-portal-panel="doctor" role="tabpanel">
        <div class="hms-auth-shell">
          <aside class="hms-auth-aside">
            <div>
              <h3>Doctor Portal</h3>
              <p>Secure clinical workspace for viewing assigned appointments, searching patients, and issuing prescriptions.</p>
              <ul class="hms-auth-list">
                <li><i data-lucide="check-circle-2"></i> View assigned patient appointments</li>
                <li><i data-lucide="check-circle-2"></i> Manage appointment cancellations</li>
                <li><i data-lucide="check-circle-2"></i> Issue digital prescriptions</li>
              </ul>
            </div>
            <p style="font-size:12.5px;margin:28px 0 0;opacity:0.7;">Credentials are issued by your hospital administrator.</p>
          </aside>
          <div class="hms-auth-body">
            <h3 style="margin-bottom:4px;">Sign in as Doctor</h3>
            <p style="font-size:13.5px;margin-bottom:22px;">Enter your doctor username and password to access your workspace.</p>

            <form method="post" action="func1.php" data-hms-form>
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-group">
                <label class="hms-label" for="doc-user">Doctor Username <span class="hms-required">*</span></label>
                <input id="doc-user" type="text" class="hms-input" name="username3" placeholder="Enter your username" required autocomplete="username">
              </div>
              <div class="hms-form-group">
                <label class="hms-label" for="doc-pass">Password <span class="hms-required">*</span></label>
                <div class="hms-input-wrap">
                  <input id="doc-pass" type="password" class="hms-input" name="password3" placeholder="Enter your password" required autocomplete="current-password">
                  <button type="button" class="hms-pw-toggle" data-pw-toggle="doc-pass" aria-label="Show password">
                    <i data-lucide="eye"></i>
                  </button>
                </div>
              </div>
              <button type="submit" name="docsub1" class="hms-btn hms-btn-secondary hms-btn-lg hms-btn-block">
                <i data-lucide="log-in"></i>
                Sign in to Doctor Portal
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Admin Login Panel -->
      <div class="hms-portal-panel" data-portal-panel="admin" role="tabpanel">
        <div class="hms-auth-shell">
          <aside class="hms-auth-aside">
            <div>
              <h3>Admin Portal</h3>
              <p>Administrative console for managing doctors, reviewing appointments, patient records, and incoming inquiries.</p>
              <ul class="hms-auth-list">
                <li><i data-lucide="check-circle-2"></i> Add or remove doctor accounts</li>
                <li><i data-lucide="check-circle-2"></i> Monitor appointments &amp; prescriptions</li>
                <li><i data-lucide="check-circle-2"></i> Review contact form inquiries</li>
              </ul>
            </div>
            <p style="font-size:12.5px;margin:28px 0 0;opacity:0.7;">Authorized hospital administrators only.</p>
          </aside>
          <div class="hms-auth-body">
            <h3 style="margin-bottom:4px;">Secure Admin Login</h3>
            <p style="font-size:13.5px;margin-bottom:22px;">Enter your administrator credentials to continue.</p>

            <form method="post" action="func3.php" data-hms-form>
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-group">
                <label class="hms-label" for="adm-user">Administrator Username <span class="hms-required">*</span></label>
                <input id="adm-user" type="text" class="hms-input" name="username1" placeholder="Enter admin username" required autocomplete="username">
              </div>
              <div class="hms-form-group">
                <label class="hms-label" for="adm-pass">Password <span class="hms-required">*</span></label>
                <div class="hms-input-wrap">
                  <input id="adm-pass" type="password" class="hms-input" name="password2" placeholder="Enter admin password" required autocomplete="current-password">
                  <button type="button" class="hms-pw-toggle" data-pw-toggle="adm-pass" aria-label="Show password">
                    <i data-lucide="eye"></i>
                  </button>
                </div>
              </div>
              <button type="submit" name="adsub" class="hms-btn hms-btn-primary hms-btn-lg hms-btn-block">
                <i data-lucide="shield-check"></i>
                Sign in to Admin Portal
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
function checkPwMatch() {
  var p1 = document.getElementById('password').value;
  var p2 = document.getElementById('cpassword').value;
  var msg = document.getElementById('message');
  if (!p2) { msg.textContent = ''; msg.className = 'hms-help'; return; }
  if (p1 === p2) {
    msg.textContent = 'Passwords match';
    msg.className = 'hms-help ok';
  } else {
    msg.textContent = 'Passwords do not match';
    msg.className = 'hms-help err';
  }
}

function checkPatientForm() {
  var p1 = document.getElementById('password').value;
  var p2 = document.getElementById('cpassword').value;
  if (p1.length < 6) {
    alert('Password must be at least 6 characters long.');
    return false;
  }
  if (p1 !== p2) {
    alert('Passwords do not match. Please try again.');
    return false;
  }
  return true;
}
</script>

<?php require __DIR__ . '/include/layout_footer.php'; ?>
