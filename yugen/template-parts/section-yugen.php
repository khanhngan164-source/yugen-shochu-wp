<?php
/**
 * 一 — Yūgen.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$kanji   = (string) yugen_field( 'yugen_kanji' );
$kana    = (string) yugen_field( 'yugen_kana' );
$eyebrow = (string) yugen_field( 'yugen_eyebrow' );
$title   = (string) yugen_field( 'yugen_title' );
$text    = (string) yugen_field( 'yugen_text' );

if ( ! $title && ! $text ) {
	return;
}
?>
<section id="yugen" class="yugen">
	<?php if ( $kanji || $kana ) : ?>
		<div class="yugen__mark">
			<?php if ( $kanji ) : ?>
				<p class="vt jp yugen__kanji" lang="ja"><?php echo esc_html( $kanji ); ?></p>
			<?php endif; ?>
			<?php if ( $kana ) : ?>
				<p class="vt jp yugen__kana" lang="ja"><?php echo esc_html( $kana ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="yugen__text">
		<?php if ( $eyebrow ) : ?>
			<p class="eyebrow"><?php echo yugen_ja( $eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<?php endif; ?>
		<?php if ( $title ) : ?>
			<h2 class="display h2"><?php echo yugen_accent( $title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<?php endif; ?>
		<?php if ( $text ) : ?>
			<p class="body"><?php echo yugen_lines( $text ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<?php endif; ?>
	</div>
</section>
