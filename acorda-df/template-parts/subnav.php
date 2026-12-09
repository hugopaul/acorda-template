<?php
/**
 * Subcategorias da editoria atual.
 *
 * @package Acorda_DF
 */

$term = get_queried_object();
if ( ! $term || empty( $term->term_id ) ) {
	return;
}
$parent_id = $term->parent ? (int) $term->parent : (int) $term->term_id;
$children  = get_categories( array(
	'parent'     => $parent_id,
	'hide_empty' => false,
) );
if ( ! $children ) {
	return;
}
$parent  = get_category( $parent_id );
$current = $term->parent ? (int) $term->term_id : 0;
$atual   = $current ? $term->name : __( 'Todas', 'acorda-df' );
?>
<div class="subnav-wrap" id="subnav-<?php echo esc_attr( $parent->slug ); ?>">
	<button type="button" class="subnav-toggle" aria-expanded="false" aria-controls="subnav-lista">
		<span><?php esc_html_e( 'Subcategorias:', 'acorda-df' ); ?> <strong><?php echo esc_html( $atual ); ?></strong></span>
		<span class="subnav-ico" aria-hidden="true"><span></span><span></span><span></span></span>
	</button>
	<nav class="subnav" id="subnav-lista" aria-label="<?php echo esc_attr( sprintf( __( 'Subcategorias de %s', 'acorda-df' ), $parent->name ) ); ?>">
		<a href="<?php echo esc_url( get_category_link( $parent ) ); ?>" <?php echo $current ? '' : 'aria-current="page"'; ?>><?php esc_html_e( 'Todas', 'acorda-df' ); ?></a>
		<?php foreach ( $children as $child ) : ?>
			<a href="<?php echo esc_url( get_category_link( $child ) ); ?>" <?php echo (int) $child->term_id === $current ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $child->name ); ?></a>
		<?php endforeach; ?>
	</nav>
</div>
