<?php
require_once __DIR__ . '/include/security.php';
hms_start_session();

$pageTitle = 'Patient Login — Global Hospitals';
$activeNav = 'patient';
$showPublicFooter = true;

require __DIR__ . '/include/layout_head.php';
require __DIR__ . '/include/navbar.php';
?>

<main class="hms-centered-page">
  <div class="hms-auth-shell" style="width:100%;">
    <aside class="hms-auth-aside">
      <div>
        <h3>Welcome Back</h3>
        <p>Sign in to your patient dashboard to manage appointments, view prescriptions, and download PDF bills.</p>
        <ul class="hms-auth-list">
          <li><i data-lucide="calendar-check"></i> Book or cancel appointments</li>
          <li><i data-lucide="file-text"></i> Review digital prescriptions</li>
          <li><i data-lucide="download"></i> Generate PDF billing summaries</li>
        </ul>
      </div>
      <div style="margin-top:28px;">
        <p style="font-size:13px;margin-bottom:10px;">New to Global Hospitals?</p>
        <a href="index.php#patient-portal" class="hms-btn hms-btn-outline hms-btn-block" style="background:rgba(255,255,255,0.1);color:#fff;border-color:rgba(255,255,255,0.3);">
          Create Patient Account
        </a>
      </div>
    </aside>

    <div class="hms-auth-body">
      <div style="margin-bottom:24px;">
        <span class="hms-eyebrow" style="margin-bottom:10px;">
          <i data-lucide="user" style="width:13px;height:13px;"></i>
          Patient Portal
        </span>
        <h1 style="font-size:26px;margin-bottom:4px;">Patient Login</h1>
        <p style="font-size:14px;margin:0;">Enter your registered email address and password.</p>
      </div>

      <form method="POST" action="func.php" data-hms-form>
        <?php echo hms_csrf_field(); ?>
        <div class="hms-form-group">
          <label class="hms-label" for="pat-email">Email Address <span class="hms-required">*</span></label>
          <input id="pat-email" type="email" name="email" class="hms-input" placeholder="you@example.com" required autocomplete="email">
        </div>

        <div class="hms-form-group">
          <label class="hms-label" for="pat-password">Password <span class="hms-required">*</span></label>
          <div class="hms-input-wrap">
            <input id="pat-password" type="password" name="password2" class="hms-input" placeholder="Enter your password" required autocomplete="current-password">
            <button type="button" class="hms-pw-toggle" data-pw-toggle="pat-password" aria-label="Show password">
              <i data-lucide="eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" id="inputbtn" name="patsub" class="hms-btn hms-btn-primary hms-btn-lg hms-btn-block" style="margin-top:8px;">
          <i data-lucide="log-in"></i>
          Sign In
        </button>
      </form>

      <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--hms-border);display:flex;justify-content:space-between;font-size:13px;flex-wrap:wrap;gap:8px;">
        <a href="index.php#doctor-portal">Doctor Login</a>
        <a href="index.php#admin-portal">Admin Login</a>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/include/layout_footer.php'; ?>
