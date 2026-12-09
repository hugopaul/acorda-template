<?php
/**
 * Item compacto (hero e lateral).
 *
 * @package Acorda_DF
 */
?>
<article <?php post_class( 'item' ); ?>>
	<a href="<?php the_permalink(); ?>"><?php acorda_thumb( 'acorda-stack' ); ?></a>
	<div>
		<?php acorda_kicker( 'kick' ); ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( acorda_date() ); ?></time>
	</div>
</article>
