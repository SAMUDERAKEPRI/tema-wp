<?php

/**
 * Popup Banner SMessaging
 */
add_action( 'wp_footer', function () {
    ?>
    <style>
      #sk-sm-popup {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(5, 8, 17, 0.72);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        opacity: 0;
        transition: opacity 0.25s ease;
      }
      #sk-sm-popup.is-open {
        display: flex;
        opacity: 1;
      }
      .sk-sm-modal {
        position: relative;
        width: 100%;
        max-width: 720px;
        border-radius: 16px;
        overflow: hidden;
        background: #071936;
        border: 1px solid rgba(56, 189, 248, 0.35);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
        font-family: system-ui, -apple-system, sans-serif;
      }
      .sk-sm-close {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 2;
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        background: rgba(5, 8, 17, 0.78);
        color: #ffffff;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .sk-sm-close:hover {
        background: #ef4444;
      }
      .sk-sm-img {
        width: 100%;
        height: auto;
        aspect-ratio: 21 / 9;
        object-fit: cover;
        display: block;
      }
      .sk-sm-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 16px;
        background: #061328;
        color: #e2e8f0;
      }
      .sk-sm-note {
        margin: 0;
        font-size: 13px;
        line-height: 1.4;
      }
      .sk-sm-btns {
        display: flex;
        gap: 8px;
        flex-shrink: 0;
      }
      .sk-sm-btn-main {
        padding: 8px 16px;
        border-radius: 999px;
        background: #38bdf8;
        color: #06182d !important;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
      }
      .sk-sm-btn-alt {
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
      }
      @media (max-width: 640px) {
        .sk-sm-bar {
          flex-direction: column;
          align-items: stretch;
          text-align: center;
        }
        .sk-sm-btns {
          width: 100%;
        }
        .sk-sm-btn-main,
        .sk-sm-btn-alt {
          flex: 1;
          text-align: center;
        }
      }
    </style>

    <div id="sk-sm-popup" role="dialog" aria-modal="true" aria-label="Promosi Aplikasi SMessaging">
      <div class="sk-sm-modal">
        <button type="button" id="sk-sm-close-btn" class="sk-sm-close" aria-label="Tutup banner promosi">&times;</button>
        <a href="https://smessaging.web.id/" target="_blank" rel="noopener noreferrer" class="sk-sm-track">
          <img
            src="https://www.samuderakepri.co.id/wp-content/uploads/2026/12/Banner-scaled.webp"
            alt="SMessaging Global Connection - Pesan Privat dan Video Call HD"
            class="sk-sm-img"
            loading="lazy"
            decoding="async"
          />
        </a>
        <div class="sk-sm-bar">
          <p class="sk-sm-note">Terhubung lebih cepat dengan <strong>SMessaging</strong> — Pesan Privat &amp; Video Call HD.</p>
          <div class="sk-sm-btns">
            <a href="https://smessaging.web.id/" target="_blank" rel="noopener noreferrer" class="sk-sm-btn-main sk-sm-track">Unduh APK</a>
            <a href="https://app.smessaging.web.id/" target="_blank" rel="noopener noreferrer" class="sk-sm-btn-alt sk-sm-track">Buka Web</a>
          </div>
        </div>
      </div>
    </div>

    <script>
    (function () {
      var STORAGE_KEY = 'sk_sm_popup_closed_until';
      var COOLDOWN_MS = 24 * 60 * 60 * 1000; // Muncul lagi setelah 24 jam
      var DELAY_MS = 3000; // Muncul 3 detik setelah halaman terbuka

      var popup = document.getElementById('sk-sm-popup');
      var closeBtn = document.getElementById('sk-sm-close-btn');
      if (!popup || !closeBtn) return;

      try {
        var until = parseInt(localStorage.getItem(STORAGE_KEY) || '0', 10);
        if (until > Date.now()) return;
      } catch (e) {}

      function closePopup() {
        popup.classList.remove('is-open');
        try {
          localStorage.setItem(STORAGE_KEY, String(Date.now() + COOLDOWN_MS));
        } catch (e) {}
      }

      closeBtn.addEventListener('click', closePopup);
      popup.addEventListener('click', function (e) {
        if (e.target === popup) closePopup();
      });
      popup.querySelectorAll('.sk-sm-track').forEach(function (el) {
        el.addEventListener('click', closePopup);
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && popup.classList.contains('is-open')) closePopup();
      });

      setTimeout(function () {
        popup.classList.add('is-open');
      }, DELAY_MS);
    })();
    </script>
    <?php
}, 99 );
