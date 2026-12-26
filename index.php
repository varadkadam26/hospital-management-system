<?php
require_once __DIR__ . '/include/security.php';
hms_start_session();

$pageTitle = 'Global Hospitals — Healthcare, thoughtfully connected.';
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

  <!-- Editorial Split Hero -->
  <section class="hms-hero">
    <div class="hms-container hms-hero-grid">
      <div>
        <span class="hms-kicker">Global Hospitals Platform</span>
        <h1>
          <span class="hms-hero-line"><span>Healthcare,</span></span>
          <span class="hms-hero-line"><span><em class="hms-serif-accent">thoughtfully</em> connected.</span></span>
        </h1>
        <p class="hms-hero-lead">
          One connected platform for patients, doctors and healthcare teams to manage care with clarity and confidence.
        </p>
        <div class="hms-hero-actions">
          <a href="#patient-portal" class="hms-btn hms-btn-primary hms-btn-lg" data-jump-portal="patient">
            Register as Patient
            <i data-lucide="arrow-right" class="arrow-shift"></i>
          </a>
          <a href="index1.php" class="hms-link-underline">
            Patient Login
            <i data-lucide="arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="hms-hero-media">
        <img src="images/hero-healthcare.jpg" data-parallax alt="Physicians reviewing digital patient records in a calm, sunlit hospital lounge" loading="eager">
      </div>
    </div>
  </section>

  <!-- Hairline Index Strip -->
  <section class="hms-index-strip" aria-label="Platform pillars">
    <div class="hms-container">
      <div class="hms-index-grid">
        <div class="hms-index-item" data-reveal data-delay="0">
          <span class="hms-index-num">01</span>
          <p class="hms-index-title">Patient-focused scheduling</p>
        </div>
        <div class="hms-index-item" data-reveal data-delay="80">
          <span class="hms-index-num">02</span>
          <p class="hms-index-title">Connected doctor workspaces</p>
        </div>
        <div class="hms-index-item" data-reveal data-delay="160">
          <span class="hms-index-num">03</span>
          <p class="hms-index-title">Digital prescriptions &amp; bills</p>
        </div>
        <div class="hms-index-item" data-reveal data-delay="240">
          <span class="hms-index-num">04</span>
          <p class="hms-index-title">Protected patient information</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Editorial Spread 01 — Appointment & Patient Management -->
  <section class="hms-editorial" id="features">
    <div class="hms-container">
      <div class="hms-spread">
        <div data-reveal>
          <span class="hms-spread-num">01 — Patient Management</span>
          <h2>Appointment scheduling built for clarity.</h2>
          <p>
            Patients move directly from registration to booking a consultation with the right specialization, clear fee visibility, and real-time visit status.
          </p>
          <ul class="hms-spread-list">
            <li>Online appointment booking <span>Patient</span></li>
            <li>Live consultancy fee lookup <span>Automatic</span></li>
            <li>Appointment status &amp; cancellation <span>Instant</span></li>
          </ul>
          <a href="#patient-portal" class="hms-link-underline" data-jump-portal="patient">
            Open Patient Portal
            <i data-lucide="arrow-right"></i>
          </a>
        </div>
        <div class="hms-spread-media" data-reveal-clip>
          <img src="img/photo/1.jpg" alt="Modern hospital clinical corridor" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- Editorial Spread 02 — Clinical Workspace & Prescriptions -->
  <section class="hms-editorial hms-editorial-alt">
    <div class="hms-container">
      <div class="hms-spread reverse">
        <div data-reveal>
          <span class="hms-spread-num">02 — Clinical Workspace</span>
          <h2>Focused tools for doctors and digital prescriptions.</h2>
          <p>
            Doctors review assigned visits, look up patients cleanly, record diagnosis and allergies, and issue structured prescriptions with downloadable PDF bills.
          </p>
          <ul class="hms-spread-list">
            <li>Assigned appointment queue <span>Doctor</span></li>
            <li>Structured diagnosis &amp; allergies <span>Prescriptions</span></li>
            <li>Downloadable consultation summaries <span>PDF</span></li>
          </ul>
          <a href="#doctor-portal" class="hms-link-underline" data-jump-portal="doctor">
            Sign in as Doctor
            <i data-lucide="arrow-right"></i>
          </a>
        </div>
        <div class="hms-spread-media" data-reveal-clip>
          <img src="img/photo/4.jpg" alt="Clinical monitoring equipment in a modern care environment" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- Sticky Editorial Storytelling — Platform Architecture -->
  <section class="hms-sticky-section" aria-label="Platform capabilities">
    <div class="hms-container hms-sticky-grid">
      <div class="hms-sticky-aside" data-reveal>
        <span class="hms-kicker">Built for Care Teams</span>
        <h2>One quiet system across <em class="hms-serif-accent">every role.</em></h2>
        <p style="margin-bottom:24px;">Instead of disconnected tools, each department works inside a calm, role-specific workspace backed by the same live clinical records.</p>
        <a href="services.html" class="hms-link-underline">
          Explore departments
          <i data-lucide="arrow-right"></i>
        </a>
      </div>

      <div class="hms-chapters">
        <article class="hms-chapter" data-reveal>
          <span class="hms-chapter-index">01</span>
          <div>
            <h3>Patient Management</h3>
            <p>Account registration, contact details, appointment history, and consultation summaries kept private behind authenticated role-based sessions.</p>
          </div>
        </article>
        <article class="hms-chapter" data-reveal data-delay="60">
          <span class="hms-chapter-index">02</span>
          <div>
            <h3>Appointment Scheduling</h3>
            <p>Filter physicians by specialization, preview consultancy fees automatically, prevent double-booked time slots, and cancel cleanly when plans change.</p>
          </div>
        </article>
        <article class="hms-chapter" data-reveal data-delay="120">
          <span class="hms-chapter-index">03</span>
          <div>
            <h3>Doctor Workspace</h3>
            <p>Review assigned appointments, search patients by contact number, record diagnoses and allergies, and notify patients on cancellation via optional SMTP.</p>
          </div>
        </article>
        <article class="hms-chapter" data-reveal data-delay="180">
          <span class="hms-chapter-index">04</span>
          <div>
            <h3>Hospital Administration</h3>
            <p>Oversee active appointments, physician accounts, patient directories, prescription logs, contact inquiries, and live operational charts powered by real records.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Editorial Journey — Midnight Navy Timeline Rail -->
  <section class="hms-journey" id="how-it-works">
    <div class="hms-container">
      <div class="hms-journey-head" data-reveal>
        <div>
          <span class="hms-kicker" style="color:var(--hms-sage);">Patient Journey</span>
          <h2>From registration to digital prescription.</h2>
        </div>
        <p style="max-width:380px;margin:0;">Four straightforward steps connecting patients, doctors, and hospital administration inside one unified platform.</p>
      </div>

      <div class="hms-rail">
        <div class="hms-rail-step" data-reveal data-delay="0">
          <span class="hms-rail-num">STEP 01</span>
          <h3>Create your account</h3>
          <p>Register securely as a patient and enter your personal dashboard immediately.</p>
        </div>
        <div class="hms-rail-step" data-reveal data-delay="90">
          <span class="hms-rail-num">STEP 02</span>
          <h3>Select your specialist</h3>
          <p>Choose a medical specialization, preferred doctor, date, and available time slot.</p>
        </div>
        <div class="hms-rail-step" data-reveal data-delay="180">
          <span class="hms-rail-num">STEP 03</span>
          <h3>Attend consultation</h3>
          <p>Your assigned physician manages the visit and records notes directly in the system.</p>
        </div>
        <div class="hms-rail-step" data-reveal data-delay="270">
          <span class="hms-rail-num">STEP 04</span>
          <h3>Access prescriptions</h3>
          <p>Review your digital prescription and download a clean PDF billing summary anytime.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Portal Access Section -->
  <section class="hms-section" id="patient-portal">
    <div id="doctor-portal"></div>
    <div id="admin-portal"></div>
    <div class="hms-container">
      <div class="hms-section-head" data-reveal>
        <span class="hms-kicker">Portal Access</span>
        <h2>Sign in or register by role.</h2>
        <p style="margin:0;">Dedicated workspaces for patients, physicians, and hospital administrators.</p>
      </div>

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
          Administration Portal
        </button>
      </div>

      <!-- Patient Registration Panel -->
      <div class="hms-portal-panel active" data-portal-panel="patient" role="tabpanel">
        <div class="hms-auth-shell">
          <aside class="hms-auth-aside">
            <div>
              <h3>Patient Portal</h3>
              <p>Create your account to schedule appointments, track status updates, and access prescriptions.</p>
              <ul class="hms-auth-list">
                <li><i data-lucide="check"></i> Appointment booking with fee visibility</li>
                <li><i data-lucide="check"></i> Manage and cancel scheduled visits</li>
                <li><i data-lucide="check"></i> Prescriptions and PDF bills</li>
              </ul>
            </div>
            <div style="margin-top:32px;">
              <p style="margin-bottom:10px;font-size:13px;">Already registered?</p>
              <a href="index1.php" class="hms-btn hms-btn-secondary hms-btn-block">
                Sign in as Patient
                <i data-lucide="arrow-right" class="arrow-shift"></i>
              </a>
            </div>
          </aside>
          <div class="hms-auth-body">
            <h3 style="font-size:22px;margin-bottom:4px;">Register as a Patient</h3>
            <p style="font-size:14px;margin-bottom:24px;">Enter your details below to create your account.</p>

            <form method="post" action="func2.php" data-hms-form onsubmit="return checkPatientForm();">
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="reg-fname">First Name <span class="hms-required">*</span></label>
                  <input id="reg-fname" type="text" class="hms-input" name="fname" placeholder="First name" required>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="reg-lname">Last Name <span class="hms-required">*</span></label>
                  <input id="reg-lname" type="text" class="hms-input" name="lname" placeholder="Last name" required>
                </div>
              </div>

              <div class="hms-form-row">
                <div class="hms-form-group">
                  <label class="hms-label" for="reg-email">Email Address <span class="hms-required">*</span></label>
                  <input id="reg-email" type="email" class="hms-input" name="email" placeholder="you@example.com" required>
                </div>
                <div class="hms-form-group">
                  <label class="hms-label" for="reg-contact">Phone Number <span class="hms-required">*</span></label>
                  <input id="reg-contact" type="tel" class="hms-input" name="contact" minlength="10" maxlength="10" pattern="[0-9]{10}" placeholder="10-digit number" required>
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
                Create Patient Account
                <i data-lucide="arrow-right" class="arrow-shift"></i>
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
              <p>Access assigned consultations, review patient details, and record prescriptions securely.</p>
              <ul class="hms-auth-list">
                <li><i data-lucide="check"></i> Assigned appointment schedule</li>
                <li><i data-lucide="check"></i> Patient contact lookup</li>
                <li><i data-lucide="check"></i> Digital prescription workspace</li>
              </ul>
            </div>
            <p style="font-size:12.5px;margin:28px 0 0;opacity:0.65;">Doctor credentials are managed by administration.</p>
          </aside>
          <div class="hms-auth-body">
            <h3 style="font-size:22px;margin-bottom:4px;">Doctor Sign In</h3>
            <p style="font-size:14px;margin-bottom:24px;">Enter your doctor username and password.</p>

            <form method="post" action="func1.php" data-hms-form>
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-group">
                <label class="hms-label" for="doc-user">Doctor Username <span class="hms-required">*</span></label>
                <input id="doc-user" type="text" class="hms-input" name="username3" placeholder="Username" required autocomplete="username">
              </div>
              <div class="hms-form-group">
                <label class="hms-label" for="doc-pass">Password <span class="hms-required">*</span></label>
                <div class="hms-input-wrap">
                  <input id="doc-pass" type="password" class="hms-input" name="password3" placeholder="Password" required autocomplete="current-password">
                  <button type="button" class="hms-pw-toggle" data-pw-toggle="doc-pass" aria-label="Show password">
                    <i data-lucide="eye"></i>
                  </button>
                </div>
              </div>
              <button type="submit" name="docsub1" class="hms-btn hms-btn-secondary hms-btn-lg hms-btn-block">
                Enter Doctor Workspace
                <i data-lucide="arrow-right" class="arrow-shift"></i>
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
              <h3>Administration Portal</h3>
              <p>Operational console for doctors, patients, appointments, prescriptions, and incoming inquiries.</p>
              <ul class="hms-auth-list">
                <li><i data-lucide="check"></i> Add and manage physician accounts</li>
                <li><i data-lucide="check"></i> Live appointment &amp; status charts</li>
                <li><i data-lucide="check"></i> Contact message review</li>
              </ul>
            </div>
            <p style="font-size:12.5px;margin:28px 0 0;opacity:0.65;">Restricted to authorized administrators.</p>
          </aside>
          <div class="hms-auth-body">
            <h3 style="font-size:22px;margin-bottom:4px;">Administrator Sign In</h3>
            <p style="font-size:14px;margin-bottom:24px;">Authenticate to access the operations console.</p>

            <form method="post" action="func3.php" data-hms-form>
              <?php echo hms_csrf_field(); ?>
              <div class="hms-form-group">
                <label class="hms-label" for="adm-user">Administrator Username <span class="hms-required">*</span></label>
                <input id="adm-user" type="text" class="hms-input" name="username1" placeholder="Admin username" required autocomplete="username">
              </div>
              <div class="hms-form-group">
                <label class="hms-label" for="adm-pass">Password <span class="hms-required">*</span></label>
                <div class="hms-input-wrap">
                  <input id="adm-pass" type="password" class="hms-input" name="password2" placeholder="Password" required autocomplete="current-password">
                  <button type="button" class="hms-pw-toggle" data-pw-toggle="adm-pass" aria-label="Show password">
                    <i data-lucide="eye"></i>
                  </button>
                </div>
              </div>
              <button type="submit" name="adsub" class="hms-btn hms-btn-primary hms-btn-lg hms-btn-block">
                Enter Administration Portal
                <i data-lucide="arrow-right" class="arrow-shift"></i>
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
  if (p1 === p2) { msg.textContent = 'Passwords match'; msg.className = 'hms-help ok'; }
  else { msg.textContent = 'Passwords do not match'; msg.className = 'hms-help err'; }
}

function checkPatientForm() {
  var p1 = document.getElementById('password').value;
  var p2 = document.getElementById('cpassword').value;
  if (p1.length < 6) { alert('Password must be at least 6 characters long.'); return false; }
  if (p1 !== p2) { alert('Passwords do not match. Please try again.'); return false; }
  return true;
}
</script>

<?php require __DIR__ . '/include/layout_footer.php'; ?>
