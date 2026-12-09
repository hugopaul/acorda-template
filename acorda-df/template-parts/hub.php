<?php
/**
 * Editoria em blocos (Eleições e categorias marcadas como hub).
 *
 * @package Acorda_DF
 */

$term = get_queried_object();
$children = get_categories( array(
	'parent'     => $term->term_id,
	'hide_empty' => false,
) );
$index = 0;
foreach ( $children as $child ) :
	$query = new WP_Query( array(
		'posts_per_page'      => 4,
		'cat'                 => $child->term_id,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	?>
	<section class="sec">
		<header class="sec-h">
			<h2><?php echo esc_html( $child->name ); ?></h2>
			<a href="<?php echo esc_url( get_category_link( $child ) ); ?>"><?php esc_html_e( 'Ver todas', 'acorda-df' ); ?></a>
		</header>
		<?php if ( $query->have_posts() ) : ?>
			<div class="grid4">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p class="vazio"><?php esc_html_e( 'Ainda não há matérias publicadas nesta seção.', 'acorda-df' ); ?></p>
		<?php endif; ?>
	</section>
	<?php
	$index++;
	if ( 1 === $index ) {
		acorda_ad( 'archive-mid' );
	}
endforeach;
acorda_ad( 'archive-end' );
