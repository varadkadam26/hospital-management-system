<?php
session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

$pageTitle = 'Signed Out — Global Hospitals';
require __DIR__ . '/include/layout_head.php';
?>
<main class="hms-centered-page">
  <div class="hms-status-card">
    <span class="hms-status-icon success"><i data-lucide="check-circle-2"></i></span>
    <h1 style="font-size:22px;margin-bottom:8px;">You have signed out</h1>
    <p style="margin-bottom:24px;">Your session has been securely ended. Return to the homepage to sign in again.</p>
    <a href="index.php" class="hms-btn hms-btn-primary hms-btn-block">Back to Homepage</a>
  </div>
</main>
<?php require __DIR__ . '/include/layout_footer.php'; ?>
