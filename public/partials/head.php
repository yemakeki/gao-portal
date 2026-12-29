<?php // Page head: local Montserrat font and stylesheet. ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($config['site_name']) ?> — <?= e($config['tagline']) ?></title>
  <meta name="description" content="<?= e($config['site_name'] . ' — ' . $config['tagline'] . ' ' . $config['service_summary']) ?>">
  <?php // Apply the saved light/dark choice before the page paints. ?>
  <script>
    (function () {
      var theme = null;
      try { theme = localStorage.getItem('gao-theme'); } catch (e) {}
      if (theme === 'dark' || theme === 'light') {
        document.documentElement.setAttribute('data-theme', theme);
      }
    })();
  </script>
  <link rel="preload" href="assets/fonts/montserrat-400-700.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="assets/images/GRADIENT - TRANS.png" as="image" fetchpriority="high">
  <link rel="stylesheet" href="assets/fonts/fonts.css">
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="assets/js/main.js" defer></script>
</head>
<body>
