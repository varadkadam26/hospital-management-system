<?php
/**
 * Shared HTML <head> — Global Hospitals Editorial Design System
 * Fonts: Manrope (headings) + Inter (body)
 * Includes automatic filemtime() cache-busting so Hostinger 7-day CDN/browser
 * caches never serve stale CSS after updates.
 */
$__hmsTitle = isset($pageTitle) ? (string)$pageTitle : 'Global Hospitals — Healthcare, thoughtfully connected.';
$__hmsDash  = !empty($isDashboard);
$__hmsChart = !empty($useCharts);
$__hmsRoot  = dirname(__DIR__);
$__hmsCssVer = static function (string $rel) use ($__hmsRoot): string {
    $full = $__hmsRoot . '/' . $rel;
    return is_file($full) ? (string)filemtime($full) : '1';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#102A35">
  <title><?php echo htmlspecialchars($__hmsTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="shortcut icon" type="image/png" href="images/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@1&family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/main.css?v=<?php echo $__hmsCssVer('assets/css/main.css'); ?>">
<?php if ($__hmsDash): ?>
  <link rel="stylesheet" href="assets/css/dashboard.css?v=<?php echo $__hmsCssVer('assets/css/dashboard.css'); ?>">
<?php endif; ?>
  <link rel="stylesheet" href="assets/css/responsive.css?v=<?php echo $__hmsCssVer('assets/css/responsive.css'); ?>">
  <script>document.documentElement.classList.add('hms-js');</script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js" defer></script>
<?php if ($__hmsChart): ?>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js" defer></script>
<?php endif; ?>
</head>
<body>
