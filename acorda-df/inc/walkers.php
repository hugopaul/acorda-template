<?php
/**
 * Menus: faixa principal e gaveta com subcategorias.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Acorda_Primary_Walker extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth > 0 ) {
			return;
		}
		$current = array_intersect( array( 'current-menu-item', 'current-menu-parent', 'current-menu-ancestor' ), (array) $item->classes );
		$output .= '<li><a href="' . esc_url( $item->url ) . '"' . ( $current ? ' class="on" aria-current="page"' : '' ) . '>' . esc_html( $item->title ) . '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '</li>';
		}
	}
}

class Acorda_Drawer_Walker extends Walker_Nav_Menu {
	private $current_item = null;

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( $depth > 0 || ! $this->current_item ) {
			return;
		}
		$output .= '<ul class="m-sub" id="sub-' . esc_attr( $this->current_item->ID ) . '" hidden>';
		if ( $this->current_item->url && '#' !== $this->current_item->url ) {
			$output .= '<li><a href="' . esc_url( $this->current_item->url ) . '">' . esc_html__( 'Ver todas', 'acorda-df' ) . '</a></li>';
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '</ul>';
		}
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$has_children = in_array( 'menu-item-has-children', (array) $item->classes, true );
		if ( 0 === $depth && $has_children ) {
			$this->current_item = $item;
			$output .= '<li><button class="m-btn" type="button" aria-expanded="false" aria-controls="sub-' . esc_attr( $item->ID ) . '"><span>' . esc_html( $item->title ) . '</span><span class="m-mais" aria-hidden="true">+</span></button>';
			return;
		}
		$class = ( 0 === $depth ) ? ' class="m-link"' : '';
		$output .= '<li><a' . $class . ' href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

function acorda_primary_fallback() {
	echo '<ul>';
	$home_on = is_front_page() ? ' class="on" aria-current="page"' : '';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '"' . $home_on . '>' . esc_html__( 'Início', 'acorda-df' ) . '</a></li>';

	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page ) {
		$on = is_home() ? ' class="on" aria-current="page"' : '';
		echo '<li><a href="' . esc_url( get_permalink( $posts_page ) ) . '"' . $on . '>' . esc_html__( 'Últimas', 'acorda-df' ) . '</a></li>';
	}

	foreach ( acorda_top_categories() as $cat ) {
		$on = ( is_category( $cat->term_id ) || ( is_single() && has_category( $cat->term_id ) ) ) ? ' class="on" aria-current="page"' : '';
		echo '<li><a href="' . esc_url( get_category_link( $cat ) ) . '"' . $on . '>' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '</ul>';
}

function acorda_drawer_fallback() {
	echo '<ul class="m-lista">';
	echo '<li><a class="m-link" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Início', 'acorda-df' ) . '</a></li>';
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page ) {
		echo '<li><a class="m-link" href="' . esc_url( get_permalink( $posts_page ) ) . '">' . esc_html__( 'Últimas notícias', 'acorda-df' ) . '</a></li>';
	}

	foreach ( acorda_top_categories() as $cat ) {
		$children = get_categories( array(
			'parent'     => $cat->term_id,
			'hide_empty' => false,
		) );
		if ( $children ) {
			echo '<li><button class="m-btn" type="button" aria-expanded="false" aria-controls="sub-cat-' . esc_attr( $cat->term_id ) . '"><span>' . esc_html( $cat->name ) . '</span><span class="m-mais" aria-hidden="true">+</span></button>';
			echo '<ul class="m-sub" id="sub-cat-' . esc_attr( $cat->term_id ) . '" hidden>';
			echo '<li><a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html__( 'Ver todas', 'acorda-df' ) . '</a></li>';
			foreach ( $children as $child ) {
				echo '<li><a href="' . esc_url( get_category_link( $child ) ) . '">' . esc_html( $child->name ) . '</a></li>';
			}
			echo '</ul></li>';
		} else {
			echo '<li><a class="m-link" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
		}
	}
	echo '</ul>';
}

function acorda_footer_fallback() {
	$pages = array(
		'sobre'               => __( 'Sobre', 'acorda-df' ),
		'anuncie'             => __( 'Anuncie', 'acorda-df' ),
		'contato'             => __( 'Contato', 'acorda-df' ),
		'expediente'          => __( 'Expediente', 'acorda-df' ),
		'politica-editorial'  => __( 'Política editorial', 'acorda-df' ),
		'politicas'           => __( 'Termos e políticas', 'acorda-df' ),
		'enviar-pauta'        => __( 'Enviar pauta', 'acorda-df' ),
		'newsletter'          => __( 'Newsletter', 'acorda-df' ),
	);
	echo '<ul class="foot-list">';
	foreach ( $pages as $slug => $label ) {
		$page = get_page_by_path( $slug );
		$url  = $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
