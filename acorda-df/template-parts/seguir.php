<?php
/**
 * Redes no fim da matéria.
 *
 * @package Acorda_DF
 */
?>
<nav class="seguir" aria-label="<?php esc_attr_e( 'Siga o Acorda DF nas redes sociais', 'acorda-df' ); ?>">
	<p class="seguir-tit"><?php esc_html_e( 'Siga o Acorda DF', 'acorda-df' ); ?></p>
	<div class="seguir-links">
		<?php foreach ( acorda_sociais() as $rede ) : ?>
			<a class="seguir-item" href="<?php echo esc_url( $rede['url'] ); ?>" target="_blank" rel="noopener">
				<span class="sh" aria-hidden="true"><?php echo $rede['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="seguir-cta"><strong><?php echo esc_html( sprintf( __( 'Seguir no %s', 'acorda-df' ), $rede['nome'] ) ); ?></strong><span><?php echo esc_html( $rede['cta'] ); ?></span></span>
			</a>
		<?php endforeach; ?>
	</div>
</nav>
