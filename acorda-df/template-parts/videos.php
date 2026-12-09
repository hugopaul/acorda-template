<?php
/**
 * Faixa de vídeos do YouTube.
 *
 * @package Acorda_DF
 */

$channel = isset( $args['channel'] ) ? $args['channel'] : '';
$videos  = isset( $args['videos'] ) ? $args['videos'] : array();
if ( ! $videos ) {
	return;
}
?>
<section class="yt-sec" aria-labelledby="yt-tit">
	<div class="yt-head">
		<h2 id="yt-tit"><?php esc_html_e( 'Vídeos', 'acorda-df' ); ?></h2>
		<?php if ( $channel ) : ?>
			<a href="<?php echo esc_url( $channel ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ver todos no YouTube', 'acorda-df' ); ?></a>
		<?php endif; ?>
	</div>
	<div class="yt-row">
		<?php foreach ( $videos as $video ) : ?>
			<?php $short = isset( $video['formato'] ) && 'short' === $video['formato']; ?>
			<a class="yt-card<?php echo $short ? ' yt-short' : ''; ?>" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . rawurlencode( $video['id'] ) ); ?>" target="_blank" rel="noopener">
				<span class="yt-thumb">
					<img src="<?php echo esc_url( 'https://i.ytimg.com/vi/' . rawurlencode( $video['id'] ) . '/hqdefault.jpg' ); ?>" alt="" loading="lazy" width="480" height="360" data-id="<?php echo esc_attr( $video['id'] ); ?>">
					<span class="yt-play" aria-hidden="true"><?php echo acorda_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</span>
				<h3><?php echo esc_html( $video['titulo'] ); ?></h3>
			</a>
		<?php endforeach; ?>
	</div>
</section>
