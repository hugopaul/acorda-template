<?php
/**
 * Lateral: últimas, mais lidas e anúncios.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="a-side">
	<?php if ( is_front_page() ) : ?>
		<?php acorda_ad( 'sidebar' ); ?>
		<?php acorda_mais_lidas(); ?>
		<?php acorda_ad( 'sidebar-half' ); ?>
		<?php if ( is_active_sidebar( 'home-sidebar' ) ) : ?>
			<div class="side-widgets"><?php dynamic_sidebar( 'home-sidebar' ); ?></div>
		<?php endif; ?>
	<?php else : ?>
		<h2><?php esc_html_e( 'Últimas notícias', 'acorda-df' ); ?></h2>
		<div class="stack">
			<?php
			$ultimas = new WP_Query( array(
				'posts_per_page'      => 4,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			) );
			while ( $ultimas->have_posts() ) :
				$ultimas->the_post();
				get_template_part( 'template-parts/content', 'stack' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
		<?php acorda_ad( 'sidebar' ); ?>
		<?php acorda_mais_lidas(); ?>
		<?php acorda_ad( 'sidebar-half' ); ?>
		<?php if ( is_active_sidebar( 'sidebar' ) ) : ?>
			<div class="side-widgets"><?php dynamic_sidebar( 'sidebar' ); ?></div>
		<?php endif; ?>
	<?php endif; ?>
</aside>
