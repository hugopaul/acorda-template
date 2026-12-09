<?php
/**
 * Editorias, tags, autor e datas.
 *
 * @package Acorda_DF
 */

get_header();
?>
<main id="conteudo" class="wrap arquivo" tabindex="-1">
	<?php acorda_breadcrumb(); ?>
	<header class="arquivo-h">
		<h1 class="cat-h1"><?php echo esc_html( acorda_archive_label() ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="cat-desc"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
		<?php endif; ?>
	</header>

	<?php
	if ( is_category() ) {
		get_template_part( 'template-parts/subnav' );
	}

	if ( acorda_is_hub() ) {
		get_template_part( 'template-parts/hub' );
	} else {
		acorda_render_grid( true );
	}
	?>
</main>
<?php
get_footer();
