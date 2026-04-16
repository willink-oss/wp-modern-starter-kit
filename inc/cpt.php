<?php
/**
 * Custom Post Type (CPT) and Taxonomy registration.
 *
 * Copy and un-comment the template below for each CPT your project needs.
 * Rename all occurrences of "project_item" / "project_items" / "project-items"
 * to match your actual post type slug.
 *
 * @package WP_Modern_Starter_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom post types.
 *
 * Template — copy, rename slugs, and un-comment to activate.
 */
function wp_modern_starter_kit_register_post_types() {

	/*
	 * ----------------------------------------------------------------
	 * CPT: project_item  (rename to your slug)
	 * ----------------------------------------------------------------
	 *
	 * register_post_type(
	 *     'project_item',
	 *     array(
	 *         'label'               => __( 'Project Items', 'wp-modern-starter-kit' ),
	 *         'labels'              => array(
	 *             'name'          => __( 'Project Items', 'wp-modern-starter-kit' ),
	 *             'singular_name' => __( 'Project Item', 'wp-modern-starter-kit' ),
	 *             'add_new_item'  => __( 'Add New Project Item', 'wp-modern-starter-kit' ),
	 *             'edit_item'     => __( 'Edit Project Item', 'wp-modern-starter-kit' ),
	 *         ),
	 *         'public'              => true,
	 *         'publicly_queryable'  => true,
	 *         'show_ui'             => true,
	 *         'show_in_menu'        => true,
	 *         'show_in_rest'        => true,
	 *         'menu_position'       => 5,
	 *         'menu_icon'           => 'dashicons-portfolio',
	 *         'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	 *         'has_archive'         => true,
	 *         'rewrite'             => array( 'slug' => 'project-items', 'with_front' => false ),
	 *     )
	 * );
	 */
}
add_action( 'init', 'wp_modern_starter_kit_register_post_types' );

/**
 * Register custom taxonomies.
 *
 * Template — copy, rename slugs, and un-comment to activate.
 */
function wp_modern_starter_kit_register_taxonomies() {

	/*
	 * ----------------------------------------------------------------
	 * Taxonomy: project_category  (rename to your slug)
	 * ----------------------------------------------------------------
	 *
	 * register_taxonomy(
	 *     'project_category',
	 *     array( 'project_item' ),   // post type(s) this taxonomy applies to
	 *     array(
	 *         'label'             => __( 'Project Categories', 'wp-modern-starter-kit' ),
	 *         'labels'            => array(
	 *             'name'          => __( 'Project Categories', 'wp-modern-starter-kit' ),
	 *             'singular_name' => __( 'Project Category', 'wp-modern-starter-kit' ),
	 *         ),
	 *         'hierarchical'      => true,
	 *         'public'            => true,
	 *         'show_in_rest'      => true,
	 *         'rewrite'           => array( 'slug' => 'project-category' ),
	 *     )
	 * );
	 */
}
add_action( 'init', 'wp_modern_starter_kit_register_taxonomies' );
