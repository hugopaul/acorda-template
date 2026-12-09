<?php
/**
 * Fallback. A home com “posts recentes” usa o layout editorial.
 *
 * @package Acorda_DF
 */

if ( is_front_page() ) {
	get_header();
	get_template_part( 'template-parts/layout', 'home' );
	get_footer();
	return;
}

get_header();
?>
<main id="conteudo" class="wrap arquivo" tabindex="-1">
	<?php acorda_breadcrumb(); ?>
	<header class="arquivo-h">
		<h1 class="cat-h1"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	</header>
	<?php acorda_render_grid( false ); ?>
</main>
<?php
get_footer();
