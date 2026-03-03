<?php
/**
 * WooCommerce: Base template wrapper
 * Para cart, checkout, my-account, etc.
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<div class="cerenna-wc-wrapper container">
	<?php woocommerce_content(); ?>
</div>

<?php get_footer(); ?>
