<?php
/**
 * Theme supports and image handling.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'style', 'script', 'gallery', 'caption', 'search-form' ) );
		add_theme_support( 'responsive-embeds' );
		// Green logo. Flexible in both directions so the cropper can be skipped (needed for SVG).
		add_theme_support(
			'custom-logo',
			array(
				'width'                => 920,
				'height'               => 210,
				'flex-width'           => true,
				'flex-height'          => true,
				'unlink-homepage-logo' => false,
			)
		);
		// No block patterns or editor colour noise: the design lives in the theme.
		remove_theme_support( 'core-block-patterns' );
	}
);

/**
 * Serve WebP for generated image sizes when the server can make them.
 * The original upload is kept as-is; srcset points browsers to the WebP sizes.
 */
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			$formats['image/jpeg'] = 'image/webp';
			$formats['image/png']  = 'image/webp';
		}
		return $formats;
	}
);

/**
 * Extra sizes tuned to how the bottle shots are displayed
 * (hero ≈ 240px wide at 680px tall; product ≈ 520px wide, cover).
 */
add_action(
	'after_setup_theme',
	function () {
		add_image_size( 'yugen-480', 480, 0 );
		add_image_size( 'yugen-1040', 1040, 0 );
	}
);

/**
 * Only administrators may upload SVG (Safe SVG sanitises the file on upload).
 */
add_filter(
	'upload_mimes',
	function ( $mimes ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			unset( $mimes['svg'], $mimes['svgz'] );
		}
		return $mimes;
	},
	99
);
// Same rule through Safe SVG's own permission check (it re-adds SVG during uploads).
add_filter( 'safe_svg_current_user_can_upload', fn( $can ) => $can && current_user_can( 'manage_options' ) );
