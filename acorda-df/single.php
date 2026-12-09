<?php
/**
 * Matéria.
 *
 * @package Acorda_DF
 */

get_header();
?>
<main id="conteudo" class="wrap" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		$credito = get_post_meta( get_the_ID(), 'acorda_credito', true );
		$caption = get_the_post_thumbnail_caption();
		?>
		<?php acorda_breadcrumb(); ?>
		<div class="a-cols">
			<article <?php post_class( 'a-article' ); ?>>
				<?php acorda_kicker( 'kick' ); ?>
				<h1 class="a-h1"><?php echo acorda_title_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="a-dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<div class="a-meta">
					<p>
						<?php
						printf(
							/* translators: %s: author name */
							esc_html__( 'Por %s', 'acorda-df' ),
							'<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
						);
						?>
						· <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( acorda_date() ); ?></time>
						· <span class="tempo"><?php echo esc_html( sprintf( __( '%d min de leitura', 'acorda-df' ), acorda_reading_time() ) ); ?></span>
					</p>
					<div class="a-meta-tools">
						<button type="button" class="ouvir" id="ouvir" aria-pressed="false"><?php esc_html_e( 'Ouvir matéria', 'acorda-df' ); ?></button>
						<button type="button" class="ouvir ouvir-parar" id="ouvir-parar" hidden><?php esc_html_e( 'Parar', 'acorda-df' ); ?></button>
						<span id="ouvir-status" class="ouvir-status" aria-live="polite"></span>
						<?php get_template_part( 'template-parts/share' ); ?>
					</div>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="a-fig">
						<?php acorda_thumb( 'acorda-hero', true ); ?>
						<?php if ( $caption || $credito ) : ?>
							<figcaption>
								<?php echo esc_html( $caption ); ?>
								<?php if ( $credito ) : ?>
									<span><?php echo esc_html( $credito ); ?></span>
								<?php endif; ?>
							</figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>
				<div class="a-body">
					<?php the_content(); ?>
				</div>
				<?php
				$tags = get_the_tags();
				if ( $tags ) :
					?>
					<ul class="chips tags">
						<?php foreach ( $tags as $tag ) : ?>
							<li><a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php get_template_part( 'template-parts/seguir' ); ?>
				<?php acorda_ad( 'after-post' ); ?>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</article>
			<?php get_sidebar(); ?>
		</div>
		<?php
		$cat_ids = wp_get_post_categories( get_the_ID() );
		$related = $cat_ids ? new WP_Query( array(
			'posts_per_page'      => 4,
			'category__in'        => $cat_ids,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		) ) : null;
		if ( $related && $related->have_posts() ) :
			?>
			<section class="a-lt" aria-labelledby="leia-tambem">
				<div class="sec-h"><h2 id="leia-tambem"><?php esc_html_e( 'Leia também', 'acorda-df' ); ?></h2></div>
				<div class="grid4">
					<?php
					while ( $related->have_posts() ) :
						$related->the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
