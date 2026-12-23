<?php
/**
 * Template Part: Kartu Berita Standar
 *
 * @package SamuderaKepri_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$variant = isset( $args['variant'] ) ? $args['variant'] : 'medium';
$thumb   = isset( $args['thumb'] ) ? $args['thumb'] : 'sk-archive-thumb';
$cat     = sk_news_get_primary_category();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'sk-card ' . esc_attr( $variant ) ); ?>>
	<a href="<?php the_permalink(); ?>" class="sk-card-media" aria-label="<?php the_title_attribute(); ?>">
		<?php sk_news_post_thumbnail( $thumb ); ?>
	</a>
	<div class="sk-card-body">
		<div class="sk-meta">
			<?php if ( $cat ) : ?>
				<span class="cat"><a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></span>
				<span class="sk-meta-sep" aria-hidden="true">|</span>
			<?php endif; ?>
			<span class="date"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></span>
		</div>
		<h3 class="sk-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<?php if ( 'small' !== $variant ) : ?>
			<p class="sk-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		<?php endif; ?>
	</div>
</article>
