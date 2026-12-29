<?php // Sticky navigation; each link jumps to a section on this page. ?>
<header class="site-header" id="top">
  <div class="container header-inner">
    <a class="brand" href="#top">
      <img class="brand-mark" src="assets/images/W.LOGO - TRANS.png" alt="" aria-hidden="true">
      <span class="brand-text">
        <strong><?= e($config['site_name']) ?></strong>
        <small><?= e($config['tagline']) ?></small>
      </span>
    </a>

    <nav class="site-nav" id="site-nav" aria-label="Main navigation">
      <a href="#about">About</a>
      <a href="#ministries">Ministries</a>
      <a href="#visit">Visit</a>
      <a href="#watch">Watch</a>
    </nav>

    <div class="header-actions">
      <?php // One button: moon shows in light mode, sun shows in dark mode. ?>
      <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
        <svg class="icon-moon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"></path>
        </svg>
        <svg class="icon-sun" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="4"></circle>
          <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path>
        </svg>
      </button>

      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
