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
  <div class="hms-auth-shell" style="width:100%;max-width:960px;">
    <aside class="hms-auth-aside">
      <div>
        <span class="hms-kicker" style="color:var(--hms-sage);margin-bottom:12px;">Patient Portal</span>
        <h3>Welcome Back.</h3>
        <p>Sign in to manage scheduled appointments, review prescriptions, and download PDF billing summaries.</p>
        <ul class="hms-auth-list">
          <li><i data-lucide="check"></i> Book or cancel appointments</li>
          <li><i data-lucide="check"></i> View digital prescriptions</li>
          <li><i data-lucide="check"></i> Download PDF consultation bills</li>
        </ul>
      </div>
      <div style="margin-top:32px;">
        <p style="font-size:13px;margin-bottom:10px;">New patient?</p>
        <a href="index.php#patient-portal" class="hms-btn hms-btn-outline hms-btn-block" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.28);">
          Create Account
        </a>
      </div>
    </aside>

    <div class="hms-auth-body">
      <h1 style="font-size:28px;margin-bottom:6px;">Patient Login</h1>
      <p style="font-size:14px;margin-bottom:28px;">Enter your registered email address and password.</p>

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

        <button type="submit" id="inputbtn" name="patsub" class="hms-btn hms-btn-primary hms-btn-lg hms-btn-block" style="margin-top:10px;">
          Sign In
          <i data-lucide="arrow-right" class="arrow-shift"></i>
        </button>
      </form>

      <div style="margin-top:24px;padding-top:16px;border-top:1px solid var(--hms-border);display:flex;justify-content:space-between;font-size:13px;flex-wrap:wrap;gap:12px;">
        <a href="index.php#doctor-portal">Doctor Portal</a>
        <a href="index.php#admin-portal">Administration Portal</a>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/include/layout_footer.php'; ?>
