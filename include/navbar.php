<?php
/**
 * Shared Public Navigation Bar
 * Set $activeNav = 'home' | 'services' | 'contact' | 'patient'
 */
$__hmsActive = $activeNav ?? '';
?>
<header class="hms-nav">
  <div class="hms-container hms-nav-inner">
    <a class="hms-brand" href="index.php">
      <span class="hms-brand-mark"><i data-lucide="activity"></i></span>
      <span>Global Hospitals</span>
    </a>

    <nav aria-label="Primary navigation">
      <ul class="hms-nav-links">
        <li><a href="index.php" class="<?php echo $__hmsActive === 'home' ? 'active' : ''; ?>">Home</a></li>
        <li><a href="services.html#about">About</a></li>
        <li><a href="services.html" class="<?php echo $__hmsActive === 'services' ? 'active' : ''; ?>">Services</a></li>
        <li><a href="contact.html" class="<?php echo $__hmsActive === 'contact' ? 'active' : ''; ?>">Contact</a></li>
      </ul>
    </nav>

    <div class="hms-nav-actions">
      <a href="index.php#doctor-portal" class="hms-btn hms-btn-ghost hms-btn-sm" data-jump-portal="doctor">Doctor</a>
      <a href="index.php#admin-portal" class="hms-btn hms-btn-ghost hms-btn-sm" data-jump-portal="admin">Admin</a>
      <a href="index1.php" class="hms-btn hms-btn-outline hms-btn-sm">Patient Login</a>
      <a href="index.php#patient-portal" class="hms-btn hms-btn-primary hms-btn-sm" data-jump-portal="patient">Register</a>
    </div>

    <button type="button" class="hms-menu-toggle" data-hms-menu-toggle aria-label="Toggle navigation" aria-expanded="false">
      <i data-lucide="menu"></i>
    </button>
  </div>

  <div class="hms-mobile-menu" data-hms-mobile-menu>
    <a href="index.php">Home</a>
    <a href="services.html#about">About</a>
    <a href="services.html">Services</a>
    <a href="contact.html">Contact</a>
    <a href="index1.php">Patient Login</a>
    <a href="index.php#patient-portal" data-jump-portal="patient">Register as Patient</a>
    <a href="index.php#doctor-portal" data-jump-portal="doctor">Doctor Login</a>
    <a href="index.php#admin-portal" data-jump-portal="admin">Admin Login</a>
  </div>
</header>

