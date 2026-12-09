<?php
/**
 * Compartilhar a matéria.
 *
 * @package Acorda_DF
 */

$url   = rawurlencode( get_permalink() );
$title = rawurlencode( wp_strip_all_tags( get_the_title() ) );
$icons = acorda_share_icons();
$links = array(
	'WhatsApp' => 'https://wa.me/?text=' . $title . '%20' . $url,
	'X'        => 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title,
	'Facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
	'LinkedIn' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
	'Telegram' => 'https://t.me/share/url?url=' . $url . '&text=' . $title,
);
?>
<nav class="share" aria-label="<?php esc_attr_e( 'Compartilhar esta matéria', 'acorda-df' ); ?>">
	<?php foreach ( $links as $nome => $href ) : ?>
		<a class="sh" href="<?php echo esc_url( $href ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( 'Compartilhar no %s', 'acorda-df' ), $nome ) ); ?>">
			<?php echo $icons[ $nome ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	<?php endforeach; ?>
	<button type="button" class="sh-copiar" data-url="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Copiar link', 'acorda-df' ); ?>">
		<?php echo acorda_icon( 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="sr" aria-live="polite"></span>
	</button>
</nav>
