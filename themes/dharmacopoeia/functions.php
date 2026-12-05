<?php
/**
 * Dharmacopoeia theme functions.
 *
 * @package Dharmacopoeia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load style.css on the front end and in the editor.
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

function dharmacopoeia_editor_styles() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'dharmacopoeia_editor_styles' );

/**
 * Register a pattern category for the theme's own patterns.
 */
function dharmacopoeia_pattern_categories() {
	register_block_pattern_category(
		'dharmacopoeia',
		array( 'label' => __( 'Dharmacopoeia', 'dharmacopoeia' ) )
	);
}
add_action( 'init', 'dharmacopoeia_pattern_categories' );
