<?php
/**
 * Ícones inline usados no tema.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function acorda_icon( $name ) {
	$icons = array(
		'search' => '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>',
		'link'   => '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>',
		'play'   => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M7 4.5v15l13-7.5L7 4.5z" fill="#E2503F"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

function acorda_sociais() {
	$itens = array(
		array(
			'nome' => 'Instagram',
			'url'  => acorda_mod( 'instagram', 'https://www.instagram.com/acordadf/' ),
			'cta'  => __( 'Acompanhe os bastidores e as notícias do dia.', 'acorda-df' ),
			'svg'  => '<svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#E1306C"/><rect x="14" y="14" width="20" height="20" rx="6" fill="none" stroke="#fff" stroke-width="2"/><circle cx="24" cy="24" r="5" fill="none" stroke="#fff" stroke-width="2"/><circle cx="30.5" cy="17.5" r="1.4" fill="#fff"/></svg>',
		),
		array(
			'nome' => 'YouTube',
			'url'  => acorda_mod( 'youtube', 'https://www.youtube.com/@acordadf6835' ),
			'cta'  => __( 'Assista às reportagens em vídeo.', 'acorda-df' ),
			'svg'  => '<svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#FF0000"/><path fill="#fff" d="M34.2 16.2a3 3 0 0 0-2.1-2.1C30.2 13.6 24 13.6 24 13.6s-6.2 0-8.1.5a3 3 0 0 0-2.1 2.1C13.3 18.1 13.3 22 13.3 22s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 8.1.5 8.1.5s6.2 0 8.1-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM21.8 25.6v-7.2L28 22l-6.2 3.6z"/></svg>',
		),
		array(
			'nome' => 'TikTok',
			'url'  => acorda_mod( 'tiktok', 'https://www.tiktok.com/@acordadf' ),
			'cta'  => __( 'Veja os vídeos curtos e as coberturas.', 'acorda-df' ),
			'svg'  => '<svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#111"/><path fill="#fff" d="M28.2 14.2c.8 2.2 2.4 3.8 4.6 4.4v3.4c-1.6-.1-3.1-.6-4.4-1.4v7.8c0 4.2-3.4 7.6-7.6 7.6s-7.6-3.4-7.6-7.6 3.4-7.6 7.6-7.6c.3 0 .7 0 1 .1v3.6c-.3-.1-.7-.2-1-.2-2.2 0-4 1.8-4 4s1.8 4 4 4 4-1.8 4-4V14.2h3.4z"/></svg>',
		),
		array(
			'nome' => 'WhatsApp',
			'url'  => acorda_mod( 'whatsapp', 'https://chat.whatsapp.com/DMz7IjDknI021ItHtwsPgQ' ),
			'cta'  => __( 'Receba as principais notícias do DF no grupo.', 'acorda-df' ),
			'svg'  => '<svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#25D366"/><path fill="#fff" d="M24 13.2A10.7 10.7 0 0 0 14.6 28l-1.1 4 4.1-1.1A10.7 10.7 0 1 0 24 13.2zm6.2 15.1c-.3.7-1.4 1.3-2 1.4-.5.1-1.2.2-3.4-.7-2.8-1.2-4.6-4-4.8-4.2-.2-.2-1.4-1.8-1.4-3.5s.9-2.5 1.2-2.8c.3-.3.6-.4.9-.4h.6c.2 0 .4 0 .6.5.3.6.9 2.1 1 2.2.1.2.1.4 0 .6-.1.2-.2.4-.4.6l-.5.6c-.2.2-.3.4-.1.7.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.7-.1.2-.2.8-.9 1-1.2.2-.3.4-.2.7-.1.3.1 1.8.8 2.1 1 .3.1.5.2.6.4.1.1.1.7-.2 1.4z"/></svg>',
		),
		array(
			'nome' => 'X',
			'url'  => acorda_mod( 'x', 'https://x.com/acorda_df' ),
			'cta'  => __( 'Receba as manchetes em tempo real.', 'acorda-df' ),
			'svg'  => '<svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#111"/><path fill="#fff" d="M16.2 15h4.2l4.1 5.8L29.4 15H33l-6.6 7.6L33.4 33h-4.2l-4.6-6.4L19.4 33H16l7-8.1L16.2 15zm2.2 1.4 10.8 15.2h1.4L19.8 16.4h-1.4z"/></svg>',
		),
		array(
			'nome' => 'Facebook',
			'url'  => acorda_mod( 'facebook', 'https://www.facebook.com/share/1DhFiwPNu6/' ),
			'cta'  => __( 'Acompanhe as coberturas e as transmissões.', 'acorda-df' ),
			'svg'  => '<svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true"><rect width="48" height="48" rx="12" fill="#0866FF"/><path fill="#fff" d="M26.5 34V25.6h2.8l.4-3.2h-3.2v-2c0-.9.3-1.6 1.6-1.6h1.7v-2.8c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.2H20v3.2h2.9V34h3.6z"/></svg>',
		),
	);

	return array_values( array_filter( $itens, function ( $item ) {
		return ! empty( $item['url'] );
	} ) );
}

function acorda_share_icons() {
	return array(
		'WhatsApp' => '<svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true"><rect width="48" height="48" rx="24" fill="#25D366"/><path fill="#fff" d="M24 12.5A11.4 11.4 0 0 0 14 27.2L12.8 32l4.9-1.3A11.4 11.4 0 1 0 24 12.5zm6.6 16.1c-.3.8-1.5 1.4-2.1 1.5-.6.1-1.3.2-3.6-.7-3-1.2-4.9-4.2-5.1-4.4-.2-.2-1.5-2-1.5-3.7s.9-2.6 1.3-3c.3-.4.7-.4.9-.4h.7c.2 0 .5 0 .7.5.2.7 1 2.2 1 2.4.1.2.1.4 0 .6-.1.3-.2.4-.4.7l-.6.6c-.2.2-.3.4-.2.7.2.4.9 1.4 1.8 2.3 1.2 1.1 2.3 1.5 2.6 1.6.3.2.5.1.7-.1.2-.2.8-1 1.1-1.3.2-.3.5-.3.8-.2.3.1 1.9.9 2.2 1 .3.2.6.3.6.4.1.2.1.8-.1 1.5z"/></svg>',
		'X'        => '<svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true"><rect width="48" height="48" rx="24" fill="#111"/><path fill="#fff" d="M15.4 14.5h4.6l4.4 6.2 5.3-6.2h3.6l-7.1 8.2 7.6 10.3h-4.6l-5-6.9-5.6 6.9h-3.8l7.6-8.8-7-9.7zm2.4 1.6 11.6 16.3h1.5L19.3 16.1h-1.5z"/></svg>',
		'Facebook' => '<svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true"><rect width="48" height="48" rx="24" fill="#0866FF"/><path fill="#fff" d="M26.8 35v-8.6h2.9l.5-3.3h-3.4v-2.1c0-1 .3-1.6 1.7-1.6h1.8v-3c-.3-.1-1.4-.1-2.6-.1-2.6 0-4.4 1.6-4.4 4.5v2.3h-2.9v3.3h2.9V35h3.5z"/></svg>',
		'Telegram' => '<svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true"><rect width="48" height="48" rx="24" fill="#26A5E4"/><path fill="#fff" d="M33.6 15.6 13.8 23.2c-1.4.5-1.3 1.3-.2 1.6l5.1 1.6 2 6.1c.2.7.1.9.8.9.5 0 .7-.2 1-.5l2.8-2.7 5.8 4.3c1.1.6 1.8.3 2.1-1l3.7-17.4c.4-1.5-.6-2.2-1.7-1.7zM20.8 26.4l11.2-7.1c.6-.4 1.1-.2.6.3l-9.6 8.7-.4 4.2-1.8-6.1z"/></svg>',
		'LinkedIn' => '<svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true"><rect width="48" height="48" rx="24" fill="#0A66C2"/><path fill="#fff" d="M18.2 20.2h3.2v10.4h-3.2V20.2zM19.8 15.2a1.9 1.9 0 1 1 0 3.8 1.9 1.9 0 0 1 0-3.8zM23.4 20.2h3.1v1.4h.1c.4-.8 1.5-1.7 3.1-1.7 3.3 0 3.9 2.2 3.9 5v5.7h-3.2v-5c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7v5.1h-3.2V20.2z"/></svg>',
	);
}
