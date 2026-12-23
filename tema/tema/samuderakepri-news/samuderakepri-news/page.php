<?php
/**
 * Template Halaman Statis (page.php)
 * Tipografi dokumen resmi yang lega (max-width: 78ch),
 * dan TIDAK menampilkan form komentar pada halaman korporasi.
 *
 * @package SamuderaKepri_News
 */

get_header();
?>

<main id="primary-content" class="sk-home-wrapper sk-page-wrapper">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<div class="sk-content-with-sidebar">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'sk-content-col sk-static-page' ); ?>>
				<header class="sk-page-header">
					<h1 class="sk-page-title"><?php the_title(); ?></h1>
				</header>

				<div class="sk-page-body">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="sk-page-links">' . esc_html__( 'Halaman:', 'samuderakepri-news' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<?php
				// Jangan tampilkan komentar di halaman korporasi/statis kecuali komentar dibuka secara eksplisit dan bukan halaman korporasi.
				if ( comments_open() && ! sk_news_is_corporate_page() ) {
					comments_template();
				}
				?>
			</article>

			<aside class="sk-sidebar-col" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar Halaman', 'samuderakepri-news' ); ?>">
				<?php
				$latest_side = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 5,
						'ignore_sticky_posts' => 1,
						'no_found_rows'       => true,
					)
				);
				if ( $latest_side->have_posts() ) :
					?>
					<section class="sk-sidebar-widget mag-sidebar-box">
						<h3 class="sk-widget-title mag-box-title"><?php esc_html_e( 'BERITA TERBARU', 'samuderakepri-news' ); ?></h3>
						<div class="sk-sidebar-posts">
							<?php
							while ( $latest_side->have_posts() ) :
								$latest_side->the_post();
								?>
								<article class="sk-sidebar-post-item">
									<a href="<?php the_permalink(); ?>" class="sk-sidebar-post-thumb" aria-label="<?php the_title_attribute(); ?>">
										<?php sk_news_post_thumbnail( 'sk-sidebar-thumb' ); ?>
									</a>
									<div class="sk-sidebar-post-info">
										<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
										<span class="sk-sidebar-post-date"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></span>
									</div>
								</article>
							<?php endwhile; ?>
						</div>
					</section>
					<?php
					wp_reset_postdata();
				endif;

				if ( is_active_sidebar( 'sidebar-right' ) ) {
					dynamic_sidebar( 'sidebar-right' );
				}
				?>
			</aside>
		</div>
	<?php endwhile; ?>
</main>

<?php
get_footer();
