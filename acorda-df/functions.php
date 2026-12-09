<?php
/**
 * Acorda DF — carregamento do tema.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ACORDA_VERSION', '1.0.0' );

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/icons.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/walkers.php';
require get_template_directory() . '/inc/meta.php';
require get_template_directory() . '/inc/customizer.php';
