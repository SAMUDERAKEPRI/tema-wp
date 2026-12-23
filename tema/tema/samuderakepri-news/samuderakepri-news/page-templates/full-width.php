<?php
/**
 * Template Name: Full Width - Tanpa Sidebar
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
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sk-static-page sk-full-width-page' ); ?>>
			<header class="sk-page-header">
				<h1 class="sk-page-title"><?php the_title(); ?></h1>
			</header>
			<div class="sk-page-body">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
