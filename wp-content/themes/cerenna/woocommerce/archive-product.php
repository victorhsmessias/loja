<?php
/**
 * WooCommerce: Archive/Shop Page
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;
get_header();

$term        = get_queried_object();
$is_category = is_product_category();
?>

<div class="shop-header">
	<div class="container">
		<?php if ( $is_category && $term ) : ?>
		<h1><?php echo esc_html( $term->name ); ?></h1>
		<?php if ( $term->description ) : ?>
		<p><?php echo esc_html( $term->description ); ?></p>
		<?php endif; ?>
		<?php else : ?>
		<h1>Nossa Loja</h1>
		<p>Explore nossa coleção de moda feminina versátil e elegante</p>
		<?php endif; ?>
	</div>
</div>

<div class="shop-body">
	<div class="container">

		<?php if ( woocommerce_product_loop() ) : ?>

		<div class="shop-toolbar">
			<div class="shop-count">
				<?php woocommerce_result_count(); ?>
			</div>
			<div class="shop-sort">
				<?php woocommerce_catalog_ordering(); ?>
			</div>
		</div>

		<?php woocommerce_product_loop_start(); ?>

		<?php while ( have_posts() ) : the_post(); ?>
			<?php wc_get_template_part( 'content', 'product' ); ?>
		<?php endwhile; ?>

		<?php woocommerce_product_loop_end(); ?>

		<div style="margin-top:3rem;text-align:center">
			<?php woocommerce_pagination(); ?>
		</div>

		<?php else : ?>
			<?php do_action( 'woocommerce_no_products_found' ); ?>
		<?php endif; ?>

	</div>
</div>

<?php get_footer(); ?>
