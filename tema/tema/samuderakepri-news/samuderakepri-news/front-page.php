<?php
/**
 * Beranda Portal Berita SamuderaKepri News
 * Mempertahankan seluruh selector AdSense (.sk-breaking-bar, .sk-grid.sk-grid-2,
 * .sk-investigasi-section, .sk-grid.sk-grid-3, .sk-pagination) dan ukuran gambar LCP.
 *
 * @package SamuderaKepri_News
 */

get_header();

$sk_opts        = sk_news_get_options();
$paged          = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
$spotlight_raw  = ! empty( $sk_opts['spotlight_cats'] ) ? $sk_opts['spotlight_cats'] : 'investigasi, gelar-fakta';
$spotlight_arr  = array_filter( array_map( 'trim', explode( ',', $spotlight_raw ) ) );
$spotlight_slug = ! empty( $spotlight_arr ) ? $spotlight_arr : array( 'investigasi', 'gelar-fakta' );
?>

<main id="primary-content" class="sk-home-wrapper">
	<h1 class="sk-sr-only"><?php bloginfo( 'name' ); ?> - <?php bloginfo( 'description' ); ?></h1>

	<?php
	// 1. Breaking News Ticker (.sk-breaking-bar)
	$breaking_q = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 8,
			'ignore_sticky_posts' => 1,
			'no_found_rows'       => true,
		)
	);
	if ( $breaking_q->have_posts() ) :
		?>
		<div class="sk-breaking-bar" role="region" aria-label="<?php esc_attr_e( 'Berita Terkini', 'samuderakepri-news' ); ?>">
			<div class="sk-breaking-label"><?php esc_html_e( 'BREAKING', 'samuderakepri-news' ); ?></div>
			<div class="sk-breaking-ticker">
				<div class="sk-breaking-track">
					<?php
					$ticker_items = array();
					while ( $breaking_q->have_posts() ) :
						$breaking_q->the_post();
						$ticker_items[] = sprintf(
							'<a href="%s" class="sk-breaking-item">%s</a>',
							esc_url( get_permalink() ),
							esc_html( get_the_title() )
						);
					endwhile;
					$ticker_html = implode( '<span class="sk-breaking-sep" aria-hidden="true">&bull;</span>', $ticker_items );
					echo $ticker_html . '<span class="sk-breaking-sep" aria-hidden="true">&bull;</span>' . $ticker_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					wp_reset_postdata();
					?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( 1 === $paged ) : ?>
		<?php
		// 2. Hero Editorial 70/30 (.sk-grid.sk-grid-2)
		$hero_q = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 6,
				'ignore_sticky_posts' => 1,
				'no_found_rows'       => true,
			)
		);
		$hero_ids = array();
		if ( $hero_q->have_posts() ) :
			?>
			<section class="sk-hero-section" aria-label="<?php esc_attr_e( 'Headline Utama', 'samuderakepri-news' ); ?>">
				<div class="sk-grid sk-grid-2">
					<?php
					$hero_q->the_post();
					$hero_ids[] = get_the_ID();
					$hero_cat   = sk_news_get_primary_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'sk-card large sk-hero-lead' ); ?>>
						<a href="<?php the_permalink(); ?>" class="sk-hero-media" aria-label="<?php the_title_attribute(); ?>">
							<?php sk_news_post_thumbnail( 'sk-featured-large', array( 'eager' => true ) ); ?>
						</a>
						<div class="sk-hero-content">
							<div class="sk-meta">
								<?php if ( $hero_cat ) : ?>
									<span class="cat"><a href="<?php echo esc_url( get_category_link( $hero_cat->term_id ) ); ?>"><?php echo esc_html( $hero_cat->name ); ?></a></span>
									<span class="sk-meta-sep" aria-hidden="true">|</span>
								<?php endif; ?>
								<span class="date"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></span>
								<span class="sk-meta-sep" aria-hidden="true">&middot;</span>
								<span class="sk-read-time"><?php echo esc_html( sk_news_reading_time() ); ?></span>
							</div>
							<h2 class="sk-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="sk-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
						</div>
					</article>

					<div class="sk-hero-side">
						<div class="sk-sidebar-header">
							<h3><?php esc_html_e( 'KABAR TERKINI', 'samuderakepri-news' ); ?></h3>
						</div>
						<div class="sk-hero-side-list">
							<?php
							while ( $hero_q->have_posts() ) :
								$hero_q->the_post();
								$hero_ids[] = get_the_ID();
								$side_cat   = sk_news_get_primary_category();
								?>
								<article id="post-<?php the_ID(); ?>" <?php post_class( 'sk-list-item' ); ?>>
									<a href="<?php the_permalink(); ?>" class="sk-list-thumb-link" aria-label="<?php the_title_attribute(); ?>">
										<?php sk_news_post_thumbnail( 'sk-sidebar-thumb' ); ?>
									</a>
									<div class="sk-list-body">
										<div class="sk-meta">
											<?php if ( $side_cat ) : ?>
												<span class="cat"><a href="<?php echo esc_url( get_category_link( $side_cat->term_id ) ); ?>"><?php echo esc_html( $side_cat->name ); ?></a></span>
											<?php endif; ?>
											<span class="date"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></span>
										</div>
										<h3 class="sk-title sk-title-small">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h3>
									</div>
								</article>
							<?php endwhile; ?>
						</div>
					</div>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;

		// 3. Seksi Rubrik Hukum & Kriminal (.sk-grid.sk-grid-3)
		$hukum_q = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'category_name'       => 'hukum-kriminal',
				'ignore_sticky_posts' => 1,
				'no_found_rows'       => true,
			)
		);
		if ( $hukum_q->have_posts() ) :
			?>
			<section class="sk-rubrik-section" aria-label="<?php esc_attr_e( 'Hukum & Kriminal', 'samuderakepri-news' ); ?>">
				<div class="sk-section-header">
					<span><?php esc_html_e( 'HUKUM & KRIMINAL', 'samuderakepri-news' ); ?></span>
				</div>
				<div class="sk-grid sk-grid-3">
					<?php
					while ( $hukum_q->have_posts() ) :
						$hukum_q->the_post();
						get_template_part( 'template-parts/content-card', null, array( 'variant' => 'medium', 'thumb' => 'sk-archive-thumb' ) );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		// 4. Blok Spotlight Gelap: Investigasi & Gelar Fakta (.sk-investigasi-section)
		$inv_tax_query = array(
			array(
				'taxonomy' => 'category',
				'field'    => is_numeric( $spotlight_slug[0] ) ? 'term_id' : 'slug',
				'terms'    => $spotlight_slug,
			),
		);
		$inv_q = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 5,
				'tax_query'           => $inv_tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				'ignore_sticky_posts' => 1,
				'no_found_rows'       => true,
			)
		);
		if ( $inv_q->have_posts() ) :
			?>
			<section class="sk-investigasi-section" aria-label="<?php esc_attr_e( 'Investigasi dan Gelar Fakta', 'samuderakepri-news' ); ?>">
				<div class="sk-investigasi-header">
					<div class="sk-investigasi-header-line"></div>
					<span class="sk-investigasi-header-text"><?php esc_html_e( 'INVESTIGASI • GELAR FAKTA', 'samuderakepri-news' ); ?></span>
					<div class="sk-investigasi-header-line"></div>
				</div>
				<div class="sk-investigasi-grid">
					<?php
					$inv_q->the_post();
					$inv_cat = sk_news_get_primary_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'sk-inv-featured' ); ?>>
						<a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
							<div class="sk-inv-featured-image">
								<?php sk_news_post_thumbnail( 'sk-featured-large' ); ?>
								<div class="sk-inv-featured-overlay">
									<div class="sk-inv-featured-content">
										<span class="sk-inv-badge"><?php echo esc_html( $inv_cat ? strtoupper( $inv_cat->name ) : 'INVESTIGASI' ); ?></span>
										<span class="sk-inv-date"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></span>
										<h2 class="sk-inv-featured-title"><?php the_title(); ?></h2>
										<p class="sk-inv-featured-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
										<span class="sk-inv-readmore"><?php esc_html_e( 'Baca Laporan Lengkap', 'samuderakepri-news' ); ?> &rarr;</span>
									</div>
								</div>
							</div>
						</a>
					</article>

					<div class="sk-gelar-fakta-box">
						<div class="sk-gelar-fakta-title">
							<span class="sk-gf-icon" aria-hidden="true">&#9888;</span>
							<?php esc_html_e( 'GELAR FAKTA & INVESTIGASI TERBARU', 'samuderakepri-news' ); ?>
						</div>
						<?php
						$gf_idx = 0;
						while ( $inv_q->have_posts() ) :
							$inv_q->the_post();
							$gf_cat = sk_news_get_primary_category();
							$gf_idx++;
							?>
							<article id="post-<?php the_ID(); ?>" <?php post_class( 'sk-gf-item' . ( $gf_idx > 1 ? ' sk-gf-item-bordered' : '' ) ); ?>>
								<a href="<?php the_permalink(); ?>" class="sk-gf-item-link">
									<div class="sk-gf-thumb">
										<?php sk_news_post_thumbnail( 'sk-sidebar-thumb' ); ?>
									</div>
									<div class="sk-gf-content">
										<span class="sk-gf-cat"><?php echo esc_html( $gf_cat ? strtoupper( $gf_cat->name ) : 'GELAR FAKTA' ); ?></span>
										<h3 class="sk-gf-title"><?php the_title(); ?></h3>
										<span class="sk-gf-date"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></span>
									</div>
								</a>
							</article>
						<?php endwhile; ?>
					</div>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;

		// 5. Rubrik Terkurasi: Kabar Kepri & Nasional
		$rubrik_blocks = array(
			array( 'slug' => 'kabar-terkini', 'label' => 'KABAR KEPRI', 'cols' => 'sk-grid-3', 'count' => 3 ),
			array( 'slug' => 'nasional', 'label' => 'NASIONAL & POLITIK', 'cols' => 'sk-grid-4', 'count' => 4 ),
			array( 'slug' => 'ekonomi-maritim', 'label' => 'EKONOMI & MARITIM', 'cols' => 'sk-grid-3', 'count' => 3 ),
		);
		foreach ( $rubrik_blocks as $rb ) :
			$rb_q = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $rb['count'],
					'category_name'       => $rb['slug'],
					'ignore_sticky_posts' => 1,
					'no_found_rows'       => true,
				)
			);
			if ( $rb_q->have_posts() ) :
				?>
				<section class="sk-rubrik-section" aria-label="<?php echo esc_attr( $rb['label'] ); ?>">
					<div class="sk-section-header">
						<span><?php echo esc_html( $rb['label'] ); ?></span>
					</div>
					<div class="sk-grid <?php echo esc_attr( $rb['cols'] ); ?>">
						<?php
						$variant = ( 'sk-grid-4' === $rb['cols'] ) ? 'small' : 'medium';
						$thumb   = ( 'sk-grid-4' === $rb['cols'] ) ? 'sk-list-thumb' : 'sk-archive-thumb';
						while ( $rb_q->have_posts() ) :
							$rb_q->the_post();
							get_template_part( 'template-parts/content-card', null, array( 'variant' => $variant, 'thumb' => $thumb ) );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</section>
				<?php
			endif;
		endforeach;
	endif;
	?>

	<!-- 6. Semua Artikel Terbaru + Paginasi (.sk-grid.sk-grid-3 & .sk-pagination) -->
	<section class="sk-rubrik-section" aria-label="<?php esc_attr_e( 'Semua Artikel Terbaru', 'samuderakepri-news' ); ?>">
		<div class="sk-section-header">
			<span><?php esc_html_e( 'SEMUA ARTIKEL TERBARU', 'samuderakepri-news' ); ?></span>
		</div>
		<?php
		$latest_q = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 9,
				'paged'               => $paged,
				'ignore_sticky_posts' => 1,
			)
		);
		if ( $latest_q->have_posts() ) :
			?>
			<div class="sk-grid sk-grid-3">
				<?php
				while ( $latest_q->have_posts() ) :
					$latest_q->the_post();
					get_template_part( 'template-parts/content-card', null, array( 'variant' => 'medium', 'thumb' => 'sk-archive-thumb' ) );
				endwhile;
				?>
			</div>

			<nav class="sk-pagination" aria-label="<?php esc_attr_e( 'Navigasi Halaman Berita', 'samuderakepri-news' ); ?>">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'total'     => $latest_q->max_num_pages,
							'current'   => $paged,
							'prev_text' => '&laquo; ' . esc_html__( 'Sebelumnya', 'samuderakepri-news' ),
							'next_text' => esc_html__( 'Berikutnya', 'samuderakepri-news' ) . ' &raquo;',
							'mid_size'  => 2,
						)
					)
				);
				?>
			</nav>
			<?php
			wp_reset_postdata();
		else :
			?>
			<p class="sk-no-posts"><?php esc_html_e( 'Belum ada artikel yang diterbitkan.', 'samuderakepri-news' ); ?></p>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
