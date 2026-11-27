<?php
/**
 * Small helpers used by templates.
 *
 * Rule of thumb for templates: every field may be empty, and an empty field
 * hides its element (or the whole row). Nothing is ever printed unescaped.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

/**
 * Current language slug ('en' or 'vi').
 */
function yugen_lang(): string {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language();
		if ( $lang ) {
			return $lang;
		}
	}
	return str_starts_with( get_locale(), 'vi' ) ? 'vi' : 'en';
}

/**
 * ID of the home page in the current language. All editable copy lives there,
 * so staff edit one page per language.
 */
function yugen_home_id(): int {
	$id = (int) get_option( 'page_on_front' );
	if ( $id && function_exists( 'pll_get_post' ) ) {
		$tr = pll_get_post( $id, yugen_lang() );
		if ( $tr ) {
			$id = (int) $tr;
		}
	}
	return $id;
}

/**
 * Read an ACF field from the current-language home page.
 *
 * @param string $name Field name.
 * @return mixed Field value, or '' when ACF is missing / field empty.
 */
function yugen_field( string $name ) {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}
	$value = get_field( $name, yugen_home_id() );
	return null === $value || false === $value ? '' : $value;
}

/**
 * Read a theme mod (Customizer) with a default.
 */
function yugen_mod( string $key, $default = '' ) {
	$v = get_theme_mod( $key, $default );
	return ( '' === $v || null === $v ) ? $default : $v;
}

/**
 * Fixed interface strings (screen-reader labels etc.). These are technical,
 * not marketing copy, so they live in code rather than in the admin.
 */
function yugen_t( string $key ): string {
	static $strings = array(
		'en' => array(
			'home'       => 'Yugen Shochu — home',
			'nav_main'   => 'Main',
			'nav_footer' => 'Footer',
			'menu_open'  => 'Open menu',
			'menu_close' => 'Close menu',
			'lang'       => 'Language',
			'legal'      => 'No online sale. For guests aged 18 and over.',
			'skip'       => 'Skip to content',
			'not_found'  => 'This page could not be found.',
			'back_home'  => 'Back to home',
		),
		'vi' => array(
			'home'       => 'Yugen Shochu — trang chủ',
			'nav_main'   => 'Menu chính',
			'nav_footer' => 'Chân trang',
			'menu_open'  => 'Mở menu',
			'menu_close' => 'Đóng menu',
			'lang'       => 'Ngôn ngữ',
			'legal'      => 'Không bán online. Chỉ dành cho người từ 18 tuổi trở lên.',
			'skip'       => 'Bỏ qua, đến nội dung',
			'not_found'  => 'Không tìm thấy trang này.',
			'back_home'  => 'Về trang chủ',
		),
	);
	$lang = isset( $strings[ yugen_lang() ] ) ? yugen_lang() : 'en';
	return $strings[ $lang ][ $key ] ?? $key;
}

/**
 * URL of the current-language home page.
 */
function yugen_home_url(): string {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

/**
 * Link to a home-page section. On the home page it is a bare #anchor; on any
 * other page it goes back to the home page of the same language.
 */
function yugen_anchor( string $id ): string {
	return ( is_front_page() ? '' : yugen_home_url() ) . '#' . $id;
}

/**
 * Phone number as displayed, and as a tel: link.
 */
function yugen_phone(): string {
	return (string) yugen_mod( 'yugen_phone', '+84 35 683 1778' );
}
function yugen_tel(): string {
	$digits = preg_replace( '/[^0-9+]/', '', yugen_phone() );
	return $digits ? 'tel:' . $digits : '';
}

/**
 * Allow only <em> and <br> in headings (used for the pink accent word).
 */
function yugen_kses_title( string $text ): string {
	return wp_kses(
		$text,
		array(
			'em' => array(),
			'br' => array(),
		)
	);
}

/**
 * Escape a multi-line plain text field, keeping line breaks.
 */
function yugen_lines( string $text ): string {
	return nl2br( esc_html( $text ), false );
}

/**
 * Print an attachment image with srcset, or a theme fallback file.
 *
 * @param int    $id       Attachment ID (0 for none).
 * @param string $fallback Path under assets/img/ used when $id is empty.
 * @param array  $attrs    HTML attributes (alt, class, sizes, loading, fetchpriority...).
 */
function yugen_image( int $id, string $fallback, array $attrs = array() ): string {
	$attrs = array_merge( array( 'alt' => '' ), $attrs );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, 'full', false, $attrs );
	}
	if ( ! $fallback ) {
		return '';
	}
	$path = YUGEN_DIR . '/assets/img/' . $fallback;
	$size = is_readable( $path ) ? wp_getimagesize( $path ) : false;
	$html = '<img src="' . esc_url( YUGEN_URI . '/assets/img/' . $fallback ) . '"';
	if ( $size ) {
		$html .= ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
	}
	foreach ( $attrs as $k => $v ) {
		if ( 'sizes' === $k ) {
			continue;
		}
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . '>';
}

/**
 * Logo <img>. $variant is 'green' (Site Identity logo) or 'white' (Customizer).
 * Works with PNG, JPG, WebP or SVG uploads. Falls back to the demo wordmarks.
 */
function yugen_logo( string $variant = 'green', array $attrs = array() ): string {
	$id    = 'white' === $variant ? (int) get_theme_mod( 'yugen_logo_white' ) : (int) get_theme_mod( 'custom_logo' );
	$attrs = array_merge(
		array(
			'alt'      => 'Yugen',
			'decoding' => 'async',
		),
		$attrs
	);
	if ( $id && 'image/svg+xml' === get_post_mime_type( $id ) ) {
		// SVGs have no intermediate sizes; print the file directly.
		$html = '<img src="' . esc_url( wp_get_attachment_url( $id ) ) . '"';
		$meta = wp_get_attachment_metadata( $id );
		if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
			$html .= ' width="' . (int) $meta['width'] . '" height="' . (int) $meta['height'] . '"';
		}
		foreach ( $attrs as $k => $v ) {
			if ( 'sizes' !== $k ) {
				$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
			}
		}
		return $html . '>';
	}
	return yugen_image( $id, 'white' === $variant ? 'wordmark_white.png' : 'wordmark_green.png', $attrs );
}

/**
 * Alt text: the page-specific (translated) alt if set, else the media library alt.
 */
function yugen_alt( int $image_id, string $override ): string {
	if ( '' !== trim( $override ) ) {
		return $override;
	}
	return $image_id ? (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
}

/**
 * Escape text and wrap runs of Japanese characters in <span lang="ja">
 * (e.g. "二　Heritage · 福岡"), so screen readers pronounce them correctly.
 */
function yugen_ja( string $text ): string {
	$html = esc_html( $text );
	return (string) preg_replace(
		'/([\x{3040}-\x{30FF}\x{3400}-\x{4DBF}\x{4E00}-\x{9FFF}][\x{3000}-\x{30FF}\x{3400}-\x{4DBF}\x{4E00}-\x{9FFF}\x{FF00}-\x{FFEF}]*)/u',
		'<span lang="ja">$1</span>',
		$html
	);
}
