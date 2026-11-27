<?php
/**
 * Styles, scripts, fonts and replaceable patterns.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		$ver = YUGEN_VERSION;
		wp_enqueue_style( 'yugen', YUGEN_URI . '/assets/css/main.css', array(), $ver );
		// @font-face rules (≈3 KB) inlined: one render-blocking request fewer.
		wp_add_inline_style( 'yugen', yugen_font_css() . yugen_pattern_css() );
		wp_enqueue_script( 'yugen', YUGEN_URI . '/assets/js/main.js', array(), $ver, array( 'strategy' => 'defer', 'in_footer' => false ) );
	}
);

/**
 * fonts.css with absolute URLs, for inlining.
 */
function yugen_font_css(): string {
	$css = (string) file_get_contents( YUGEN_DIR . '/assets/css/fonts.css' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return str_replace( 'url(../fonts/', 'url(' . YUGEN_URI . '/assets/fonts/', $css );
}

/**
 * Pattern tiles: Customizer upload if set, otherwise the demo SVG.
 * Output as absolute URLs in CSS custom properties.
 */
function yugen_pattern_css(): string {
	$css = ':root{';
	foreach ( array( 'green', 'pink', 'salmon', 'paper' ) as $tile ) {
		$id  = (int) get_theme_mod( 'yugen_tile_' . $tile );
		$url = $id ? wp_get_attachment_url( $id ) : '';
		if ( ! $url ) {
			$url = YUGEN_URI . '/assets/pattern/tile_' . $tile . '.svg';
		}
		$css .= '--tile-' . $tile . ':url("' . esc_url_raw( $url ) . '");';
	}
	return $css . '}';
}

/**
 * Preload the Latin display face (used by the H1) and the body face of the
 * current language. Shippori Mincho (Japanese) is requested from Google Fonts
 * with only the characters that actually appear on the site (a few KB instead
 * of several MB), loaded without blocking rendering.
 */
add_action(
	'wp_head',
	function () {
		$fonts = array( 'cormorant-garamond-400-latin.woff2' );
		$fonts[] = 'vi' === yugen_lang() ? 'be-vietnam-pro-400-vietnamese.woff2' : 'jost-400-latin.woff2';
		foreach ( $fonts as $f ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( YUGEN_URI . '/assets/fonts/' . $f ) );
		}

		$chars = yugen_jp_chars();
		if ( $chars ) {
			$url = add_query_arg(
				array(
					'family'  => 'Shippori+Mincho:wght@500;700',
					'text'    => rawurlencode( $chars ),
					'display' => 'swap',
				),
				'https://fonts.googleapis.com/css2'
			);
			echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
			echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
			printf( '<link rel="stylesheet" href="%1$s" media="print" onload="this.media=\'all\'"><noscript><link rel="stylesheet" href="%1$s"></noscript>' . "\n", esc_url( $url ) );
		}
	},
	2
);

/**
 * Every Japanese character used on the home pages (both languages) and in the
 * age gate. Cached until a page or the Customizer is saved.
 */
function yugen_jp_chars(): string {
	$cached = get_transient( 'yugen_jp_chars' );
	if ( false !== $cached ) {
		return $cached;
	}
	$text = '本格焼酎福岡幽玄ゆうげん一二三四五六'; // Always available, even before content exists.
	$ids  = array( (int) get_option( 'page_on_front' ) );
	if ( function_exists( 'pll_get_post_translations' ) && $ids[0] ) {
		$ids = array_values( pll_get_post_translations( $ids[0] ) ) ?: $ids;
	}
	foreach ( $ids as $id ) {
		foreach ( (array) get_post_meta( $id ) as $key => $values ) {
			if ( '_' !== $key[0] ) {
				$text .= ' ' . implode( ' ', (array) $values );
			}
		}
	}
	$text .= ' ' . yugen_mod( 'yugen_gate_jp', '本格焼酎' );
	preg_match_all( '/[\x{3000}-\x{30FF}\x{3400}-\x{4DBF}\x{4E00}-\x{9FFF}\x{FF00}-\x{FFEF}]/u', $text, $m );
	// Latin letters/digits too: the "Japanese" card field may hold e.g. "RTD".
	$chars = array_unique( array_merge( $m[0], str_split( 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789' ) ) );
	sort( $chars );
	$chars = implode( '', $chars );
	set_transient( 'yugen_jp_chars', $chars, WEEK_IN_SECONDS );
	return $chars;
}
add_action( 'save_post', fn() => delete_transient( 'yugen_jp_chars' ) );
add_action( 'customize_save_after', fn() => delete_transient( 'yugen_jp_chars' ) );

/**
 * Tiny inline script in <head>: decides before first paint whether the age
 * gate must show, so content never flashes behind it.
 */
add_action(
	'wp_head',
	function () {
		echo "<script>(function(){var ok=false;try{var s=JSON.parse(localStorage.getItem('yugen_age_ok')||'null');ok=!!(s&&s.until>Date.now());}catch(e){}if(!ok&&document.cookie.indexOf('yugen_age_ok=1')>-1){ok=true;}if(!ok){document.documentElement.classList.add('gate-on');}})();</script>\n";
	},
	1
);
