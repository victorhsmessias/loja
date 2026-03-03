<?php
/**
 * WooCommerce Customizations
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/* ─── Products per page ─── */
add_filter( 'loop_shop_per_page', fn() => 12 );

/* ─── Shop columns ─── */
add_filter( 'loop_shop_columns', fn() => 4 );

/* ─── Remove WC breadcrumb (theme has its own) ─── */
add_action( 'init', function () {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
} );

/* ─── Custom add-to-cart text ─── */
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
	return $product->is_type( 'simple' ) ? 'Adicionar ao Carrinho' : 'Ver Opções';
}, 10, 2 );

add_filter( 'woocommerce_product_single_add_to_cart_text', fn() => 'Adicionar ao Carrinho' );

/* ─── WooCommerce wrapper ─── */
add_action( 'woocommerce_before_main_content', function () {
	echo '<div class="cerenna-wc-wrapper container">';
}, 10 );

add_action( 'woocommerce_after_main_content', function () {
	echo '</div>';
}, 10 );

/* ─── Cart fragments (AJAX mini-cart update) ─── */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	ob_start();
	$count = WC()->cart->get_cart_contents_count();
	?>
	<span class="cart-count" data-count="<?php echo esc_attr( $count ); ?>">
		<?php echo esc_html( $count ); ?>
	</span>
	<?php
	$fragments['.cart-count'] = ob_get_clean();
	return $fragments;
} );

/* ─── Sale badge percentage ─── */
add_filter( 'woocommerce_sale_flash', function ( $html, $post, $product ) {
	if ( $product->is_type( 'simple' ) ) {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		if ( $regular > 0 ) {
			$percent = round( ( ( $regular - $sale ) / $regular ) * 100 );
			return '<span class="onsale">-' . $percent . '%</span>';
		}
	}
	return '<span class="onsale">Promoção</span>';
}, 10, 3 );

/* ─── Related products: 4 columns ─── */
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );
