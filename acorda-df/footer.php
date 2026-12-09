<?php
/**
 * Rodapé, cookies e convite do WhatsApp.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cnpj     = acorda_mod( 'cnpj', '27.507.884/0001-21' );
$telefone = acorda_mod( 'telefone', '(61) 99292-2213' );
$whatsapp = acorda_mod( 'whatsapp', 'https://chat.whatsapp.com/DMz7IjDknI021ItHtwsPgQ' );
$privacy  = get_privacy_policy_url();
?>
<footer class="foot">
	<div class="wrap foot-grid">
		<div class="foot-brand">
			<p class="foot-name"><?php bloginfo( 'name' ); ?></p>
			<p><?php echo esc_html( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'Notícias de Brasília, do Entorno e do Brasil.', 'acorda-df' ) ); ?></p>
			<p class="foot-legal">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?><?php echo $cnpj ? ' · CNPJ ' . esc_html( $cnpj ) : ''; ?><?php echo $telefone ? ' · ' . esc_html( $telefone ) : ''; ?></p>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Editorias', 'acorda-df' ); ?>">
			<p class="foot-h"><?php esc_html_e( 'Editorias', 'acorda-df' ); ?></p>
			<ul class="foot-list">
				<?php foreach ( acorda_top_categories() as $cat ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<nav aria-label="<?php esc_attr_e( 'Institucional', 'acorda-df' ); ?>">
			<p class="foot-h"><?php esc_html_e( 'Institucional', 'acorda-df' ); ?></p>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'foot-list',
				'fallback_cb'    => 'acorda_footer_fallback',
				'depth'          => 1,
			) );
			?>
			<button type="button" class="linkbtn" id="reabre-cookies"><?php esc_html_e( 'Preferências de cookies', 'acorda-df' ); ?></button>
		</nav>
		<div>
			<p class="foot-h"><?php esc_html_e( 'Redes', 'acorda-df' ); ?></p>
			<div class="foot-social">
				<?php foreach ( acorda_sociais() as $rede ) : ?>
					<a href="<?php echo esc_url( $rede['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $rede['nome'] ); ?>"><?php echo $rede['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</footer>

<div class="cookie" id="cookie" role="dialog" aria-label="<?php esc_attr_e( 'Aviso de cookies', 'acorda-df' ); ?>" hidden>
	<p><strong><?php esc_html_e( 'Usamos cookies.', 'acorda-df' ); ?></strong> <?php esc_html_e( 'Os essenciais são necessários para o site. Medição e publicidade só são usados com a sua permissão.', 'acorda-df' ); ?>
		<?php if ( $privacy ) : ?>
			<a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'Saiba mais', 'acorda-df' ); ?></a>.
		<?php endif; ?>
	</p>
	<div class="cookie-btns">
		<button type="button" class="btn-sec" id="cookie-recusar"><?php esc_html_e( 'Recusar', 'acorda-df' ); ?></button>
		<button type="button" class="btn-pri" id="cookie-aceitar"><?php esc_html_e( 'Aceitar', 'acorda-df' ); ?></button>
	</div>
</div>

<?php if ( $whatsapp ) : ?>
<aside class="pop" id="pop" hidden role="dialog" aria-label="<?php esc_attr_e( 'Grupos do WhatsApp', 'acorda-df' ); ?>">
	<button class="pop-x" id="pop-x" type="button" aria-label="<?php esc_attr_e( 'Fechar', 'acorda-df' ); ?>">×</button>
	<span class="pop-kick"><?php esc_html_e( 'Receba antes de todos', 'acorda-df' ); ?></span>
	<strong><?php esc_html_e( 'Leia as notícias do Acorda DF no WhatsApp', 'acorda-df' ); ?></strong>
	<p><?php esc_html_e( 'As principais notícias do DF chegam primeiro no grupo.', 'acorda-df' ); ?></p>
	<a class="pop-cta" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Entrar', 'acorda-df' ); ?></a>
</aside>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
