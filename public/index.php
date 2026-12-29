<?php
// Single-page site: loads content from data/ and renders the sections in order.
declare(strict_types=1);

$root   = dirname(__DIR__);
$config = require $root . '/config.php';
require $root . '/lib/helpers.php';

$site     = load_data('site');
$services = load_data('services');
$streams  = load_data('livestreams');
$people   = load_data('directory');

require __DIR__ . '/partials/head.php';
?>
<a class="skip-link" href="#main">Skip to content</a>
<?php require __DIR__ . '/partials/header.php'; ?>
<main id="main">
    <?php
    require __DIR__ . '/partials/hero.php';
    require __DIR__ . '/partials/schedule.php';
    require __DIR__ . '/partials/mission_vision.php';
    require __DIR__ . '/partials/directory.php';
    require __DIR__ . '/partials/livestreams.php';
    ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
