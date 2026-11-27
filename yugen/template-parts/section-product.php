<?php
/**
 * 三 — The shochu. Spec table rows are fixed fields: a row is printed only
 * when its value is filled. There is deliberately no price field.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$img_id  = (int) yugen_field( 'product_image' );
$alt     = yugen_alt( $img_id, (string) yugen_field( 'product_image_alt' ) );
$eyebrow = (string) yugen_field( 'product_eyebrow' );
$title   = (string) yugen_field( 'product_title' );
$lead    = (string) yugen_field( 'product_lead' );

$rows = array();
foreach ( array( 'category', 'base', 'distillery', 'crafted', 'madefor', 'abv', 'volume' ) as $key ) {
	$row = yugen_group( 'spec_' . $key, array( 'label', 'value' ) );
	if ( '' !== $row['value'] ) {
		$rows[] = $row;
	}
}
?>
<section id="shochu" class="product">
	<div class="container">
		<?php
		echo yugen_image( // phpcs:ignore WordPress.Security.EscapeOutput
			$img_id,
			'bottle_black.jpg',
			array(
				'class'    => 'product__img',
				'alt'      => $alt,
				'sizes'    => '(max-width: 760px) 100vw, 520px',
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
		?>
		<div class="product__text">
			<?php if ( $eyebrow ) : ?>
				<p class="eyebrow"><?php echo yugen_ja( $eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="display h2"><?php echo yugen_accent( $title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<?php endif; ?>
			<?php if ( $lead ) : ?>
				<p class="product__lead"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>
			<?php if ( $rows ) : ?>
				<dl class="specs">
					<?php foreach ( $rows as $row ) : ?>
						<dt><?php echo yugen_ja( $row['label'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></dt>
						<dd><?php echo yugen_ja( $row['value'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></dd>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		</div>
	</div>
</section>
