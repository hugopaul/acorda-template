<?php
/**
 * Destaque da editoria.
 *
 * @package Acorda_DF
 */
?>
<article <?php post_class( 'destaque-cat' ); ?>>
	<a href="<?php the_permalink(); ?>"><?php acorda_thumb( 'acorda-hero' ); ?></a>
	<div>
		<?php acorda_kicker( 'kick' ); ?>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( acorda_dek() ); ?></p>
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( acorda_date() ); ?></time>
	</div>
</article>
