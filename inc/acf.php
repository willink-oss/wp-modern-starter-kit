<?php
/**
 * Advanced Custom Fields (ACF) integration.
 *
 * Enables Local JSON — field group definitions are saved as JSON files
 * inside the theme's acf-json/ directory, so they can be version-controlled.
 *
 * Usage:
 *   1. Create / edit field groups in WP Admin > Custom Fields.
 *   2. ACF auto-saves JSON to acf-json/ on every save.
 *   3. Commit the generated .json files alongside your theme.
 *
 * @package WP_Modern_Starter_Kit
 * @see https://www.advancedcustomfields.com/resources/local-json/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Set the save path for ACF Local JSON.
 *
 * @param string $path Default save path.
 * @return string Theme's acf-json directory.
 */
function wp_modern_starter_kit_acf_json_save_point( $path ) {
	return get_template_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'wp_modern_starter_kit_acf_json_save_point' );

/**
 * Add the theme's acf-json directory to ACF's load paths.
 *
 * @param array $paths Default load paths.
 * @return array Updated load paths.
 */
function wp_modern_starter_kit_acf_json_load_point( $paths ) {
	$paths[] = get_template_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'wp_modern_starter_kit_acf_json_load_point' );
