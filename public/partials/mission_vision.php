<?php // Mission, vision, and scripture pull-quote in an offset editorial split. ?>
<section class="section section-band about-blobs" id="about" aria-labelledby="about-title">
  <?php // Three soft drifting color blobs behind the content. ?>
  <span class="about-blob about-blob-1" aria-hidden="true"></span>
  <span class="about-blob about-blob-2" aria-hidden="true"></span>
  <span class="about-blob about-blob-3" aria-hidden="true"></span>

  <div class="container editorial-split">
    <div class="col-lead">
      <p class="eyebrow">01 / Who we are</p>
      <h2 id="about-title">A place to<br>belong and grow</h2>
      <blockquote class="pull-quote">
        <p>“<?= e($site['scripture']['quote'] ?? '') ?>”</p>
        <footer>— <?= e($site['scripture']['reference'] ?? '') ?></footer>
      </blockquote>
    </div>

    <div class="col-offset">
      <div class="statement">
        <p class="meta">01 — <?= e($site['mission']['title'] ?? 'Our mission') ?></p>
        <p class="statement-body"><?= e($site['mission']['body'] ?? '') ?></p>
      </div>
      <div class="statement">
        <p class="meta">02 — <?= e($site['vision']['title'] ?? 'Our vision') ?></p>
        <p class="statement-body"><?= e($site['vision']['body'] ?? '') ?></p>
      </div>
    </div>
  </div>
</section>
