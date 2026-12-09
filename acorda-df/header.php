<?php
/**
 * Cabeçalho.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#conteudo"><?php esc_html_e( 'Pular para o conteúdo', 'acorda-df' ); ?></a>

<div class="mast">
	<div class="accent" aria-hidden="true"></div>
	<header class="top">
		<div class="wrap top-in">
			<?php acorda_logo(); ?>
			<?php get_search_form(); ?>
			<button class="burger" id="burger" type="button" aria-label="<?php esc_attr_e( 'Abrir menu', 'acorda-df' ); ?>" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>
		</div>
	</header>
	<nav class="nav" aria-label="<?php esc_attr_e( 'Editorias', 'acorda-df' ); ?>">
		<div class="wrap">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => '',
				'items_wrap'     => '<ul>%3$s</ul>',
				'walker'         => new Acorda_Primary_Walker(),
				'fallback_cb'    => 'acorda_primary_fallback',
				'depth'          => 1,
			) );
			?>
		</div>
	</nav>
</div>

<div class="menu-bg" id="menu-bg"></div>
<nav class="menu" id="menu" aria-label="<?php esc_attr_e( 'Menu', 'acorda-df' ); ?>" aria-hidden="true">
	<button class="menu-x" type="button" aria-label="<?php esc_attr_e( 'Fechar menu', 'acorda-df' ); ?>">×</button>
	<?php
	wp_nav_menu( array(
		'theme_location' => 'drawer',
		'container'      => false,
		'menu_class'     => 'm-lista',
		'walker'         => new Acorda_Drawer_Walker(),
		'fallback_cb'    => 'acorda_drawer_fallback',
	) );
	?>
</nav>

<?php if ( ! is_front_page() ) : ?>
<div class="voltar-bar">
	<div class="wrap">
		<a class="voltar-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-voltar>
			<span aria-hidden="true">‹</span> <?php esc_html_e( 'Voltar', 'acorda-df' ); ?>
		</a>
	</div>
</div>
<?php endif; ?>
