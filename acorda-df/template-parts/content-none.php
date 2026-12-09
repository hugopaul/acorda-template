<?php
/**
 * Estado vazio.
 *
 * @package Acorda_DF
 */
?>
<p class="vazio">
	<?php
	if ( is_search() ) {
		esc_html_e( 'Nenhum resultado para esta busca.', 'acorda-df' );
	} elseif ( is_category() ) {
		esc_html_e( 'Ainda não há matérias publicadas nesta editoria.', 'acorda-df' );
	} else {
		esc_html_e( 'Nenhuma matéria encontrada.', 'acorda-df' );
	}
	?>
</p>
