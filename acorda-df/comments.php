<?php
/**
 * Comentários.
 *
 * @package Acorda_DF
 */

if ( post_password_required() ) {
	return;
}
?>
<section class="comentarios" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php esc_html_e( 'Comentários', 'acorda-df' ); ?></h2>
		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
			) );
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
