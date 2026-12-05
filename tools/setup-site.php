<?php
/**
 * One-time site setup for Dharmacopoeia. Safe to run more than once:
 * anything that already exists is left alone.
 *
 * Run in the LocalWP site shell (right-click the site > Open site shell):
 *
 *   wp eval-file "C:\Users\YOU\dharmacopoeia\tools\setup-site.php"
 *
 * Add the word samples at the end to also create three sample posts:
 *
 *   wp eval-file "C:\Users\YOU\dharmacopoeia\tools\setup-site.php" samples
 *
 * What it does:
 * - Activates the Dharmacopoeia theme
 * - Sets the site title, tagline and "post name" permalinks
 * - Creates the Home, Writings, About and Contact pages (if missing)
 * - Uses Home as the front page and Writings as the blog page
 * - Imports the theme logo and sets it as the site logo (if none is set)
 * - Creates the "Primary" menu: Writings, About, Contact (if missing)
 *
 * No Shop page is created: WooCommerce makes its own when installed.
 *
 * @package Dharmacopoeia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Run this with WP-CLI: wp eval-file setup-site.php\n" );
}

$dh_args         = isset( $args ) ? (array) $args : array();
$dh_with_samples = in_array( 'samples', $dh_args, true );

function dh_log( $msg ) {
	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::log( $msg );
	} else {
		echo esc_html( $msg ) . "\n";
	}
}

/**
 * Create a page unless one with this slug exists. Returns the page ID.
 */
function dh_page( $title, $slug, $content = '' ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		dh_log( "Page already exists: {$title}" );
		return $existing->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		dh_log( "Could not create {$title}: " . $id->get_error_message() );
		return 0;
	}
	dh_log( "Created page: {$title}" );
	return $id;
}

// 1. Theme.
if ( 'dharmacopoeia' !== get_stylesheet() ) {
	if ( ! wp_get_theme( 'dharmacopoeia' )->exists() ) {
		dh_log( 'The dharmacopoeia theme is not installed in wp-content/themes. Stopping.' );
		return;
	}
	switch_theme( 'dharmacopoeia' );
	dh_log( 'Activated the Dharmacopoeia theme.' );
}

// 2. Site identity and permalinks.
update_option( 'blogname', 'Dharmacopoeia' );
update_option( 'blogdescription', "nothing ain't so bad" );
if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
	update_option( 'permalink_structure', '/%postname%/' );
	dh_log( 'Set permalinks to /post-name/.' );
}

// 3. Pages.
$home_id     = dh_page( 'Home', 'home' );
$writings_id = dh_page( 'Writings', 'writings' );
$about_id    = dh_page(
	'About',
	'about',
	"<!-- wp:paragraph -->\n<p>Dharmacopoeia is a quiet corner for writing on mindfulness, impermanence and the ordinary moments that turn out to matter.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Replace this text with your own story.</p>\n<!-- /wp:paragraph -->"
);
$contact_id  = dh_page(
	'Contact',
	'contact',
	"<!-- wp:paragraph -->\n<p>I'd love to hear from you. The best way to reach me is by email:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph {\"fontSize\":\"large\"} -->\n<p class=\"has-large-font-size\"><a href=\"mailto:hello@example.com\">hello@example.com</a></p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph {\"textColor\":\"muted\",\"fontSize\":\"small\"} -->\n<p class=\"has-muted-color has-text-color has-small-font-size\">Replace the address above with your own (edit this page in the dashboard).</p>\n<!-- /wp:paragraph -->"
);

// 4. Front page and blog page.
if ( $home_id && $writings_id ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
	update_option( 'page_for_posts', $writings_id );
	dh_log( 'Home is the front page; Writings is the blog page.' );
}

// 5. Site logo.
if ( ! get_theme_mod( 'custom_logo' ) ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( 'dharmacopoeia-logo.png' );
	copy( get_theme_file_path( 'assets/images/logo.png' ), $tmp );
	$logo_id = media_handle_sideload(
		array(
			'name'     => 'dharmacopoeia-logo.png',
			'tmp_name' => $tmp,
		),
		0,
		'Dharmacopoeia logo'
	);
	if ( is_wp_error( $logo_id ) ) {
		dh_log( 'Could not import the logo: ' . $logo_id->get_error_message() );
	} else {
		set_theme_mod( 'custom_logo', $logo_id );
		update_option( 'site_logo', $logo_id );
		dh_log( 'Imported the logo and set it as the site logo.' );
	}
} else {
	dh_log( 'A site logo is already set; left it alone.' );
}

// 6. Primary menu (used by both headers).
$menus = get_posts(
	array(
		'post_type'   => 'wp_navigation',
		'title'       => 'Primary',
		'post_status' => 'publish',
		'numberposts' => 1,
	)
);
if ( $menus ) {
	dh_log( 'Primary menu already exists.' );
} else {
	$link = function ( $label, $id ) {
		return sprintf(
			'<!-- wp:navigation-link %s /-->',
			wp_json_encode(
				array(
					'label' => $label,
					'type'  => 'page',
					'id'    => $id,
					'url'   => get_permalink( $id ),
					'kind'  => 'post-type',
				)
			)
		);
	};
	wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => 'Primary',
			'post_content' => implode(
				"\n",
				array(
					$link( 'Writings', $writings_id ),
					$link( 'About', $about_id ),
					$link( 'Contact', $contact_id ),
				)
			),
		)
	);
	dh_log( 'Created the Primary menu: Writings, About, Contact.' );
}

// 7. Optional sample posts.
if ( $dh_with_samples ) {
	$cat     = term_exists( 'Practice', 'category' );
	$cat_id  = $cat ? (int) $cat['term_id'] : (int) wp_insert_term( 'Practice', 'category' )['term_id'];
	$samples = array( 'Sitting with the ordinary', 'The weight of a pebble', 'Now, again' );
	foreach ( $samples as $i => $title ) {
		$found = get_posts(
			array(
				'post_type'   => 'post',
				'title'       => $title,
				'post_status' => 'any',
				'numberposts' => 1,
			)
		);
		if ( $found ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_title'    => $title,
				'post_status'   => 'publish',
				'post_category' => array( $cat_id ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - $i * DAY_IN_SECONDS ),
				'post_content'  => "<!-- wp:paragraph -->\n<p>This is a sample post. Replace it with your own writing, or delete it.</p>\n<!-- /wp:paragraph -->",
			)
		);
		dh_log( "Created sample post: {$title}" );
	}
}

flush_rewrite_rules();
dh_log( 'Done. Visit the site to check it.' );
