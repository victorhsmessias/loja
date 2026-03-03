<?php
/**
 * Theme Setup
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {

	load_theme_textdomain( 'cerenna', CERENNA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', [
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
	] );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	] );

	// Image sizes
	add_image_size( 'cerenna-hero', 1440, 900, true );
	add_image_size( 'cerenna-product', 600, 800, true );
	add_image_size( 'cerenna-product-thumb', 300, 400, true );
	add_image_size( 'cerenna-category', 600, 600, true );

	// Nav menus
	register_nav_menus( [
		'primary' => __( 'Menu Principal', 'cerenna' ),
		'footer'  => __( 'Menu do Rodapé', 'cerenna' ),
	] );

	// WooCommerce
	add_theme_support( 'woocommerce', [
		'thumbnail_image_width' => 600,
		'single_image_width'    => 900,
		'product_grid'          => [
			'default_rows'    => 3,
			'min_rows'        => 1,
			'default_columns' => 4,
			'min_columns'     => 1,
			'max_columns'     => 6,
		],
	] );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

} );

/* ─── Widget Areas ─── */
add_action( 'widgets_init', function () {
	register_sidebar( [
		'name'          => __( 'Sidebar da Loja', 'cerenna' ),
		'id'            => 'shop-sidebar',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	] );
} );

/* ─── Document title separator ─── */
add_filter( 'document_title_separator', fn() => '—' );
