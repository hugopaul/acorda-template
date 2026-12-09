<?php
/**
 * Capa da home: destaque, editorias, vídeos e lateral.
 *
 * @package Acorda_DF
 */

$posts   = acorda_home_posts();
$exclude = wp_list_pluck( $posts, 'ID' );
?>
<main id="conteudo" class="wrap home" tabindex="-1">
	<?php if ( ! $posts ) : ?>
		<p class="vazio"><?php esc_html_e( 'Nenhuma matéria publicada ainda.', 'acorda-df' ); ?></p>
	<?php else : ?>
		<?php
		$lead  = $posts[0];
		$stack = array_slice( $posts, 1 );
		setup_postdata( $GLOBALS['post'] = $lead ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		?>
		<section class="hero" aria-label="<?php esc_attr_e( 'Destaques', 'acorda-df' ); ?>">
			<article class="lead">
				<a href="<?php the_permalink(); ?>"><?php acorda_thumb( 'acorda-hero', true ); ?></a>
				<?php acorda_kicker( 'kick' ); ?>
				<h1><a href="<?php the_permalink(); ?>"><?php echo acorda_title_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></h1>
				<p><?php echo esc_html( acorda_dek( 32 ) ); ?></p>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( acorda_date() ); ?></time>
			</article>
			<div class="stack">
				<?php
				foreach ( $stack as $item ) {
					setup_postdata( $GLOBALS['post'] = $item ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					get_template_part( 'template-parts/content', 'stack' );
				}
				wp_reset_postdata();
				?>
			</div>
		</section>
		<?php acorda_ad( 'hero' ); ?>
	<?php endif; ?>

	<div class="home-body">
		<div>
			<?php
			$index = 0;
			foreach ( acorda_top_categories() as $cat ) {
				$query = new WP_Query( array(
					'posts_per_page'      => 4,
					'cat'                 => $cat->term_id,
					'post__not_in'        => $exclude,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				) );
				if ( $query->have_posts() ) :
					?>
					<section class="sec" aria-labelledby="sec-<?php echo esc_attr( $cat->slug ); ?>">
						<header class="sec-h">
							<h2 id="sec-<?php echo esc_attr( $cat->slug ); ?>"><a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></h2>
							<a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php esc_html_e( 'Ver mais', 'acorda-df' ); ?></a>
						</header>
						<div class="grid4">
							<?php
							while ( $query->have_posts() ) :
								$query->the_post();
								get_template_part( 'template-parts/content', 'card' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</section>
					<?php
					$index++;
					if ( 1 === $index ) {
						acorda_videos();
					}
					if ( 2 === $index ) {
						acorda_ad( 'home-mid' );
					}
				endif;
			}
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</main>
