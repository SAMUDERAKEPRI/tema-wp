<?php
/**
 * Header Tema SamuderaKepri News
 * Kompatibel dengan SK Header Manager v1.4.2, MetaProtector, Social Meta, dan Schema Data.
 *
 * @package SamuderaKepri_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sk_opts = sk_news_get_options();
$tv_url  = ! empty( $sk_opts['tv_banner_url'] ) ? $sk_opts['tv_banner_url'] : 'https://samuderakepri.net';
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script>
		(function() {
			try {
				if (localStorage.getItem('sk_theme_mode') === 'dark') {
					document.documentElement.classList.add('sk-dark');
				}
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( is_singular( 'post' ) ) : ?>
<div class="sk-reading-progress" id="sk-reading-progress" aria-hidden="true"></div>
<?php endif; ?>

<a class="sk-sr-only sk-skip-link" href="#primary-content"><?php esc_html_e( 'Langsung ke konten utama', 'samuderakepri-news' ); ?></a>

<header class="site-header" id="masthead">
	<!-- Top Utility Bar -->
	<div class="header-top-bar">
		<div class="header-top-bar-inner">
			<div class="header-date">
				<span><?php echo esc_html( sk_news_indonesian_date() ); ?></span>
			</div>
			<div class="header-utility-links">
				<a href="<?php echo esc_url( $tv_url ); ?>" target="_blank" rel="noopener noreferrer" class="sk-utility-tv">SAMUDERA TV</a>
				<span class="sk-sep" aria-hidden="true">·</span>
				<a href="<?php echo esc_url( home_url( '/redaksi/' ) ); ?>"><?php esc_html_e( 'Redaksi', 'samuderakepri-news' ); ?></a>
				<span class="sk-sep" aria-hidden="true">·</span>
				<a href="<?php echo esc_url( 'https://transparansi.samuderakepri.co.id/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Transparansi', 'samuderakepri-news' ); ?></a>
				<button type="button" class="sk-mode-toggle" id="sk-dark-toggle" aria-label="<?php esc_attr_e( 'Ubah mode terang atau gelap', 'samuderakepri-news' ); ?>" aria-pressed="false">
					<span class="sk-mode-icon" aria-hidden="true">◐</span>
					<span class="sk-mode-label"><?php esc_html_e( 'Mode Gelap', 'samuderakepri-news' ); ?></span>
				</button>
			</div>
		</div>
	</div>

	<!-- Main Brand & Banner Header -->
	<div class="header-top">
		<div class="header-nav-left">
			<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="sk-mobile-drawer">
				<span class="sk-hamburger" aria-hidden="true"><span></span><span></span><span></span></span>
			</button>
			<div class="site-logo">
				<?php if ( has_action( 'sk_header_logo' ) ) : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
						<?php do_action( 'sk_header_logo' ); ?>
					</a>
				<?php elseif ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link sk-wordmark" rel="home">
						<span class="sk-wordmark-main">SAMUDERA<span class="sk-wordmark-red">KEPRI</span></span>
						<span class="sk-wordmark-sub">Portal Berita &amp; Investigasi</span>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="header-banner-box">
			<?php if ( has_action( 'sk_header_banner' ) ) : ?>
				<?php do_action( 'sk_header_banner' ); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( $tv_url ); ?>" target="_blank" rel="noopener noreferrer" class="sk-tv-promo-fallback">
					<span class="sk-tv-tag">LIVE NETWORK</span>
					<span>Tonton Liputan Eksklusif di <strong>Samudera TV</strong> &rarr;</span>
				</a>
			<?php endif; ?>
		</div>

		<div class="header-actions">
			<form role="search" method="get" class="header-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="sk-header-search" class="sk-sr-only"><?php esc_html_e( 'Cari Berita', 'samuderakepri-news' ); ?></label>
				<input type="search" id="sk-header-search" placeholder="<?php esc_attr_e( 'Cari berita...', 'samuderakepri-news' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
				<button type="submit" aria-label="<?php esc_attr_e( 'Cari', 'samuderakepri-news' ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
				</button>
			</form>
		</div>
	</div>

	<!-- Sticky Category Navigation -->
	<div class="header-bottom-nav" id="sk-sticky-nav">
		<div class="category-nav-wrapper">
			<nav class="category-bar" aria-label="<?php esc_attr_e( 'Kategori Berita Utama', 'samuderakepri-news' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Beranda', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/investigasi/' ) ); ?>"<?php echo is_category( 'investigasi' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Investigasi', 'samuderakepri-news' ); ?> <span class="badge-new">Baru</span></a>
				<a href="<?php echo esc_url( home_url( '/category/investigasi/gelar-fakta/' ) ); ?>"<?php echo is_category( 'gelar-fakta' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Gelar Fakta', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/kabar-terkini/' ) ); ?>"<?php echo is_category( 'kabar-terkini' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Kabar Kepri', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/nasional/' ) ); ?>"<?php echo is_category( 'nasional' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Nasional', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/hukum-kriminal/' ) ); ?>"<?php echo is_category( 'hukum-kriminal' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Hukum &amp; Kriminal', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/ekonomi-maritim/' ) ); ?>"<?php echo is_category( 'ekonomi-maritim' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Ekonomi Maritim', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/opini/' ) ); ?>"<?php echo is_category( 'opini' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Opini', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/batam/' ) ); ?>"<?php echo is_category( 'batam' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Batam', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/tanjungpinang/' ) ); ?>"<?php echo is_category( 'tanjungpinang' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Tanjungpinang', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/anambas/' ) ); ?>"<?php echo is_category( 'anambas' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Anambas', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/karimun/' ) ); ?>"<?php echo is_category( 'karimun' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Karimun', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/bintan/' ) ); ?>"<?php echo is_category( 'bintan' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Bintan', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/natuna/' ) ); ?>"<?php echo is_category( 'natuna' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Natuna', 'samuderakepri-news' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/category/lingga/' ) ); ?>"<?php echo is_category( 'lingga' ) ? ' class="is-active"' : ''; ?>><?php esc_html_e( 'Lingga', 'samuderakepri-news' ); ?></a>
			</nav>
		</div>
	</div>
</header>

<!-- Mobile Slide-Out Drawer -->
<div class="sk-drawer-backdrop" id="sk-drawer-backdrop" hidden></div>
<aside class="sk-mobile-drawer" id="sk-mobile-drawer" aria-hidden="true" aria-label="<?php esc_attr_e( 'Navigasi Mobile', 'samuderakepri-news' ); ?>">
	<div class="sk-drawer-head">
		<span class="sk-drawer-brand">SAMUDERA<span class="sk-wordmark-red">KEPRI</span></span>
		<button type="button" class="sk-drawer-close" id="sk-drawer-close" aria-label="<?php esc_attr_e( 'Tutup Menu', 'samuderakepri-news' ); ?>">&times;</button>
	</div>
	<div class="sk-drawer-body">
		<form role="search" method="get" class="sk-drawer-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="sk-drawer-search-input" class="sk-sr-only"><?php esc_html_e( 'Cari Berita', 'samuderakepri-news' ); ?></label>
			<input type="search" id="sk-drawer-search-input" placeholder="<?php esc_attr_e( 'Cari berita investigasi, Kepri...', 'samuderakepri-news' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
			<button type="submit"><?php esc_html_e( 'Cari', 'samuderakepri-news' ); ?></button>
		</form>

		<div class="sk-drawer-section-title"><?php esc_html_e( 'Rubrik Utama', 'samuderakepri-news' ); ?></div>
		<nav class="sk-drawer-nav" aria-label="<?php esc_attr_e( 'Kategori Mobile', 'samuderakepri-news' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'samuderakepri-news' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/category/investigasi/' ) ); ?>"><?php esc_html_e( 'Investigasi', 'samuderakepri-news' ); ?> <span class="badge-new">Baru</span></a>
			<a href="<?php echo esc_url( home_url( '/category/investigasi/gelar-fakta/' ) ); ?>"><?php esc_html_e( 'Gelar Fakta', 'samuderakepri-news' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/category/kabar-terkini/' ) ); ?>"><?php esc_html_e( 'Kabar Kepri', 'samuderakepri-news' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/category/nasional/' ) ); ?>"><?php esc_html_e( 'Nasional', 'samuderakepri-news' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/category/hukum-kriminal/' ) ); ?>"><?php esc_html_e( 'Hukum &amp; Kriminal', 'samuderakepri-news' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/category/ekonomi-maritim/' ) ); ?>"><?php esc_html_e( 'Ekonomi Maritim', 'samuderakepri-news' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/category/opini/' ) ); ?>"><?php esc_html_e( 'Opini', 'samuderakepri-news' ); ?></a>
		</nav>

		<div class="sk-drawer-section-title"><?php esc_html_e( 'Ekosistem Media', 'samuderakepri-news' ); ?></div>
		<div class="sk-drawer-ecosystem">
			<a href="<?php echo esc_url( $tv_url ); ?>" target="_blank" rel="noopener noreferrer">Samudera TV</a>
			<a href="<?php echo esc_url( 'https://transparansi.samuderakepri.co.id/' ); ?>" target="_blank" rel="noopener noreferrer">Portal Transparansi</a>
			<a href="<?php echo esc_url( home_url( '/redaksi/' ) ); ?>">Susunan Redaksi</a>
			<a href="<?php echo esc_url( home_url( '/download_app/' ) ); ?>">Aplikasi Android</a>
		</div>
	</div>
</aside>

<div class="sk-main-container">
