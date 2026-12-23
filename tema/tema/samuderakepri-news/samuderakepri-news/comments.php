<?php
/**
 * Template Komentar Artikel (comments.php)
 *
 * @package SamuderaKepri_News
 */

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="sk-comments-area" aria-label="<?php esc_attr_e( 'Komentar Pembaca', 'samuderakepri-news' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="sk-comments-title">
			<?php
			$comment_count = get_comments_number();
			printf(
				/* translators: 1: comment count, 2: post title */
				esc_html( _n( '%1$s Tanggapan untuk "%2$s"', '%1$s Tanggapan untuk "%2$s"', $comment_count, 'samuderakepri-news' ) ),
				esc_html( number_format_i18n( $comment_count ) ),
				esc_html( get_the_title() )
			);
			?>
		</h2>

		<ol class="sk-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
		?>
		<p class="sk-no-comments"><?php esc_html_e( 'Kolom komentar telah ditutup untuk artikel ini.', 'samuderakepri-news' ); ?></p>
		<?php
	endif;

	comment_form(
		array(
			'title_reply'         => esc_html__( 'Tinggalkan Tanggapan', 'samuderakepri-news' ),
			'label_submit'        => esc_html__( 'Kirim Komentar', 'samuderakepri-news' ),
			'class_submit'        => 'sk-btn-primary',
			'comment_notes_after' => '',
		)
	);
	?>
</section>
