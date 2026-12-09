<?php
/**
 * Campos da matéria e da editoria.
 *
 * @package Acorda_DF
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes', 'acorda_meta_box' );
function acorda_meta_box() {
	add_meta_box(
		'acorda_materia',
		__( 'Opções da matéria', 'acorda-df' ),
		'acorda_meta_box_html',
		'post',
		'side',
		'high'
	);
}

function acorda_meta_box_html( $post ) {
	wp_nonce_field( 'acorda_meta', 'acorda_meta_nonce' );
	$destaque = get_post_meta( $post->ID, 'acorda_destaque', true );
	$credito  = get_post_meta( $post->ID, 'acorda_credito', true );
	?>
	<p>
		<label for="acorda_destaque"><strong><?php esc_html_e( 'Trecho em destaque na manchete', 'acorda-df' ); ?></strong></label>
		<input type="text" class="widefat" id="acorda_destaque" name="acorda_destaque" value="<?php echo esc_attr( $destaque ); ?>">
		<span class="description"><?php esc_html_e( 'Palavras da manchete que recebem a marca coral.', 'acorda-df' ); ?></span>
	</p>
	<p>
		<label for="acorda_credito"><strong><?php esc_html_e( 'Crédito da foto', 'acorda-df' ); ?></strong></label>
		<input type="text" class="widefat" id="acorda_credito" name="acorda_credito" value="<?php echo esc_attr( $credito ); ?>">
	</p>
	<?php
}

add_action( 'save_post_post', 'acorda_save_post_meta' );
function acorda_save_post_meta( $post_id ) {
	if ( ! isset( $_POST['acorda_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['acorda_meta_nonce'] ) ), 'acorda_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$destaque = isset( $_POST['acorda_destaque'] ) ? sanitize_text_field( wp_unslash( $_POST['acorda_destaque'] ) ) : '';
	$credito  = isset( $_POST['acorda_credito'] ) ? sanitize_text_field( wp_unslash( $_POST['acorda_credito'] ) ) : '';
	update_post_meta( $post_id, 'acorda_destaque', $destaque );
	update_post_meta( $post_id, 'acorda_credito', $credito );
}

add_action( 'category_add_form_fields', 'acorda_category_add_fields' );
function acorda_category_add_fields() {
	?>
	<div class="form-field">
		<label for="acorda_titulo"><?php esc_html_e( 'Título da página', 'acorda-df' ); ?></label>
		<input type="text" name="acorda_titulo" id="acorda_titulo" value="">
		<p><?php esc_html_e( 'Se preenchido, substitui o nome da categoria no título da editoria.', 'acorda-df' ); ?></p>
	</div>
	<div class="form-field">
		<label for="acorda_layout"><?php esc_html_e( 'Layout', 'acorda-df' ); ?></label>
		<select name="acorda_layout" id="acorda_layout">
			<option value=""><?php esc_html_e( 'Automático', 'acorda-df' ); ?></option>
			<option value="hub"><?php esc_html_e( 'Hub com blocos por subcategoria', 'acorda-df' ); ?></option>
			<option value="lista"><?php esc_html_e( 'Listagem com destaque', 'acorda-df' ); ?></option>
		</select>
	</div>
	<?php
}

add_action( 'category_edit_form_fields', 'acorda_category_edit_fields' );
function acorda_category_edit_fields( $term ) {
	$titulo = get_term_meta( $term->term_id, 'acorda_titulo', true );
	$layout = get_term_meta( $term->term_id, 'acorda_layout', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="acorda_titulo"><?php esc_html_e( 'Título da página', 'acorda-df' ); ?></label></th>
		<td>
			<input type="text" name="acorda_titulo" id="acorda_titulo" value="<?php echo esc_attr( $titulo ); ?>">
			<p class="description"><?php esc_html_e( 'Ex.: Notícias do Distrito Federal. O nome curto continua no menu.', 'acorda-df' ); ?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="acorda_layout"><?php esc_html_e( 'Layout', 'acorda-df' ); ?></label></th>
		<td>
			<select name="acorda_layout" id="acorda_layout">
				<option value="" <?php selected( $layout, '' ); ?>><?php esc_html_e( 'Automático (hub só em Eleições)', 'acorda-df' ); ?></option>
				<option value="hub" <?php selected( $layout, 'hub' ); ?>><?php esc_html_e( 'Hub com blocos por subcategoria', 'acorda-df' ); ?></option>
				<option value="lista" <?php selected( $layout, 'lista' ); ?>><?php esc_html_e( 'Listagem com destaque', 'acorda-df' ); ?></option>
			</select>
		</td>
	</tr>
	<?php
}

add_action( 'created_category', 'acorda_save_category' );
add_action( 'edited_category', 'acorda_save_category' );
function acorda_save_category( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	if ( isset( $_POST['acorda_titulo'] ) ) {
		update_term_meta( $term_id, 'acorda_titulo', sanitize_text_field( wp_unslash( $_POST['acorda_titulo'] ) ) );
	}
	if ( isset( $_POST['acorda_layout'] ) ) {
		$layout = sanitize_key( wp_unslash( $_POST['acorda_layout'] ) );
		if ( in_array( $layout, array( '', 'hub', 'lista' ), true ) ) {
			update_term_meta( $term_id, 'acorda_layout', $layout );
		}
	}
}
