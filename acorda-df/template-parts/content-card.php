<?php
/**
 * Card de listagem.
 *
 * @package Acorda_DF
 */
?>
<article <?php post_class( 'card' ); ?>>
	<a href="<?php the_permalink(); ?>"><?php acorda_thumb(); ?></a>
	<?php acorda_kicker(); ?>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( acorda_date() ); ?></time>
</article>
