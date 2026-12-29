<?php // Leadership frames: photo on front, optional role description on flip, name + role below. ?>
<?php
$render_cards = function (array $members): void {
    foreach ($members as $i => $person) {
        $name    = trim((string) ($person['name'] ?? ''));
        $role    = trim((string) ($person['role'] ?? ''));
        $desc    = trim((string) ($person['description'] ?? ''));
        $initial = mb_strtoupper(mb_substr(trim(preg_replace('/[^A-Za-z]/', '', $name)), 0, 1));
        if ($initial === '') {
            $initial = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
        }
        $photo = safe_asset_path($person['image'] ?? '');
        ?>
        <article class="staff-member">
          <?php if ($desc !== ''): // Cards with a description flip on hover/tap. ?>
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
                  <p class="frame-description"><?= e($desc) ?></p>
                </div>
              </div>
            </div>
          <?php else: ?>
            <div class="frame-card">
              <div class="frame-inner">
                <div class="frame-face frame-front">
                  <?php if ($photo): ?>
                    <img src="<?= e($photo) ?>" alt="Portrait of <?= e($name) ?>" loading="lazy">
                  <?php else: ?>
                    <span class="frame-initial" aria-hidden="true"><?= e($initial) ?></span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endif; ?>
          <div class="staff-caption">
            <h3 class="staff-name"><?= e($name) ?></h3>
            <?php if ($role !== ''): ?>
              <p class="staff-title"><?= e($role) ?></p>
            <?php endif; ?>
          </div>
        </article>
        <?php
    }
};
?>
<section class="section section-page" id="ministries" aria-labelledby="directory-title">
  <div class="container">
    <div class="section-top">
      <p class="eyebrow">03 / Our people</p>
      <h2 id="directory-title">Pastoral Staff</h2>
      <p class="body-copy">The people who shepherd, teach, and care for our church family.</p>
    </div>

    <div class="frame-grid">
      <?php $render_cards($people['pastors'] ?? []); ?>
    </div>

    <?php
    $elders = $people['associate_elders'] ?? [];
    $board  = $people['board_members'] ?? [];
    ?>
    <?php if ($elders || $board): ?>
      <div class="board-toggle-row">
        <button class="editorial-link board-toggle" id="board-toggle" type="button"
                aria-expanded="false" aria-controls="other-members"
                data-label-open="See other church board members:"
                data-label-close="Hide church board members">
          <span class="board-toggle-label">See other church board members:</span>
          <span class="board-toggle-arrow" aria-hidden="true">↓</span>
        </button>
      </div>

      <div class="board-extra" id="other-members" hidden>
        <div class="board-extra-inner">
          <?php if ($elders): ?>
            <div class="board-group">
              <h3 class="board-group-title">Associate Elders</h3>
              <div class="frame-grid"><?php $render_cards($elders); ?></div>
            </div>
          <?php endif; ?>
          <?php if ($board): ?>
            <div class="board-group">
              <h3 class="board-group-title">Church Board Members</h3>
              <div class="frame-grid"><?php $render_cards($board); ?></div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
