<?php
/**
 * Polylang integration (EN at "/", VN at "/vi/").
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

/**
 * Acts are translated like pages.
 */
add_filter(
	'pll_get_post_types',
	function ( $types, $is_settings ) {
		$types['yugen_act'] = 'yugen_act';
		return $types;
	},
	10,
	2
);

/**
 * EN / VN switch, styled like the demo. Prints nothing without Polylang.
 */
function yugen_lang_switcher(): string {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return '';
	}
	$langs = pll_the_languages(
		array(
			'raw'                    => 1,
			'hide_if_no_translation' => 0,
			'hide_current'           => 0,
		)
	);
	if ( ! is_array( $langs ) || count( $langs ) < 2 ) {
		return '';
	}
	$labels = array(
		'en' => 'EN',
		'vi' => 'VN',
	);
	$links = array();
	foreach ( $langs as $l ) {
		$label   = $labels[ $l['slug'] ] ?? strtoupper( $l['slug'] );
		$current = ! empty( $l['current_lang'] );
		$links[] = sprintf(
			'<a href="%1$s" hreflang="%2$s" lang="%2$s" aria-current="%3$s">%4$s</a>',
			esc_url( $l['url'] ),
			esc_attr( $l['slug'] ),
			$current ? 'true' : 'false',
			esc_html( $label )
		);
	}
	return '<span class="lang" role="group" aria-label="' . esc_attr( yugen_t( 'lang' ) ) . '">' . implode( ' <span aria-hidden="true">/</span> ', $links ) . '</span>';
}

/**
 * Admin notice when Polylang is missing.
 */
add_action(
	'admin_notices',
	function () {
		if ( function_exists( 'pll_the_languages' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>Yugen:</strong> Cần bật plugin <em>Polylang</em> để có bản tiếng Việt và nút EN/VN.</p></div>';
	}
);
