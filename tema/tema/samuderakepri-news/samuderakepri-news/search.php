<?php
/**
 * Template Hasil Pencarian (search.php)
 *
 * @package SamuderaKepri_News
 */

get_header();
?>

<main id="primary-content" class="sk-home-wrapper sk-archive-layout">
	<header class="sk-archive-header">
		<div class="sk-archive-kicker"><?php esc_html_e( 'HASIL PENCARIAN', 'samuderakepri-news' ); ?></div>
		<h1 class="sk-archive-title">
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Menampilkan hasil untuk: "%s"', 'samuderakepri-news' ), esc_html( get_search_query() ) );
			?>
		</h1>
		<form role="search" method="get" class="sk-inline-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="sk-page-search-input" class="sk-sr-only"><?php esc_html_e( 'Kata kunci berita', 'samuderakepri-news' ); ?></label>
			<input type="search" id="sk-page-search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Cari berita atau topik investigasi...', 'samuderakepri-news' ); ?>" />
			<button type="submit"><?php esc_html_e( 'Cari Berita', 'samuderakepri-news' ); ?></button>
		</form>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="sk-grid sk-grid-3">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content-card', null, array( 'variant' => 'medium', 'thumb' => 'sk-archive-thumb' ) );
			endwhile;
			?>
		</div>
		<nav class="sk-pagination" aria-label="<?php esc_attr_e( 'Navigasi Hasil Pencarian', 'samuderakepri-news' ); ?>">
			<?php
			echo wp_kses_post(
				paginate_links(
					array(
						'prev_text' => '&laquo; ' . esc_html__( 'Sebelumnya', 'samuderakepri-news' ),
						'next_text' => esc_html__( 'Berikutnya', 'samuderakepri-news' ) . ' &raquo;',
					)
				)
			);
			?>
		</nav>
	<?php else : ?>
		<div class="sk-empty-state">
			<h2><?php esc_html_e( 'Tidak Ditemukan Berita yang Cocok', 'samuderakepri-news' ); ?></h2>
			<p><?php esc_html_e( 'Coba gunakan kata kunci yang lebih singkat atau periksa ejaan Anda.', 'samuderakepri-news' ); ?></p>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();
