<?php // Full-bleed teal band for livestreams and past recordings. ?>
<section class="section section-dark section-teal" id="watch" aria-labelledby="watch-title">
  <div class="container editorial-split">
    <div class="col-lead">
      <p class="eyebrow eyebrow-light">04 / Online worship</p>
      <h2 id="watch-title">Worship from<br>wherever you are</h2>
    </div>

    <div class="col-offset">
      <p class="body-copy body-light"><?= e($streams['note'] ?? '') ?></p>
      <p class="watch-schedule"><?= e($streams['schedule_line'] ?? '') ?></p>

      <?php if ($live = safe_url($streams['live_url'] ?? '')): ?>
        <a class="editorial-link editorial-link-light" href="<?= $live ?>" target="_blank" rel="noopener">Watch live <span aria-hidden="true">→</span></a>
      <?php else: ?>
        <p class="body-light">Our livestream link will appear here once it is ready.</p>
        <a class="editorial-link editorial-link-light" href="https://www.facebook.com/gao.sda.org" target="_blank" rel="noopener">Ask for the link <span aria-hidden="true">→</span></a>
      <?php endif; ?>

      <?php if (!empty($streams['recent'])): ?>
        <div class="recent-block">
          <p class="eyebrow eyebrow-light">Past services</p>
          <div class="rows">
            <?php foreach ($streams['recent'] as $item): ?>
              <article class="row recent-row">
                <p class="meta meta-light"><?= e($item['date'] ?? '') ?></p>
                <div>
                  <h3><?= e($item['title'] ?? '') ?></h3>
                  <?php if ($url = safe_url($item['url'] ?? '')): ?>
                    <a class="editorial-link editorial-link-light" href="<?= $url ?>" target="_blank" rel="noopener">Watch recording <span aria-hidden="true">→</span></a>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
