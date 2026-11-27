<?php
/**
 * 四 — How to enjoy. Up to 6 cards; a card without a name is hidden.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) yugen_field( 'enjoy_eyebrow' );
$title   = (string) yugen_field( 'enjoy_title' );
$intro   = (string) yugen_field( 'enjoy_intro' );

$cards = array();
for ( $i = 1; $i <= 6; $i++ ) {
	$c = yugen_group( 'enjoy_card_' . $i, array( 'jp', 'name', 'text' ) );
	if ( '' !== $c['name'] ) {
		$cards[] = $c;
	}
}
if ( ! $title && ! $cards ) {
	return;
}
?>
<section id="enjoy" class="enjoy container">
	<div class="enjoy__head">
		<div>
			<?php if ( $eyebrow ) : ?>
				<p class="eyebrow"><?php echo yugen_ja( $eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="display h2"><?php echo yugen_accent( $title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php endif; ?>
		</div>
		<?php if ( $intro ) : ?>
			<p><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( $cards ) : ?>
		<ul class="cards" role="list">
			<?php foreach ( $cards as $c ) : ?>
				<li class="card">
					<?php if ( $c['jp'] ) : ?>
						<span class="card__jp" lang="ja"><?php echo esc_html( $c['jp'] ); ?></span>
					<?php endif; ?>
					<h3 class="card__name"><?php echo esc_html( $c['name'] ); ?></h3>
					<?php if ( $c['text'] ) : ?>
						<p class="body-sm"><?php echo esc_html( $c['text'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
