<?php
/**
 * Dharmacopoeia theme functions.
 *
 * Block themes need very little PHP: design lives in theme.json, layouts in
 * templates/parts/patterns. Keep this file small.
 *
 * @package Dharmacopoeia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup: load style.css inside the block editor too.
 */
function dharmacopoeia_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'dharmacopoeia_setup' );

/**
 * Load style.css on the front end.
 */
function dharmacopoeia_enqueue_styles() {
	wp_enqueue_style(
		'dharmacopoeia-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'dharmacopoeia_enqueue_styles' );

/**
 * Group the theme's patterns under their own inserter category.
 */
function dharmacopoeia_pattern_categories() {
	register_block_pattern_category(
		'dharmacopoeia',
		array( 'label' => __( 'Dharmacopoeia', 'dharmacopoeia' ) )
	);
}
add_action( 'init', 'dharmacopoeia_pattern_categories' );
