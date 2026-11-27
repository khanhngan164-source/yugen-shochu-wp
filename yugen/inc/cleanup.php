<?php
/**
 * Remove default output the site does not need, and basic hardening.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		// Emoji.
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );

		// oEmbed discovery + host JS.
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );

		// Head noise + version disclosure.
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'wp_head', 'feed_links_extra', 3 );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );
	}
);

add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

/**
 * Strip ?ver=<WP version> from core assets (it discloses the WordPress version).
 * Theme assets keep their own version for cache busting.
 */
function yugen_strip_core_ver( $src ) {
	if ( $src && str_contains( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'yugen_strip_core_ver', 9999 );
add_filter( 'script_loader_src', 'yugen_strip_core_ver', 9999 );

/**
 * Front end: drop block-library CSS on the home page (no block content there),
 * plus global styles and classic-theme styles everywhere.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
		if ( is_front_page() ) {
			wp_dequeue_style( 'wp-block-library' );
		}
	},
	100
);
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

/**
 * Do not list user accounts in the sitemap or the public REST API
 * (it would expose admin login names).
 */
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return in_array( $name, array( 'users', 'taxonomies' ), true ) ? false : $provider;
	},
	10,
	2
);
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

/**
 * Author archives (?author=1) also leak login names: send them home.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_author() || is_attachment() ) {
			wp_safe_redirect( yugen_home_url(), 301 );
			exit;
		}
	}
);

/**
 * No comments anywhere.
 */
add_action(
	'init',
	function () {
		foreach ( array( 'post', 'page', 'attachment' ) as $type ) {
			remove_post_type_support( $type, 'comments' );
			remove_post_type_support( $type, 'trackbacks' );
		}
	},
	100
);
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/**
 * Admin: hide menus staff do not need, so the admin stays simple.
 */
add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit.php' );          // Posts (not used).
		remove_menu_page( 'edit-comments.php' ); // Comments.
	},
	999
);
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		$bar->remove_node( 'comments' );
		$bar->remove_node( 'new-post' );
		$bar->remove_node( 'wp-logo' );
	},
	999
);
