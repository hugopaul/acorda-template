<?php
/**
 * 404.
 *
 * @package Acorda_DF
 */

get_header();
?>
<main id="conteudo" class="wrap arquivo" tabindex="-1">
	<?php acorda_breadcrumb(); ?>
	<header class="arquivo-h">
		<h1 class="cat-h1"><?php esc_html_e( 'Página não encontrada', 'acorda-df' ); ?></h1>
		<p class="cat-desc"><?php esc_html_e( 'O endereço não existe. Veja as notícias mais recentes ou volte ao início.', 'acorda-df' ); ?></p>
	</header>
	<p><a class="btn-ink" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Voltar ao início', 'acorda-df' ); ?></a></p>
	<?php
	$recentes = new WP_Query( array(
		'posts_per_page' => 4,
		'no_found_rows'  => true,
	) );
	if ( $recentes->have_posts() ) :
		?>
		<div class="cat-grid">
			<?php
			while ( $recentes->have_posts() ) :
				$recentes->the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	<?php endif; ?>
</main>
<?php
get_footer();
