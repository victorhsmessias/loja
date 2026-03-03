<?php
/**
 * Template Name: Elementor Full Width
 *
 * Template com header e footer do tema, mas conteúdo full-width
 * sem o wrapper .page-content (ideal para Elementor).
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
?>

<?php get_footer(); ?>
