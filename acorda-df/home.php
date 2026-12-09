<?php
/**
 * Página de posts (Últimas notícias), quando a home é uma página estática.
 *
 * @package Acorda_DF
 */

get_header();
?>
<main id="conteudo" class="wrap arquivo" tabindex="-1">
	<?php acorda_breadcrumb(); ?>
	<header class="arquivo-h">
		<h1 class="cat-h1"><?php esc_html_e( 'Últimas notícias', 'acorda-df' ); ?></h1>
		<p class="cat-desc"><?php esc_html_e( 'Notícias mais recentes do Acorda DF, em ordem cronológica.', 'acorda-df' ); ?></p>
	</header>
	<?php acorda_render_grid( false ); ?>
</main>
<?php
get_footer();
