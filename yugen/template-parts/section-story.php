<?php
/**
 * 二 — Story (heritage / inspiration).
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$cols = array(
	yugen_group( 'story_left', array( 'eyebrow', 'title', 'text' ) ),
	yugen_group( 'story_right', array( 'eyebrow', 'title', 'text' ) ),
);

$render = function ( array $c ) {
	if ( ! $c['title'] && ! $c['text'] ) {
		return;
	}
	echo '<div class="story__col">';
	if ( $c['eyebrow'] ) {
		echo '<p class="eyebrow">' . yugen_ja( $c['eyebrow'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	if ( $c['title'] ) {
		echo '<h3 class="display h3">' . esc_html( $c['title'] ) . '</h3>';
	}
	if ( $c['text'] ) {
		echo '<p class="body">' . yugen_lines( $c['text'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
};

if ( ! array_filter( array_merge( $cols[0], $cols[1] ) ) ) {
	return;
}
?>
<section id="story" class="story">
	<?php $render( $cols[0] ); ?>
	<div class="story__tile t-pink" aria-hidden="true"></div>
	<?php $render( $cols[1] ); ?>
</section>
