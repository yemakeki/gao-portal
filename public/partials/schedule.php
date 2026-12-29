<?php // Service times as hairline-separated rows with large offset numerals. ?>
<section class="section section-page" id="visit" aria-labelledby="visit-title">
  <div class="container split">
    <div class="split-aside">
      <p class="eyebrow">03 / Plan your visit</p>
      <h2 id="visit-title">Worship<br>with us</h2>
      <p class="body-copy"><?= e($config['address']) ?> · <?= e($config['service_summary']) ?></p>
      <?php if ($directions = safe_url($config['directions_url'] ?? '')): ?>
        <a class="editorial-link" href="<?= $directions ?>" target="_blank" rel="noopener">Get directions <span aria-hidden="true">→</span></a>
      <?php endif; ?>
    </div>

    <div class="rows">
      <?php foreach ($services as $i => $service): ?>
        <article class="row time-row">
          <p class="row-index"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></p>
          <div>
            <p class="display-time"><?= e($service['time'] ?? '') ?></p>
            <p class="meta"><?= e($service['until'] ?? '') ?></p>
          </div>
          <div class="time-copy">
            <p class="meta"><?= e($service['day'] ?? '') ?></p>
            <h3><?= e($service['label'] ?? '') ?></h3>
            <p><?= e($service['details'] ?? '') ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
