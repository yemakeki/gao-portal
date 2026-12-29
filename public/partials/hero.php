<?php // Full-bleed hero image first, with the display heading overlapping it. ?>
<section class="hero" aria-labelledby="hero-title">
  <img class="hero-image" src="assets/images/GRADIENT - TRANS.png" alt="" aria-hidden="true" fetchpriority="high">
  <div class="container">
    <p class="eyebrow eyebrow-light"><?= e($site['hero']['eyebrow'] ?? '') ?></p>
    <h1 id="hero-title"><?= e($site['hero']['title'] ?? '') ?></h1>

    <div class="hero-lower">
      <p class="hero-subtitle"><?= e($site['hero']['subtitle'] ?? '') ?></p>
      <div class="hero-actions-col">
        <div class="hero-actions">
          <a class="editorial-link editorial-link-light" href="<?= e($site['hero']['visit_target'] ?? '#visit') ?>"><?= e($site['hero']['visit_label'] ?? 'Plan your visit') ?> <span aria-hidden="true">→</span></a>
          <a class="editorial-link editorial-link-light" href="<?= e($site['hero']['watch_target'] ?? '#watch') ?>"><?= e($site['hero']['watch_label'] ?? 'Watch online') ?> <span aria-hidden="true">→</span></a>
        </div>
        <p class="hero-note"><span class="dot" aria-hidden="true"></span><?= e($site['hero']['next_service'] ?? '') ?></p>
      </div>
    </div>
  </div>
</section>
