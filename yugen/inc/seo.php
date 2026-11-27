<?php
/**
 * SEO without a plugin: title, description and Open Graph per language.
 * hreflang links come from Polylang; the sitemap is core's /wp-sitemap.xml
 * (Polylang adds both languages to it).
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( is_front_page() ) {
			$custom = trim( (string) yugen_field( 'seo_title' ) );
			if ( $custom ) {
				return $custom;
			}
		}
		return $title;
	}
);
add_filter( 'document_title_separator', fn() => '—' );

function yugen_meta_description(): string {
	if ( is_front_page() ) {
		$d = (string) yugen_field( 'seo_description' );
		return $d ? $d : (string) yugen_field( 'hero_lead' );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		return wp_trim_words( $text, 28, '…' );
	}
	return (string) yugen_field( 'seo_description' );
}

add_action(
	'wp_head',
	function () {
		if ( is_404() || is_search() ) {
			echo '<meta name="robots" content="noindex">' . "\n";
		}
		$desc  = trim( wp_strip_all_tags( yugen_meta_description() ) );
		$title = wp_get_document_title();
		$url   = is_front_page() ? yugen_home_url() : ( is_singular() ? get_permalink() : '' );

		$img_id = (int) yugen_field( 'seo_image' );
		if ( ! $img_id ) {
			$img_id = (int) yugen_field( 'hero_image' );
		}
		$img = $img_id ? wp_get_attachment_image_src( $img_id, 'large' ) : false;

		$locales = array(
			'en' => 'en_US',
			'vi' => 'vi_VN',
		);
		$lang    = yugen_lang();

		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		printf( '<meta property="og:type" content="website">' . "\n" );
		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		if ( $desc ) {
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		if ( $url ) {
			printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		}
		printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( $locales[ $lang ] ?? 'en_US' ) );
		foreach ( $locales as $code => $loc ) {
			if ( $code !== $lang ) {
				printf( '<meta property="og:locale:alternate" content="%s">' . "\n", esc_attr( $loc ) );
			}
		}
		if ( $img ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img[0] ) );
			printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $img[1] );
			printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $img[2] );
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="theme-color" content="#08442B">' . "\n";
	},
	3
);

/**
 * Keep Acts and media out of the sitemap (they have no public pages).
 */
add_filter(
	'wp_sitemaps_post_types',
	function ( $types ) {
		unset( $types['yugen_act'], $types['attachment'], $types['post'] );
		return $types;
	}
);
