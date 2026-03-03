<?php
/**
 * Homepage helper functions
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get hero images for the slider.
 * Replace these URLs with your own uploaded images.
 */
function cerenna_get_hero_images() {
	return apply_filters( 'cerenna_hero_images', [
		[
			'url' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=1440&h=900&fit=crop',
			'alt' => 'Cerenna — Moda Feminina Premium',
		],
		[
			'url' => 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=1440&h=900&fit=crop',
			'alt' => 'Cerenna — Versatilidade Feminina',
		],
		[
			'url' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=1440&h=900&fit=crop',
			'alt' => 'Cerenna — Nova Coleção',
		],
	] );
}

/**
 * Render a WooCommerce product grid by type.
 *
 * @param string $type    'featured', 'on_sale', 'recent', 'best_selling'
 * @param int    $limit   Number of products
 * @param int    $columns Grid columns
 */
function cerenna_product_section( $type = 'recent', $limit = 8, $columns = 4 ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$shortcode_map = [
		'featured'     => "[products limit=\"{$limit}\" columns=\"{$columns}\" visibility=\"featured\"]",
		'on_sale'      => "[sale_products limit=\"{$limit}\" columns=\"{$columns}\"]",
		'recent'       => "[recent_products limit=\"{$limit}\" columns=\"{$columns}\"]",
		'best_selling' => "[best_selling_products limit=\"{$limit}\" columns=\"{$columns}\"]",
	];

	$shortcode = $shortcode_map[ $type ] ?? $shortcode_map['recent'];
	echo do_shortcode( $shortcode );
}

/**
 * Get product categories with thumbnails.
 *
 * @param int $limit Number of categories
 * @return array
 */
function cerenna_get_product_categories( $limit = 4 ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return [];
	}

	$terms = get_terms( [
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => $limit,
		'exclude'    => [ get_option( 'default_product_cat' ) ], // exclude "Uncategorized"
		'orderby'    => 'count',
		'order'      => 'DESC',
	] );

	if ( is_wp_error( $terms ) ) {
		return [];
	}

	$categories = [];
	foreach ( $terms as $term ) {
		$thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
		$categories[] = [
			'name'  => $term->name,
			'url'   => get_term_link( $term ),
			'image' => $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'cerenna-category' ) : '',
			'count' => $term->count,
		];
	}

	return $categories;
}

/**
 * Static testimonials (replace with real reviews or plugin data).
 */
function cerenna_get_testimonials() {
	return apply_filters( 'cerenna_testimonials', [
		[
			'name'   => 'Amanda S.',
			'city'   => 'São Paulo - SP',
			'text'   => 'Amei a qualidade das peças! O tecido é maravilhoso e o caimento é perfeito. Com certeza vou comprar mais.',
			'stars'  => 5,
		],
		[
			'name'   => 'Carolina M.',
			'city'   => 'Florianópolis - SC',
			'text'   => 'Entrega super rápida e a embalagem é linda. As peças são ainda mais bonitas pessoalmente. Recomendo demais!',
			'stars'  => 5,
		],
		[
			'name'   => 'Juliana R.',
			'city'   => 'Curitiba - PR',
			'text'   => 'Encontrei a Cerenna pelo Instagram e me apaixonei. Moda sofisticada a preço justo. Virei cliente fiel!',
			'stars'  => 5,
		],
	] );
}
