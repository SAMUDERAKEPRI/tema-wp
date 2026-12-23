<?php
/**
 * Template Halaman Tidak Ditemukan (404.php)
 *
 * @package SamuderaKepri_News
 */

get_header();
?>

<main id="primary-content" class="sk-home-wrapper sk-404-wrapper">
	<section class="sk-404-box">
		<div class="sk-404-code">404</div>
		<h1 class="sk-404-title"><?php esc_html_e( 'Halaman atau Berita Tidak Ditemukan', 'samuderakepri-news' ); ?></h1>
		<p class="sk-404-desc">
			<?php esc_html_e( 'Tautan yang Anda tuju mungkin telah dipindahkan, dihapus, atau alamat URL tidak sesuai. Gunakan pencarian di bawah atau kembali ke beranda.', 'samuderakepri-news' ); ?>
		</p>
		<form role="search" method="get" class="sk-inline-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="sk-404-search" class="sk-sr-only"><?php esc_html_e( 'Cari berita', 'samuderakepri-news' ); ?></label>
			<input type="search" id="sk-404-search" name="s" placeholder="<?php esc_attr_e( 'Cari berita di SamuderaKepri...', 'samuderakepri-news' ); ?>" />
			<button type="submit"><?php esc_html_e( 'Cari', 'samuderakepri-news' ); ?></button>
		</form>
		<div class="sk-404-actions">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sk-btn-primary"><?php esc_html_e( 'Kembali ke Beranda', 'samuderakepri-news' ); ?></a>
		</div>
	</section>
</main>

<?php
get_footer();
