<?php
/**
 * Busca com editoria e período.
 *
 * @package Acorda_DF
 */

get_header();

$ed  = isset( $_GET['ed'] ) ? sanitize_title( wp_unslash( $_GET['ed'] ) ) : '';
$per = isset( $_GET['per'] ) ? sanitize_key( wp_unslash( $_GET['per'] ) ) : '';
?>
<main id="conteudo" class="wrap arquivo" tabindex="-1">
	<?php acorda_breadcrumb(); ?>
	<header class="arquivo-h">
		<h1 class="cat-h1"><?php esc_html_e( 'Busca', 'acorda-df' ); ?></h1>
		<?php if ( get_search_query() ) : ?>
			<p class="cat-desc">
				<?php
				printf(
					esc_html( _n( '%1$d resultado para “%2$s”.', '%1$d resultados para “%2$s”.', (int) $wp_query->found_posts, 'acorda-df' ) ),
					(int) $wp_query->found_posts,
					esc_html( get_search_query() )
				);
				?>
			</p>
		<?php endif; ?>
	</header>

	<form class="busca-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label><?php esc_html_e( 'Termo', 'acorda-df' ); ?>
			<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Buscar notícias', 'acorda-df' ); ?>">
		</label>
		<label><?php esc_html_e( 'Editoria', 'acorda-df' ); ?>
			<select name="ed">
				<option value=""><?php esc_html_e( 'Todas', 'acorda-df' ); ?></option>
				<?php foreach ( acorda_top_categories() as $cat ) : ?>
					<option value="<?php echo esc_attr( $cat->slug ); ?>" <?php selected( $ed, $cat->slug ); ?>><?php echo esc_html( $cat->name ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label><?php esc_html_e( 'Período', 'acorda-df' ); ?>
			<select name="per">
				<option value=""><?php esc_html_e( 'Qualquer data', 'acorda-df' ); ?></option>
				<option value="hoje" <?php selected( $per, 'hoje' ); ?>><?php esc_html_e( 'Hoje', 'acorda-df' ); ?></option>
				<option value="semana" <?php selected( $per, 'semana' ); ?>><?php esc_html_e( 'Últimos 7 dias', 'acorda-df' ); ?></option>
			</select>
		</label>
		<button type="submit"><?php esc_html_e( 'Buscar', 'acorda-df' ); ?></button>
	</form>

	<?php
	if ( have_posts() ) {
		acorda_render_grid( false );
	} else {
		get_template_part( 'template-parts/content', 'none' );
	}
	?>
</main>
<?php
get_footer();
