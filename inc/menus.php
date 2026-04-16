<?php
/**
 * Navigation menu registration.
 *
 * @package WP_Modern_Starter_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register navigation menus.
 */
function wp_modern_starter_kit_register_menus() {
	register_nav_menus(
		array(
			'menu-primary' => esc_html__( 'Primary Navigation', 'wp-modern-starter-kit' ),
			'menu-footer'  => esc_html__( 'Footer Navigation', 'wp-modern-starter-kit' ),
		)
	);
}
add_action( 'after_setup_theme', 'wp_modern_starter_kit_register_menus' );
