<?php
/**
 * Template Artikel Tunggal (single.php)
 * Memanggil the_content() standar agar Ringkasan 1 Menit, SK Share Buttons,
 * FactSeal Card, dan [samudera_paywall] berjalan otomatis.
 *
 * @package SamuderaKepri_News
 */

get_header();
?>

<main id="primary-content" class="sk-home-wrapper sk-single-wrapper">
	<?php
	while ( have_posts() ) :
		the_post();
		$primary_cat   = sk_news_get_primary_category();
		$author_id     = get_the_author_meta( 'ID' );
		$author_name   = get_the_author();
		$published_str = get_the_date( 'l, j F Y · H:i' ) . ' WIB';
		$modified_str  = get_the_modified_date( 'j M Y · H:i' ) . ' WIB';
		$show_updated  = ( get_the_modified_time( 'U' ) - get_the_time( 'U' ) ) > 3600;
		$caption       = get_the_post_thumbnail_caption();
		?>
		<div class="sk-content-with-sidebar">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'sk-content-col sk-single-article' ); ?>>
				<!-- Breadcrumb -->
				<nav class="sk-breadcrumb" aria-label="<?php esc_attr_e( 'Navigasi Breadcrumb', 'samuderakepri-news' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'BERANDA', 'samuderakepri-news' ); ?></a>
					<span aria-hidden="true">&rsaquo;</span>
					<?php if ( $primary_cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>"><?php echo esc_html( strtoupper( $primary_cat->name ) ); ?></a>
						<span aria-hidden="true">&rsaquo;</span>
					<?php endif; ?>
					<span><?php esc_html_e( 'DETAIL BERITA', 'samuderakepri-news' ); ?></span>
				</nav>

				<!-- Kicker Kategori -->
				<?php if ( $primary_cat ) : ?>
					<div class="sk-single-kicker">
						<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>" class="sk-single-cat-badge">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
					</div>
				<?php endif; ?>

				<!-- Headline H1 -->
				<h1 class="sk-single-title"><?php the_title(); ?></h1>

				<!-- Meta Penulis, Tanggal & Waktu Baca + Reader Toolbar -->
				<div class="sk-single-meta-row">
					<div class="sk-single-meta-info">
						<span class="sk-author-byline">
							<?php esc_html_e( 'Oleh', 'samuderakepri-news' ); ?>
							<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><strong><?php echo esc_html( $author_name ); ?></strong></a>
						</span>
						<span class="sk-meta-sep" aria-hidden="true">&middot;</span>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( $published_str ); ?></time>
						<?php if ( $show_updated ) : ?>
							<span class="sk-meta-sep" aria-hidden="true">&middot;</span>
							<span class="sk-updated-date"><?php echo esc_html( sprintf( __( 'Diperbarui %s', 'samuderakepri-news' ), $modified_str ) ); ?></span>
						<?php endif; ?>
						<span class="sk-meta-sep" aria-hidden="true">&middot;</span>
						<span class="sk-read-time"><?php echo esc_html( sk_news_reading_time() ); ?></span>
					</div>

					<div class="sk-reader-toolbar" role="group" aria-label="<?php esc_attr_e( 'Pengaturan Tampilan Baca', 'samuderakepri-news' ); ?>">
						<button type="button" class="sk-tool-btn" id="sk-font-dec" aria-label="<?php esc_attr_e( 'Perkecil ukuran huruf', 'samuderakepri-news' ); ?>">A-</button>
						<button type="button" class="sk-tool-btn" id="sk-font-inc" aria-label="<?php esc_attr_e( 'Perbesar ukuran huruf', 'samuderakepri-news' ); ?>">A+</button>
						<button type="button" class="sk-tool-btn" id="sk-font-family-toggle" aria-label="<?php esc_attr_e( 'Ubah jenis huruf Serif atau Sans', 'samuderakepri-news' ); ?>">Serif</button>
					</div>
				</div>

				<!-- Featured Image -->
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="sk-single-figure">
						<div class="sk-single-thumb-wrap">
							<?php sk_news_post_thumbnail( 'sk-featured-large', array( 'eager' => true ) ); ?>
						</div>
						<?php if ( ! empty( $caption ) ) : ?>
							<figcaption class="sk-single-figcaption"><?php echo esc_html( $caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>

				<!-- Konten Utama Artikel (Plugin Ringkasan, Share, FactSeal & Paywall otomatis injeksi di sini) -->
				<div class="sk-entry-content" id="sk-article-body">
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

				<!-- Widget Area Bawah Konten Artikel -->
				<?php if ( is_active_sidebar( 'samudera-banner-area' ) ) : ?>
					<div class="sk-banner-area-wrap">
						<span class="sk-ad-caption"><?php esc_html_e( 'Advertisement', 'samuderakepri-news' ); ?></span>
						<?php dynamic_sidebar( 'samudera-banner-area' ); ?>
					</div>
				<?php endif; ?>

				<!-- Catatan Redaksi -->
				<div class="sk-editorial-note">
					<h3><?php esc_html_e( 'CATATAN REDAKSI', 'samuderakepri-news' ); ?></h3>
					<p>
						<?php esc_html_e( 'Seluruh penerbitan materi informasi dan berita di portal ini tunduk pada koridor Undang-Undang Nomor 40 Tahun 1999 tentang Pers dan Kode Etik Jurnalistik. Apabila terdapat kekeliruan atau pengajuan hak jawab, sampaikan melalui email resmi redaksi@samuderakepri.co.id.', 'samuderakepri-news' ); ?>
					</p>
				</div>

				<!-- Tags Artikel -->
				<?php
				$post_tags = get_the_tags();
				if ( $post_tags && ! is_wp_error( $post_tags ) ) :
					?>
					<div class="sk-tags-wrap">
						<span class="sk-tags-label"><?php esc_html_e( 'TOPIK TERKAIT:', 'samuderakepri-news' ); ?></span>
						<div class="sk-tags-list">
							<?php foreach ( $post_tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="sk-tag-pill"><?php echo esc_html( $tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- Box Penulis -->
				<section class="sk-author-box" aria-label="<?php esc_attr_e( 'Profil Penulis', 'samuderakepri-news' ); ?>">
					<div class="sk-author-avatar">
						<?php echo get_avatar( $author_id, 64, '', $author_name ); ?>
					</div>
					<div class="sk-author-meta">
						<div class="sk-author-label"><?php esc_html_e( 'PENULIS / REPORTER', 'samuderakepri-news' ); ?></div>
						<h4 class="sk-author-name">
							<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( $author_name ); ?></a>
						</h4>
						<p class="sk-author-bio">
							<?php
							$bio = get_the_author_meta( 'description', $author_id );
							echo esc_html( ! empty( $bio ) ? $bio : __( 'Jurnalis & kontributor resmi SamuderaKepri.co.id menyajikan laporan faktual dari Kepulauan Riau dan Nasional.', 'samuderakepri-news' ) );
							?>
						</p>
					</div>
				</section>

				<!-- Artikel Terkait (3 Kartu) -->
				<?php
				$related_args = array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'post__not_in'        => array( get_the_ID() ),
					'ignore_sticky_posts' => 1,
					'no_found_rows'       => true,
				);
				if ( $primary_cat ) {
					$related_args['cat'] = $primary_cat->term_id;
				}
				$related_q = new WP_Query( $related_args );
				if ( $related_q->have_posts() ) :
					?>
					<section class="sk-related-section" aria-label="<?php esc_attr_e( 'Berita Terkait', 'samuderakepri-news' ); ?>">
						<h3 class="sk-related-heading"><?php esc_html_e( 'BERITA TERKAIT', 'samuderakepri-news' ); ?></h3>
						<div class="sk-grid sk-grid-3">
							<?php
							while ( $related_q->have_posts() ) :
								$related_q->the_post();
								get_template_part( 'template-parts/content-card', null, array( 'variant' => 'small', 'thumb' => 'sk-list-thumb' ) );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</section>
				<?php endif; ?>

				<!-- Komentar -->
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</article>

			<!-- Sidebar Kanan -->
			<aside class="sk-sidebar-col" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar Artikel', 'samuderakepri-news' ); ?>">
				<?php
				$recent_side = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 5,
						'post__not_in'        => array( get_the_ID() ),
						'ignore_sticky_posts' => 1,
						'no_found_rows'       => true,
					)
				);
				if ( $recent_side->have_posts() ) :
					?>
					<section class="sk-sidebar-widget mag-sidebar-box">
						<h3 class="sk-widget-title mag-box-title"><?php esc_html_e( 'POS TERBARU', 'samuderakepri-news' ); ?></h3>
						<div class="sk-sidebar-posts">
							<?php
							while ( $recent_side->have_posts() ) :
								$recent_side->the_post();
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
