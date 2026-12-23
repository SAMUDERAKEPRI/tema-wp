<?php
/**
 * Template Arsip Kategori / Tag / Penulis (archive.php)
 *
 * @package SamuderaKepri_News
 */

get_header();
?>

<main id="primary-content" class="sk-home-wrapper sk-archive-layout">
	<div class="sk-content-with-sidebar">
		<div class="sk-content-col">
			<header class="sk-archive-header">
				<div class="sk-archive-kicker"><?php esc_html_e( 'ARSIP RUBRIK', 'samuderakepri-news' ); ?></div>
				<?php
				the_archive_title( '<h1 class="sk-archive-title">', '</h1>' );
				the_archive_description( '<div class="sk-archive-desc">', '</div>' );
				?>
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

				<nav class="sk-pagination" aria-label="<?php esc_attr_e( 'Navigasi Halaman Arsip', 'samuderakepri-news' ); ?>">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'prev_text' => '&laquo; ' . esc_html__( 'Sebelumnya', 'samuderakepri-news' ),
								'next_text' => esc_html__( 'Berikutnya', 'samuderakepri-news' ) . ' &raquo;',
								'mid_size'  => 2,
							)
						)
					);
					?>
				</nav>
			<?php else : ?>
				<div class="sk-empty-state">
					<h2><?php esc_html_e( 'Belum Ada Artikel pada Rubrik Ini', 'samuderakepri-news' ); ?></h2>
					<p><?php esc_html_e( 'Silakan telusuri rubrik lainnya atau gunakan kolom pencarian di bagian atas.', 'samuderakepri-news' ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<aside class="sk-sidebar-col" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar Arsip', 'samuderakepri-news' ); ?>">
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
