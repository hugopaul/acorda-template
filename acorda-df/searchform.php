<?php
/**
 * Formulário compacto do cabeçalho.
 *
 * @package Acorda_DF
 */
?>
<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr" for="busca-input"><?php esc_html_e( 'Buscar notícias', 'acorda-df' ); ?></label>
	<button class="search-toggle" type="button" aria-expanded="false" aria-controls="busca-input"><?php echo acorda_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="sr"><?php esc_html_e( 'Abrir busca', 'acorda-df' ); ?></span></button>
	<input id="busca-input" type="search" name="s" placeholder="<?php esc_attr_e( 'Buscar notícias', 'acorda-df' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
	<button type="submit"><?php esc_html_e( 'Buscar', 'acorda-df' ); ?></button>
</form>
