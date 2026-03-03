<?php
/**
 * Enqueue Styles & Scripts
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {

	// Google Fonts
	wp_enqueue_style(
		'cerenna-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap',
		[],
		null
	);

	// Main CSS
	wp_enqueue_style(
		'cerenna-main',
		CERENNA_URI . '/assets/css/main.css',
		[ 'cerenna-fonts' ],
		CERENNA_VERSION
	);

	// WooCommerce overrides
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style(
			'cerenna-woocommerce',
			CERENNA_URI . '/assets/css/woocommerce.css',
			[ 'cerenna-main' ],
			CERENNA_VERSION
		);
	}

	// Main JS
	wp_enqueue_script(
		'cerenna-main',
		CERENNA_URI . '/assets/js/main.js',
		[],
		CERENNA_VERSION,
		true
	);

	wp_localize_script( 'cerenna-main', 'cerennaData', [
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'cerenna_nonce' ),
		'homeUrl' => home_url( '/' ),
	] );

} );

/* ─── Remove default WooCommerce styles (we provide our own) ─── */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/* ─── Optimize Google Fonts loading ─── */
add_filter( 'style_loader_tag', function ( $html, $handle ) {
	if ( 'cerenna-fonts' === $handle ) {
		// Add media="print" with onload swap to prevent render-blocking
		$html = str_replace(
			"media='all'",
			"media='print' onload=\"this.media='all'\"",
			$html
		);
		// Add noscript fallback
		$href = esc_url( 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap' );
		$html .= '<noscript><link rel="stylesheet" href="' . $href . '"></noscript>' . "\n";
	}
	return $html;
}, 10, 2 );
