<?php
/**
 * Template: Página Genérica
 * Suporta conteúdo do Elementor ou conteúdo padrão do WordPress.
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;
get_header();

// Se a página usa Elementor, renderiza full-width (sem page-hero/page-content wrapper)
$is_elementor = defined( 'ELEMENTOR_VERSION' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )
	? \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor()
	: false;

if ( $is_elementor ) :
	while ( have_posts() ) : the_post();
		the_content();
	endwhile;
else :
?>

<div class="page-hero">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
		<h1><?php the_title(); ?></h1>
		<?php endwhile; ?>
	</div>
</div>

<div class="container">
	<div class="page-content">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</div>

<?php endif; ?>

<?php get_footer(); ?>
