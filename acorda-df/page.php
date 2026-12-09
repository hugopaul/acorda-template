<?php
/**
 * Páginas institucionais.
 *
 * @package Acorda_DF
 */

get_header();
?>
<main id="conteudo" class="wrap" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'estatica' ); ?>>
			<?php acorda_breadcrumb(); ?>
			<h1><?php the_title(); ?></h1>
			<div class="a-body">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
