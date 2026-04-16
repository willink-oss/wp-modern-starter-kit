<?php
/**
 * Theme functions and definitions.
 *
 * @package WP_Modern_Starter_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/menus.php';
require_once get_template_directory() . '/inc/cpt.php';

// Load ACF integration only when the plugin is active.
if ( class_exists( 'ACF' ) ) {
	require_once get_template_directory() . '/inc/acf.php';
}
