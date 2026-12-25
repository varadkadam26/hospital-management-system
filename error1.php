<?php
$pageTitle = 'Registration Error — Global Hospitals';
require __DIR__ . '/include/layout_head.php';
?>
<main class="hms-centered-page">
  <div class="hms-status-card">
    <span class="hms-status-icon danger"><i data-lucide="alert-triangle"></i></span>
    <h1 style="font-size:22px;margin-bottom:8px;">Passwords do not match</h1>
    <p style="margin-bottom:24px;">Confirm password did not match the password you entered. Please try registering again.</p>
    <a href="index.php#patient-portal" class="hms-btn hms-btn-primary hms-btn-block">
      <i data-lucide="arrow-left"></i>
      Try Again
    </a>
  </div>
</main>
<?php require __DIR__ . '/include/layout_footer.php'; ?>
