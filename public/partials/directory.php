<?php // 12 pastoral staff frames: photo only on front, role description on flip, name + title below. ?>
<section class="section section-page" id="ministries" aria-labelledby="directory-title">
  <div class="container">
    <div class="section-top">
      <p class="eyebrow">03 / Our people</p>
      <h2 id="directory-title">Pastoral Staff</h2>
      <p class="body-copy">The people who shepherd, teach, and care for our church family.</p>
    </div>

    <div class="frame-grid">
      <?php foreach ($people['pastors'] ?? [] as $i => $person): ?>
        <?php
        $name    = trim((string) ($person['name'] ?? ''));
        $initial = mb_strtoupper(mb_substr(trim(preg_replace('/[^A-Za-z]/', '', $name)), 0, 1));
        if ($initial === '') {
            $initial = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
        }
        $photo = safe_asset_path($person['image'] ?? '');
        ?>
        <article class="staff-member">
          <div class="frame-card" tabindex="0" role="button" aria-pressed="false" aria-label="<?= e($name) ?> — tap or hover to read the role description">
            <div class="frame-inner">
              <div class="frame-face frame-front">
                <?php if ($photo): ?>
                  <img src="<?= e($photo) ?>" alt="Portrait of <?= e($name) ?>" loading="lazy">
                <?php else: ?>
                  <span class="frame-initial" aria-hidden="true"><?= e($initial) ?></span>
                <?php endif; ?>
              </div>
              <div class="frame-face frame-back">
                <p class="frame-description"><?= e($person['description'] ?? '') ?></p>
              </div>
            </div>
          </div>
          <div class="staff-caption">
            <h3 class="staff-name"><?= e($name) ?></h3>
            <p class="staff-title"><?= e($person['role'] ?? '') ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($board_url = safe_url($people['board_url'] ?? '')): ?>
      <p class="board-more"><a class="editorial-link" href="<?= $board_url ?>">Church board members <span aria-hidden="true">→</span></a></p>
    <?php endif; ?>
  </div>
</section>
