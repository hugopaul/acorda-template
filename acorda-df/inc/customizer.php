<?php
/**
 * Personalizar: redes, vídeos, rodapé e WhatsApp.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'customize_register', 'acorda_customize' );
function acorda_customize( $wp ) {
	$wp->add_section( 'acorda_opcoes', array(
		'title'    => __( 'Acorda DF', 'acorda-df' ),
		'priority' => 30,
	) );

	$texts = array(
		'cnpj'      => array( __( 'CNPJ', 'acorda-df' ), '27.507.884/0001-21' ),
		'telefone'  => array( __( 'Telefone', 'acorda-df' ), '(61) 99292-2213' ),
		'whatsapp'  => array( __( 'Link do grupo de WhatsApp', 'acorda-df' ), 'https://chat.whatsapp.com/DMz7IjDknI021ItHtwsPgQ' ),
		'instagram' => array( __( 'Instagram', 'acorda-df' ), 'https://www.instagram.com/acordadf/' ),
		'youtube'   => array( __( 'YouTube', 'acorda-df' ), 'https://www.youtube.com/@acordadf6835' ),
		'tiktok'    => array( __( 'TikTok', 'acorda-df' ), 'https://www.tiktok.com/@acordadf' ),
		'x'         => array( __( 'X', 'acorda-df' ), 'https://x.com/acorda_df' ),
		'facebook'  => array( __( 'Facebook', 'acorda-df' ), 'https://www.facebook.com/share/1DhFiwPNu6/' ),
		'yt_1'      => array( __( 'Vídeo 1 — ID do YouTube', 'acorda-df' ), 'cbXxy6XbRxA' ),
		'yt_1_titulo' => array( __( 'Vídeo 1 — título', 'acorda-df' ), 'Assista no YouTube' ),
		'yt_2'      => array( __( 'Vídeo 2 — ID do YouTube', 'acorda-df' ), 'Osd3LMs5j0s' ),
		'yt_2_titulo' => array( __( 'Vídeo 2 — título', 'acorda-df' ), 'Assista no YouTube' ),
		'yt_3'      => array( __( 'Vídeo 3 — ID do YouTube', 'acorda-df' ), 'CCU1B97fPdg' ),
		'yt_3_titulo' => array( __( 'Vídeo 3 — título', 'acorda-df' ), 'Assista no YouTube' ),
	);

	foreach ( $texts as $key => $field ) {
		$wp->add_setting( 'acorda_' . $key, array(
			'default'           => $field[1],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp->add_control( 'acorda_' . $key, array(
			'label'   => $field[0],
			'section' => 'acorda_opcoes',
			'type'    => 'text',
		) );
	}

	foreach ( array( 1, 2, 3 ) as $i ) {
		$wp->add_setting( 'acorda_yt_' . $i . '_formato', array(
			'default'           => 'short',
			'sanitize_callback' => 'sanitize_key',
		) );
		$wp->add_control( 'acorda_yt_' . $i . '_formato', array(
			'label'   => sprintf( __( 'Vídeo %d — formato', 'acorda-df' ), $i ),
			'section' => 'acorda_opcoes',
			'type'    => 'select',
			'choices' => array(
				'short'  => __( 'Short (vertical)', 'acorda-df' ),
				'video'  => __( 'Vídeo (horizontal)', 'acorda-df' ),
			),
		) );
	}
}
