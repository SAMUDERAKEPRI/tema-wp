/**
 * SamuderaKepri News — Interaksi Tema (Dark Mode, Drawer Mobile, Reading Progress, Reader Toolbar, Back to Top)
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var darkToggle = document.getElementById('sk-dark-toggle');

  function syncDarkButton() {
    if (!darkToggle) return;
    var isDark = root.classList.contains('sk-dark');
    darkToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    var label = darkToggle.querySelector('.sk-mode-label');
    if (label) {
      label.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
    }
  }

  syncDarkButton();

  if (darkToggle) {
    darkToggle.addEventListener('click', function () {
      root.classList.toggle('sk-dark');
      try {
        localStorage.setItem('sk_theme_mode', root.classList.contains('sk-dark') ? 'dark' : 'light');
      } catch (e) {}
      syncDarkButton();
    });
  }

  // Slide-Out Mobile Drawer
  var toggleBtn = document.querySelector('.menu-toggle');
  var drawer = document.getElementById('sk-mobile-drawer');
  var backdrop = document.getElementById('sk-drawer-backdrop');
  var closeBtn = document.getElementById('sk-drawer-close');

  function openDrawer() {
    if (!drawer || !backdrop) return;
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    backdrop.hidden = false;
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
  }

  function closeDrawer() {
    if (!drawer || !backdrop) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    backdrop.hidden = true;
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
  }

  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      if (drawer && drawer.classList.contains('is-open')) {
        closeDrawer();
      } else {
        openDrawer();
      }
    });
  }

  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (backdrop) backdrop.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeDrawer();
  });

  // Reading Progress Bar & Back to Top
  var progressBar = document.getElementById('sk-reading-progress');
  var bttBtn = document.getElementById('sk-btt-btn');
  var ticking = false;

  function onScroll() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () {
      var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
      if (progressBar) {
        var docHeight = document.documentElement.scrollHeight - window.innerHeight;
        var pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
        progressBar.style.width = pct.toFixed(1) + '%';
      }
      if (bttBtn) {
        if (scrollTop > 380) {
          bttBtn.classList.add('is-visible');
        } else {
          bttBtn.classList.remove('is-visible');
        }
      }
      ticking = false;
    });
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (bttBtn) {
    bttBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Reader Toolbar (A- / A+ & Serif/Sans)
  var articleBody = document.getElementById('sk-article-body');
  var fontDec = document.getElementById('sk-font-dec');
  var fontInc = document.getElementById('sk-font-inc');
  var fontFamilyToggle = document.getElementById('sk-font-family-toggle');
  var currentFontSize = 17;

  if (articleBody) {
    try {
      var savedSize = parseInt(localStorage.getItem('sk_article_font_size') || '17', 10);
      if (savedSize >= 14 && savedSize <= 22) {
        currentFontSize = savedSize;
        articleBody.style.setProperty('--sk-article-size', currentFontSize + 'px');
      }
      if (localStorage.getItem('sk_article_font_family') === 'serif') {
        articleBody.classList.add('sk-serif-mode');
        if (fontFamilyToggle) {
          fontFamilyToggle.classList.add('is-active');
          fontFamilyToggle.textContent = 'Sans';
        }
      }
    } catch (e) {}

    if (fontDec) {
      fontDec.addEventListener('click', function () {
        currentFontSize = Math.max(14, currentFontSize - 1);
        articleBody.style.setProperty('--sk-article-size', currentFontSize + 'px');
        try { localStorage.setItem('sk_article_font_size', String(currentFontSize)); } catch (e) {}
      });
    }

    if (fontInc) {
      fontInc.addEventListener('click', function () {
        currentFontSize = Math.min(22, currentFontSize + 1);
        articleBody.style.setProperty('--sk-article-size', currentFontSize + 'px');
        try { localStorage.setItem('sk_article_font_size', String(currentFontSize)); } catch (e) {}
      });
    }

    if (fontFamilyToggle) {
      fontFamilyToggle.addEventListener('click', function () {
        var isSerif = articleBody.classList.toggle('sk-serif-mode');
        fontFamilyToggle.classList.toggle('is-active', isSerif);
        fontFamilyToggle.textContent = isSerif ? 'Sans' : 'Serif';
        try { localStorage.setItem('sk_article_font_family', isSerif ? 'serif' : 'sans'); } catch (e) {}
      });
    }
  }
})();
