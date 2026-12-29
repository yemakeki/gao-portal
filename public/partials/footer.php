<?php // Footer: address, contact, service times, and office hours. ?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <p class="footer-brand"><?= e($config['site_name']) ?></p>
      <p class="footer-tagline"><?= e($config['tagline']) ?></p>
      <?php if (!empty($config['social'])): ?>
        <div class="social-links">
          <?php foreach ($config['social'] as $label => $url): ?>
            <?php if ($href = safe_url($url)): ?>
              <a href="<?= $href ?>" target="_blank" rel="noopener"><?= e($label) ?></a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div>
      <h2 class="footer-heading">Visit us</h2>
      <p><?= e($config['address']) ?></p>
      <p><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $config['phone'])) ?>"><?= e($config['phone']) ?></a></p>
      <p><a href="<?= e(mailto_link($config['email'])) ?>"><?= e($config['email']) ?></a></p>
    </div>

    <div>
      <h2 class="footer-heading">Worship times</h2>
      <ul class="footer-times">
        <?php foreach ($services as $service): ?>
          <li><span><?= e($service['day'] ?? '') ?></span> <strong><?= e($service['time'] ?? '') ?></strong></li>
        <?php endforeach; ?>
      </ul>
      <p class="footer-hours">Office hours: <?= e($config['office_hours']) ?></p>
    </div>
  </div>

  <div class="container footer-bottom">
    <p>© <?= date('Y') ?> <?= e($config['site_name']) ?>. All are welcome.</p>
    <p><a href="#top">Back to top</a></p>
  </div>
</footer>
</body>
</html>
