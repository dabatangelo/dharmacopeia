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

/**
 * Fall back to the theme's own logo when no Site Logo is set.
 *
 * The Site Logo is a Media Library image saved in the database, and it can
 * go missing when the site is copied (LocalWP -> staging -> live). Without
 * this, the header would show no logo at all. Choosing a logo in the editor
 * still takes priority.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Block data.
 * @return string
 */
function dharmacopoeia_site_logo_fallback( $block_content, $block ) {
	if ( '' !== trim( $block_content ) ) {
		return $block_content;
	}
	$width = isset( $block['attrs']['width'] ) ? (int) $block['attrs']['width'] : 120;
	return sprintf(
		'<div class="wp-block-site-logo"><a href="%1$s" class="custom-logo-link" rel="home"><img src="%2$s" class="custom-logo" width="%3$d" height="%3$d" alt="%4$s" /></a></div>',
		esc_url( home_url( '/' ) ),
		esc_url( get_theme_file_uri( 'assets/images/logo.png' ) ),
		$width,
		esc_attr( get_bloginfo( 'name' ) )
	);
}
add_filter( 'render_block_core/site-logo', 'dharmacopoeia_site_logo_fallback', 10, 2 );

/**
 * Use the theme's logo as the browser-tab icon when no Site Icon is set.
 */
function dharmacopoeia_site_icon_fallback() {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" href="%s" type="image/png" />' . "\n",
		esc_url( get_theme_file_uri( 'assets/images/logo.png' ) )
	);
}
add_action( 'wp_head', 'dharmacopoeia_site_icon_fallback' );
