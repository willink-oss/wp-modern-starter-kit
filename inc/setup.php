<?php
/**
 * Theme setup and script/style enqueue.
 *
 * @package WP_Modern_Starter_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue scripts and styles.
 */
function wp_modern_starter_kit_scripts() {
	$style_path = get_template_directory() . '/dist/style.css';
	$style_uri  = get_template_directory_uri() . '/dist/style.css';

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style(
			'wp-modern-starter-kit-style',
			$style_uri,
			array(),
			filemtime( $style_path )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'wp_modern_starter_kit_scripts' );

/**
 * Theme setup.
 */
function wp_modern_starter_kit_setup() {
	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Add support for HTML5 markup.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' )
	);
}
add_action( 'after_setup_theme', 'wp_modern_starter_kit_setup' );
