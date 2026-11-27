<?php
/**
 * ACF: Local JSON in the theme, and admin notices if ACF is missing.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'acf/settings/save_json', fn() => YUGEN_DIR . '/acf-json' );
add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = YUGEN_DIR . '/acf-json';
		return $paths;
	}
);

/**
 * Field-group editor ("ACF" menu) only on local/development installs,
 * so staff cannot accidentally change the structure on the live site.
 * Content editing is unaffected.
 */
add_filter(
	'acf/settings/show_admin',
	fn() => in_array( wp_get_environment_type(), array( 'local', 'development' ), true )
);

add_action(
	'admin_notices',
	function () {
		if ( function_exists( 'get_field' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p><strong>Yugen:</strong> Cần bật plugin <em>Advanced Custom Fields</em> để sửa nội dung trang chủ.</p></div>';
	}
);

/**
 * Turn "*word*" into the pink accent, keep line breaks. Input is escaped first.
 */
function yugen_accent( string $text ): string {
	$html = esc_html( $text );
	$html = preg_replace( '/\*([^*\n]+)\*/u', '<em class="accent">$1</em>', $html );
	return nl2br( $html, false );
}

/**
 * Group field helper: returns array with given keys (never null).
 */
function yugen_group( string $name, array $keys ): array {
	$g = yugen_field( $name );
	$g = is_array( $g ) ? $g : array();
	$out = array();
	foreach ( $keys as $k ) {
		$out[ $k ] = isset( $g[ $k ] ) ? trim( (string) $g[ $k ] ) : '';
	}
	return $out;
}

/**
 * The home pages are edited only through the ACF tabs, so use the classic
 * edit screen for them: with the block editor the fields end up in a
 * collapsed "Meta Boxes" panel under an empty canvas, which confuses staff.
 */
add_filter(
	'use_block_editor_for_post',
	function ( $use, $post ) {
		if ( $post && 'page-templates/home.php' === get_page_template_slug( $post ) ) {
			return false;
		}
		return $use;
	},
	10,
	2
);
