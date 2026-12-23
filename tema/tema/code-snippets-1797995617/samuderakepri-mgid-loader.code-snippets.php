<?php

/**
 * SamuderaKepri - MGID Loader
 */
// 1. Muat MGID hanya setelah interaksi pengguna (hemat CPU, TBT, & bebas error tracker saat initial load)
add_action( 'wp_footer', function() {
	?>
	<script data-no-optimize="1">
	(function() {
		var mgidLoaded = false;
		function loadMgid() {
			if (mgidLoaded) return;
			mgidLoaded = true;
			window._mgq = window._mgq || [];
			var s = document.createElement('script');
			s.async = true;
			s.src = 'https://jsc.mgid.com/site/810935.js';
			document.head.appendChild(s);
			setTimeout(function() {
				if (window._mgq) window._mgq.push(['_mgc.load']);
			}, 400);
		}
		['scroll', 'mousemove', 'touchstart', 'keydown'].forEach(function(evt) {
			window.addEventListener(evt, loadMgid, { once: true, passive: true });
		});
		setTimeout(loadMgid, 4500);
	})();
	</script>

	<!-- 2. Perbaiki Aksesibilitas & Agentic Browsing pada Mobile Drawer -->
	<script data-no-optimize="1">
	(function() {
		var drawer = document.getElementById('sk-mobile-drawer');
		if (!drawer) return;
		function syncInert() {
			if (drawer.getAttribute('aria-hidden') === 'true') {
				drawer.setAttribute('inert', '');
			} else {
				drawer.removeAttribute('inert');
			}
		}
		syncInert();
		new MutationObserver(syncInert).observe(drawer, { attributes: true, attributeFilter: ['aria-hidden'] });
	})();
	</script>
	<?php
}, 99 );
