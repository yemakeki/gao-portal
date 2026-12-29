/* Small enhancements only. The page works without JavaScript. */
(function () {
  // Mobile menu open / close.
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.getElementById('site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
    nav.addEventListener('click', function (event) {
      if (event.target.closest('a')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Open menu');
      }
    });
  }

  // Frame cards with a description flip on tap or keyboard (hover is handled in CSS).
  document.querySelectorAll('.frame-card[role="button"]').forEach(function (card) {
    var name = card.getAttribute('aria-label') || 'Card';
    function flip() {
      var flipped = card.classList.toggle('is-flipped');
      card.setAttribute('aria-pressed', String(flipped));
      card.setAttribute('aria-label', flipped
        ? name.replace(/ — tap to .+$/, '') + ' — tap to show the portrait'
        : name.replace(/ — tap to .+$/, '') + ' — tap to show the role description');
    }
    card.addEventListener('click', flip);
    card.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        flip();
      }
    });
  });

  // Expand or collapse the other church board members.
  var boardToggle = document.getElementById('board-toggle');
  var boardExtra = document.getElementById('other-members');
  if (boardToggle && boardExtra) {
    var openLabel = boardToggle.getAttribute('data-label-open') || 'See other church board members:';
    var closeLabel = boardToggle.getAttribute('data-label-close') || 'Hide church board members';
    var labelNode = boardToggle.querySelector('.board-toggle-label');
    var closeTimer = null;

    boardToggle.addEventListener('click', function () {
      var willOpen = boardToggle.getAttribute('aria-expanded') !== 'true';
      boardToggle.setAttribute('aria-expanded', String(willOpen));
      if (labelNode) { labelNode.textContent = willOpen ? closeLabel : openLabel; }

      if (willOpen) {
        if (closeTimer) { clearTimeout(closeTimer); closeTimer = null; }
        boardExtra.hidden = false;
        requestAnimationFrame(function () {
          requestAnimationFrame(function () { boardExtra.classList.add('is-open'); });
        });
      } else {
        boardExtra.classList.remove('is-open');
        closeTimer = setTimeout(function () {
          if (boardToggle.getAttribute('aria-expanded') === 'false') { boardExtra.hidden = true; }
          closeTimer = null;
        }, 620);
      }
    });
  }

  // One press of the sun/moon button switches light and dark mode.
  var root = document.documentElement;
  var themeButton = document.getElementById('theme-toggle');
  function setTheme(theme) {
    root.setAttribute('data-theme', theme);
    if (themeButton) {
      var label = theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
      themeButton.setAttribute('aria-label', label);
      themeButton.setAttribute('title', label);
      themeButton.setAttribute('aria-pressed', String(theme === 'dark'));
    }
    try { localStorage.setItem('gao-theme', theme); } catch (e) {}
  }
  if (themeButton) {
    setTheme(root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light');
    themeButton.addEventListener('click', function () {
      setTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
    });
  }
})();
