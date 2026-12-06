<?php
/**
 * Replace the About page's content with the theme's "About Page" pattern
 * (introduction, About me, signature and calligraphy).
 *
 * The previous content is kept as a revision (Page → Revisions in the
 * editor), so this can be undone.
 *
 * Run in the LocalWP site shell:
 *
 *   wp eval-file "C:\Users\YOU\dharmacopoeia\tools\apply-about-page.php"
 *
 * @package Dharmacopoeia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Run this with WP-CLI: wp eval-file apply-about-page.php\n" );
}

$dh_say = function ( $msg ) {
	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::log( $msg );
	} else {
		echo esc_html( $msg ) . "\n";
	}
};

$dh_pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'dharmacopoeia/about-page' );
if ( ! $dh_pattern ) {
	$dh_say( 'The About Page pattern was not found. Is the Dharmacopoeia theme active and up to date?' );
	return;
}

$dh_page = get_page_by_path( 'about' );
if ( ! $dh_page ) {
	$dh_say( 'No page with the slug "about" exists. Run tools/setup-site.php first.' );
	return;
}

wp_save_post_revision( $dh_page->ID );
$dh_result = wp_update_post(
	array(
		'ID'           => $dh_page->ID,
		'post_content' => $dh_pattern['content'],
	),
	true
);

if ( is_wp_error( $dh_result ) ) {
	$dh_say( 'Could not update the About page: ' . $dh_result->get_error_message() );
	return;
}
$dh_say( 'Updated the About page. The previous version is saved as a revision.' );
