<?php
/**
 * Suporte do tema, assets, widgets e consultas.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', 'acorda_setup' );
function acorda_setup() {
	load_theme_textdomain( 'acorda-df', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 144,
		'width'       => 284,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );

	add_image_size( 'acorda-hero', 1400, 788, true );
	add_image_size( 'acorda-card', 768, 480, true );
	add_image_size( 'acorda-stack', 420, 315, true );

	register_nav_menus( array(
		'primary' => __( 'Menu principal (faixa navy)', 'acorda-df' ),
		'drawer'  => __( 'Menu lateral (editorias e subcategorias)', 'acorda-df' ),
		'footer'  => __( 'Rodapé institucional', 'acorda-df' ),
	) );
}

add_action( 'wp_enqueue_scripts', 'acorda_assets' );
function acorda_assets() {
	wp_enqueue_style(
		'acorda-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo:wght@400;560;700;800&family=Archivo+Black&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'acorda-main', get_template_directory_uri() . '/assets/css/main.css', array( 'acorda-fonts' ), ACORDA_VERSION );
	wp_enqueue_script( 'acorda-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), ACORDA_VERSION, true );
}

add_action( 'widgets_init', 'acorda_widgets' );
function acorda_widgets() {
	$areas = array(
		'sidebar'         => __( 'Lateral das matérias', 'acorda-df' ),
		'home-sidebar'    => __( 'Lateral da página inicial', 'acorda-df' ),
		'ad-hero'         => __( 'Anúncio após os destaques', 'acorda-df' ),
		'ad-home-mid'     => __( 'Anúncio no meio da home', 'acorda-df' ),
		'ad-sidebar'      => __( 'Anúncio 300×250 da lateral', 'acorda-df' ),
		'ad-sidebar-half' => __( 'Anúncio meia página da lateral', 'acorda-df' ),
		'ad-archive-top'  => __( 'Anúncio após o destaque da editoria', 'acorda-df' ),
		'ad-archive-mid'  => __( 'Anúncio no meio da listagem', 'acorda-df' ),
		'ad-archive-end'  => __( 'Anúncio no fim da listagem', 'acorda-df' ),
		'ad-content'      => __( 'Anúncio no meio da matéria', 'acorda-df' ),
		'ad-after-post'   => __( 'Anúncio no fim da matéria', 'acorda-df' ),
	);

	foreach ( $areas as $id => $label ) {
		register_sidebar( array(
			'name'          => $label,
			'id'            => $id,
			'before_widget' => '<div class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		) );
	}
}

add_action( 'pre_get_posts', 'acorda_pre_get_posts' );
function acorda_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_search() ) {
		$ed = isset( $_GET['ed'] ) ? sanitize_title( wp_unslash( $_GET['ed'] ) ) : '';
		if ( $ed ) {
			$query->set( 'category_name', $ed );
		}
		$per = isset( $_GET['per'] ) ? sanitize_key( wp_unslash( $_GET['per'] ) ) : '';
		if ( 'hoje' === $per ) {
			$query->set( 'date_query', array( array( 'after' => '1 day ago' ) ) );
		} elseif ( 'semana' === $per ) {
			$query->set( 'date_query', array( array( 'after' => '1 week ago' ) ) );
		}
	}

	if ( $query->is_archive() || $query->is_home() || $query->is_search() ) {
		$query->set( 'posts_per_page', 12 );
	}
}

add_filter( 'body_class', 'acorda_body_class' );
function acorda_body_class( $classes ) {
	if ( ! is_front_page() ) {
		$classes[] = 'interna';
	}
	return $classes;
}

add_filter( 'excerpt_length', function () {
	return 28;
}, 20 );

add_filter( 'excerpt_more', function () {
	return '…';
} );

add_filter( 'the_content', 'acorda_insert_content_ad', 20 );
function acorda_insert_content_ad( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! is_active_sidebar( 'ad-content' ) ) {
		return $content;
	}

	$parts = explode( '</p>', $content );
	if ( count( $parts ) < 4 ) {
		return $content;
	}

	ob_start();
	dynamic_sidebar( 'ad-content' );
	$ad = ob_get_clean();

	$out = '';
	foreach ( $parts as $index => $part ) {
		if ( '' === trim( $part ) ) {
			continue;
		}
		$out .= $part . '</p>';
		if ( 2 === $index ) {
			$out .= '<div class="ad-slot ad-slot-content">' . $ad . '</div>';
		}
	}
	return $out;
}

add_action( 'wp_head', 'acorda_json_ld', 20 );
function acorda_json_ld() {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) ) {
		return;
	}

	$logo = acorda_logo_url();
	$graph = array(
		array(
			'@type' => 'NewsMediaOrganization',
			'@id'   => home_url( '/#org' ),
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
			'logo'  => array(
				'@type' => 'ImageObject',
				'url'   => $logo,
			),
		),
		array(
			'@type'           => 'WebSite',
			'@id'             => home_url( '/#site' ),
			'name'            => get_bloginfo( 'name' ),
			'url'             => home_url( '/' ),
			'publisher'       => array( '@id' => home_url( '/#org' ) ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		),
	);

	if ( is_singular( 'post' ) ) {
		$image = get_the_post_thumbnail_url( null, 'full' );
		$graph[] = array(
			'@type'            => 'NewsArticle',
			'headline'         => get_the_title(),
			'description'      => has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 32, '…' ),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'mainEntityOfPage' => get_permalink(),
			'image'            => $image ? array( $image ) : array( $logo ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author(),
			),
			'publisher'        => array( '@id' => home_url( '/#org' ) ),
			'inLanguage'       => 'pt-BR',
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . '</script>' . "\n";
}

add_action( 'template_redirect', 'acorda_count_view' );
function acorda_count_view() {
	if ( ! is_singular( 'post' ) || is_preview() ) {
		return;
	}

	$id     = get_queried_object_id();
	$cookie = 'acorda_v_' . $id;
	if ( isset( $_COOKIE[ $cookie ] ) ) {
		return;
	}

	$count = (int) get_post_meta( $id, 'acorda_views', true );
	update_post_meta( $id, 'acorda_views', $count + 1 );
	setcookie( $cookie, '1', time() + DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
}

add_filter( 'get_the_archive_title', 'acorda_archive_title' );
function acorda_archive_title( $title ) {
	if ( is_category() ) {
		$term   = get_queried_object();
		$custom = get_term_meta( $term->term_id, 'acorda_titulo', true );
		return $custom ? $custom : single_cat_title( '', false );
	}
	if ( is_tag() ) {
		return single_tag_title( '', false );
	}
	if ( is_author() ) {
		return get_the_author();
	}
	if ( is_post_type_archive() ) {
		return post_type_archive_title( '', false );
	}
	return $title;
}
