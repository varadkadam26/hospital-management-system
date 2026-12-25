<?php
/**
 * Shared Public Footer & Script Includes
 * Set $showPublicFooter = true for marketing/auth pages.
 */
if (!empty($showPublicFooter)):
?>
<footer class="hms-footer">
  <div class="hms-container">
    <div class="hms-footer-grid">
      <div>
        <a class="hms-brand" href="index.php">
          <span class="hms-brand-mark"><i data-lucide="activity"></i></span>
          <span>Global Hospitals</span>
        </a>
        <p>Connecting patients, doctors, and healthcare administrators through one seamless digital healthcare platform.</p>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="services.html#about">About</a></li>
          <li><a href="services.html">Services</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Portals</h4>
        <ul>
          <li><a href="index1.php">Patient Login</a></li>
          <li><a href="index.php#patient-portal">Patient Registration</a></li>
          <li><a href="index.php#doctor-portal">Doctor Portal</a></li>
          <li><a href="index.php#admin-portal">Admin Portal</a></li>
        </ul>
      </div>
      <div>
        <h4>Platform</h4>
        <ul>
          <li><a href="contact.html">Contact Support</a></li>
          <li><a href="services.html#privacy">Privacy Policy</a></li>
          <li><a href="index.php#features">Features</a></li>
          <li><a href="index.php#how-it-works">How It Works</a></li>
        </ul>
      </div>
    </div>
    <div class="hms-footer-bottom">
      <span>&copy; <?php echo date('Y'); ?> Global Hospitals. All rights reserved.</span>
      <span>Secure Healthcare Management Platform</span>
    </div>
  </div>
</footer>
<?php endif; ?>
<script src="assets/js/main.js" defer></script>
<?php if (!empty($isDashboard)): ?>
<script src="assets/js/dashboard.js" defer></script>
<?php endif; ?>
</body>
</html>

