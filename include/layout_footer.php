<?php
/**
 * Shared Public Footer & Script Includes
 */
if (!empty($showPublicFooter)):
?>
<footer class="hms-footer">
  <div class="hms-container">
    <div class="hms-footer-grid">
      <div>
        <a class="hms-brand" href="index.php">
          <span class="hms-wordmark-bars" aria-hidden="true"><span></span><span></span></span>
          <span>Global Hospitals</span>
        </a>
        <p>A smarter way to manage appointments, healthcare professionals and patient experiences.</p>
      </div>
      <div>
        <h4>Navigation</h4>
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
          <li><a href="index.php#admin-portal">Administration Portal</a></li>
        </ul>
      </div>
      <div>
        <h4>Information</h4>
        <ul>
          <li><a href="index.php#how-it-works">How It Works</a></li>
          <li><a href="services.html#privacy">Privacy Policy</a></li>
          <li><a href="contact.html">Support Inquiry</a></li>
        </ul>
      </div>
    </div>
    <div class="hms-footer-bottom">
      <span>&copy; <?php echo date('Y'); ?> Global Hospitals. All rights reserved.</span>
      <span>Healthcare Management Platform</span>
    </div>
  </div>
</footer>
<?php endif; ?>
<script src="assets/js/main.js?v=<?php echo is_file(dirname(__DIR__) . '/assets/js/main.js') ? filemtime(dirname(__DIR__) . '/assets/js/main.js') : '1'; ?>" defer></script>
<?php if (!empty($isDashboard)): ?>
<script src="assets/js/dashboard.js?v=<?php echo is_file(dirname(__DIR__) . '/assets/js/dashboard.js') ? filemtime(dirname(__DIR__) . '/assets/js/dashboard.js') : '1'; ?>" defer></script>
<?php endif; ?>
</body>
</html>
