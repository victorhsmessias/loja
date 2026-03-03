<?php
/**
 * WooCommerce: Single Product
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<div class="product-detail">
	<div class="container">

		<?php while ( have_posts() ) : the_post(); ?>

		<div class="product-detail-inner">

			<!-- Galeria -->
			<div class="product-gallery-area">
				<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
			</div>

			<!-- Info do produto -->
			<div class="product-info-area">
				<?php do_action( 'woocommerce_single_product_summary' ); ?>
			</div>

		</div>

		<!-- Tabs + Related -->
		<div style="margin-top:4rem">
			<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
		</div>

		<?php endwhile; ?>

	</div>
</div>

<?php get_footer(); ?>
