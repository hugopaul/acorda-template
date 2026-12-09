<?php
/**
 * Funções de marcação do tema.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function acorda_mod( $key, $default = '' ) {
	$value = get_theme_mod( 'acorda_' . $key, $default );
	return is_string( $value ) ? $value : $default;
}

function acorda_logo_url() {
	$custom = get_theme_mod( 'custom_logo' );
	if ( $custom ) {
		$url = wp_get_attachment_image_url( $custom, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return get_template_directory_uri() . '/assets/img/logo-mark.jpg';
}

function acorda_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="logo" href="%1$s"><img src="%2$s" alt="%3$s" width="142" height="72"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( acorda_logo_url() ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

function acorda_date( $post = null ) {
	return get_the_date( 'd/m/Y', $post ) . ' · ' . get_the_time( 'H\hi', $post );
}

function acorda_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$text    = wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
	$words   = preg_match_all( '/[\p{L}\p{N}]+/u', $text, $matches );
	return max( 1, (int) round( $words / 200 ) );
}

function acorda_title_html( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$title   = get_the_title( $post_id );
	$mark    = trim( (string) get_post_meta( $post_id, 'acorda_destaque', true ) );
	if ( '' === $mark ) {
		return esc_html( $title );
	}
	$pos = mb_stripos( $title, $mark );
	if ( false === $pos ) {
		return esc_html( $title );
	}
	$len = mb_strlen( $mark );
	return esc_html( mb_substr( $title, 0, $pos ) )
		. '<mark>' . esc_html( mb_substr( $title, $pos, $len ) ) . '</mark>'
		. esc_html( mb_substr( $title, $pos + $len ) );
}

function acorda_dek( $words = 26 ) {
	if ( has_excerpt() ) {
		return get_the_excerpt();
	}
	return wp_trim_words( wp_strip_all_tags( get_the_content( null, false ) ), $words, '…' );
}

function acorda_kicker( $class = 'cat-tag' ) {
	$cats = get_the_category();
	if ( ! $cats ) {
		return;
	}
	$cat = $cats[0];
	printf(
		'<span class="%1$s"><a class="cat-link" href="%2$s">%3$s</a></span>',
		esc_attr( $class ),
		esc_url( get_category_link( $cat ) ),
		esc_html( $cat->name )
	);
}

function acorda_thumb( $size = 'acorda-card', $priority = false ) {
	echo '<span class="thumb">';
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $size, array(
			'class'         => 'fg',
			'loading'       => $priority ? 'eager' : 'lazy',
			'fetchpriority' => $priority ? 'high' : 'auto',
			'alt'           => wp_strip_all_tags( get_the_title() ),
		) );
	} else {
		$cats  = get_the_category();
		$label = $cats ? $cats[0]->name : get_bloginfo( 'name' );
		echo '<span class="ph-empty">' . esc_html( $label ) . '</span>';
	}
	echo '</span>';
}

function acorda_ad( $id ) {
	$sidebar = 'ad-' . $id;
	if ( ! is_active_sidebar( $sidebar ) ) {
		return;
	}
	echo '<div class="ad-slot ad-slot-' . esc_attr( $id ) . '">';
	dynamic_sidebar( $sidebar );
	echo '</div>';
}

function acorda_pagination() {
	global $wp_query;
	if ( (int) $wp_query->max_num_pages < 2 ) {
		return;
	}
	$links = paginate_links( array(
		'type'      => 'array',
		'prev_text' => __( 'Anterior', 'acorda-df' ),
		'next_text' => __( 'Próxima', 'acorda-df' ),
		'mid_size'  => 1,
	) );
	if ( ! $links ) {
		return;
	}
	echo '<nav class="pag" aria-label="' . esc_attr__( 'Paginação', 'acorda-df' ) . '">';
	foreach ( $links as $link ) {
		echo wp_kses_post( $link );
	}
	echo '</nav>';
}

function acorda_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}

	$crumbs = array(
		array( __( 'Início', 'acorda-df' ), home_url( '/' ) ),
	);

	if ( is_home() ) {
		$crumbs[] = array( __( 'Últimas notícias', 'acorda-df' ), '' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->parent ) ) {
			$parent = get_term( $term->parent, $term->taxonomy );
			if ( $parent && ! is_wp_error( $parent ) ) {
				$crumbs[] = array( $parent->name, get_term_link( $parent ) );
			}
		}
		$crumbs[] = array( acorda_archive_label(), '' );
	} elseif ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( $cats ) {
			$cat = $cats[0];
			if ( $cat->parent ) {
				$parent = get_category( $cat->parent );
				if ( $parent && ! is_wp_error( $parent ) ) {
					$crumbs[] = array( $parent->name, get_category_link( $parent ) );
				}
			}
			$crumbs[] = array( $cat->name, get_category_link( $cat ) );
		}
		$crumbs[] = array( wp_html_excerpt( get_the_title(), 72, '…' ), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_search() ) {
		$crumbs[] = array( __( 'Busca', 'acorda-df' ), '' );
	} elseif ( is_author() ) {
		$crumbs[] = array( get_the_author(), '' );
	} elseif ( is_date() ) {
		$crumbs[] = array( get_the_archive_title(), '' );
	} elseif ( is_404() ) {
		$crumbs[] = array( __( 'Página não encontrada', 'acorda-df' ), '' );
	}

	echo '<nav class="crumb" aria-label="' . esc_attr__( 'Trilha', 'acorda-df' ) . '">';
	$last = count( $crumbs ) - 1;
	foreach ( $crumbs as $i => $crumb ) {
		if ( $i ) {
			echo '<span aria-hidden="true">›</span>';
		}
		if ( $i === $last || empty( $crumb[1] ) || is_wp_error( $crumb[1] ) ) {
			echo '<span>' . esc_html( wp_strip_all_tags( $crumb[0] ) ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $crumb[1] ) . '">' . esc_html( $crumb[0] ) . '</a>';
		}
	}
	echo '</nav>';
}

function acorda_archive_label() {
	if ( is_category() ) {
		$term   = get_queried_object();
		$custom = $term ? get_term_meta( $term->term_id, 'acorda_titulo', true ) : '';
		return $custom ? $custom : single_cat_title( '', false );
	}
	return wp_strip_all_tags( get_the_archive_title() );
}

function acorda_is_hub() {
	if ( ! is_category() || is_paged() ) {
		return false;
	}
	$term = get_queried_object();
	if ( ! $term || $term->parent ) {
		return false;
	}
	$children = get_categories( array(
		'parent'     => $term->term_id,
		'hide_empty' => false,
	) );
	if ( ! $children ) {
		return false;
	}
	$layout = get_term_meta( $term->term_id, 'acorda_layout', true );
	if ( 'lista' === $layout ) {
		return false;
	}
	if ( 'hub' === $layout ) {
		return true;
	}
	return 'eleicoes' === $term->slug;
}

function acorda_render_grid( $featured = false ) {
	if ( ! have_posts() ) {
		get_template_part( 'template-parts/content', 'none' );
		return;
	}

	$cards    = array();
	$index    = 0;
	$featured = $featured && ! is_paged() && is_category() && ! acorda_is_hub();

	while ( have_posts() ) {
		the_post();
		if ( $featured && 0 === $index ) {
			get_template_part( 'template-parts/content', 'destaque' );
			acorda_ad( 'archive-top' );
		} else {
			ob_start();
			get_template_part( 'template-parts/content', 'card' );
			$cards[] = ob_get_clean();
		}
		$index++;
	}

	if ( $cards ) {
		$first = array_slice( $cards, 0, 4 );
		$rest  = array_slice( $cards, 4 );
		echo '<div class="cat-grid">' . implode( '', $first ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $rest ) {
			acorda_ad( 'archive-mid' );
			echo '<div class="cat-grid">' . implode( '', $rest ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	acorda_pagination();
	acorda_ad( 'archive-end' );
}

function acorda_home_posts() {
	$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
	$query  = new WP_Query( array(
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'post_status'         => 'publish',
	) );
	$posts = $query->posts;
	if ( $sticky ) {
		$fixed = get_posts( array(
			'post__in'            => $sticky,
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => true,
			'post_status'         => 'publish',
		) );
		if ( $fixed ) {
			$posts = array_values( array_filter( $posts, function ( $post ) use ( $fixed ) {
				return (int) $post->ID !== (int) $fixed[0]->ID;
			} ) );
			array_unshift( $posts, $fixed[0] );
			$posts = array_slice( $posts, 0, 4 );
		}
	}
	wp_reset_postdata();
	return $posts;
}

function acorda_top_categories() {
	$cats = get_categories( array(
		'parent'     => 0,
		'hide_empty' => false,
		'orderby'    => 'name',
	) );
	$prefer = array( 'brasilia', 'entorno', 'brasil', 'mundo', 'eleicoes' );
	usort( $cats, function ( $a, $b ) use ( $prefer ) {
		$ia = array_search( $a->slug, $prefer, true );
		$ib = array_search( $b->slug, $prefer, true );
		$ia = false === $ia ? 99 : $ia;
		$ib = false === $ib ? 99 : $ib;
		if ( $ia === $ib ) {
			return strcasecmp( $a->name, $b->name );
		}
		return $ia - $ib;
	} );
	return $cats;
}

function acorda_mais_lidas( $count = 5 ) {
	$popular = get_posts( array(
		'posts_per_page'      => $count,
		'meta_key'            => 'acorda_views',
		'orderby'             => 'meta_value_num',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'post_status'         => 'publish',
	) );
	if ( count( $popular ) < $count ) {
		$ids  = wp_list_pluck( $popular, 'ID' );
		$more = get_posts( array(
			'posts_per_page'      => $count - count( $popular ),
			'post__not_in'        => $ids,
			'ignore_sticky_posts' => true,
			'post_status'         => 'publish',
		) );
		$popular = array_merge( $popular, $more );
	}
	if ( ! $popular ) {
		return;
	}
	echo '<section class="mais" aria-labelledby="mais-lidas"><h2 id="mais-lidas">' . esc_html__( 'Mais lidas', 'acorda-df' ) . '</h2><ol>';
	foreach ( $popular as $post ) {
		echo '<li><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></li>';
	}
	echo '</ol></section>';
}

function acorda_videos() {
	$channel = acorda_mod( 'youtube', 'https://www.youtube.com/@acordadf6835' );
	$videos  = array();
	$defaults = array(
		array( 'cbXxy6XbRxA', __( 'Assista no YouTube', 'acorda-df' ), 'short' ),
		array( 'Osd3LMs5j0s', __( 'Assista no YouTube', 'acorda-df' ), 'short' ),
		array( 'CCU1B97fPdg', __( 'Assista no YouTube', 'acorda-df' ), 'short' ),
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		$id = acorda_mod( 'yt_' . $i, $defaults[ $i - 1 ][0] );
		if ( ! $id ) {
			continue;
		}
		$videos[] = array(
			'id'      => $id,
			'titulo'  => acorda_mod( 'yt_' . $i . '_titulo', $defaults[ $i - 1 ][1] ),
			'formato' => acorda_mod( 'yt_' . $i . '_formato', $defaults[ $i - 1 ][2] ),
		);
	}
	if ( ! $videos ) {
		return;
	}
	get_template_part( 'template-parts/videos', null, array(
		'channel' => $channel,
		'videos'  => $videos,
	) );
}
