<?php
/**
 * Cerenna Theme — Functions
 *
 * @package Cerenna
 * @version 2.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'CERENNA_VERSION', '2.0.0' );
define( 'CERENNA_DIR', get_template_directory() );
define( 'CERENNA_URI', get_template_directory_uri() );

/* ─── Includes ─── */
require_once CERENNA_DIR . '/inc/setup.php';
require_once CERENNA_DIR . '/inc/enqueue.php';
require_once CERENNA_DIR . '/inc/nav-walker.php';
require_once CERENNA_DIR . '/inc/woocommerce.php';
require_once CERENNA_DIR . '/inc/homepage-sections.php';
