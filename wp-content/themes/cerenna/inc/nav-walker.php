<?php
/**
 * Custom Nav Walker — dropdown support
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;

class Cerenna_Nav_Walker extends Walker_Nav_Menu {

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$classes = empty( $item->classes ) ? [] : (array) $item->classes;
		$has_sub = in_array( 'menu-item-has-children', $classes, true );

		$class_names  = 'primary-nav__item';
		$class_names .= $has_sub ? ' primary-nav__item--has-dropdown' : '';
		if ( in_array( 'current-menu-item', $classes, true ) ) {
			$class_names .= ' primary-nav__item--current';
		}

		$output .= '<li class="' . esc_attr( $class_names ) . '">';

		$atts          = [];
		$atts['href']  = ! empty( $item->url ) ? $item->url : '#';
		$atts['class'] = 'primary-nav__link';
		if ( in_array( 'current-menu-item', $classes, true ) ) {
			$atts['class']       .= ' active';
			$atts['aria-current'] = 'page';
		}
		if ( $has_sub ) {
			$atts['aria-haspopup']  = 'true';
			$atts['aria-expanded']  = 'false';
		}

		$attr_str = '';
		foreach ( $atts as $attr => $value ) {
			$attr_str .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
		}

		$title   = apply_filters( 'the_title', $item->title, $item->ID );
		$output .= '<a' . $attr_str . '>' . esc_html( $title ) . '</a>';
	}

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="primary-nav__submenu">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
