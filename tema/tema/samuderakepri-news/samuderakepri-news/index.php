<?php
/**
 * Template Fallback Utama (index.php)
 *
 * @package SamuderaKepri_News
 */

if ( is_front_page() || is_home() ) {
	get_template_part( 'front-page' );
	return;
}

get_header();
?>

<main id="primary-content" class="sk-home-wrapper sk-archive-layout">
	<div class="sk-content-with-sidebar">
		<div class="sk-content-col">
			<header class="sk-archive-header">
				<h1 class="sk-archive-title"><?php esc_html_e( 'Indeks Berita', 'samuderakepri-news' ); ?></h1>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="sk-grid sk-grid-3 sk-grid-archive">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content-card', null, array( 'variant' => 'medium', 'thumb' => 'sk-archive-thumb' ) );
					endwhile;
					?>
				</div>
				<nav class="sk-pagination" aria-label="<?php esc_attr_e( 'Navigasi Halaman', 'samuderakepri-news' ); ?>">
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
				<p class="sk-no-posts"><?php esc_html_e( 'Artikel tidak ditemukan.', 'samuderakepri-news' ); ?></p>
			<?php endif; ?>
		</div>

		<aside class="sk-sidebar-col" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar Berita', 'samuderakepri-news' ); ?>">
			<?php
			if ( is_active_sidebar( 'sidebar-right' ) ) {
				dynamic_sidebar( 'sidebar-right' );
			}
			?>
		</aside>
	</div>
</main>

<?php
get_footer();
