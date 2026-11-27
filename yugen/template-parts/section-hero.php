<?php
/**
 * 0 — Hero.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$vt     = (string) yugen_field( 'hero_vt' );
$kicker = (string) yugen_field( 'hero_kicker' );
$title  = (string) yugen_field( 'hero_title' );
$lead   = (string) yugen_field( 'hero_lead' );
$btn1   = (string) yugen_field( 'hero_btn1' );
$btn2   = (string) yugen_field( 'hero_btn2' );
$img_id = (int) yugen_field( 'hero_image' );
$alt    = yugen_alt( $img_id, (string) yugen_field( 'hero_image_alt' ) );

ob_start();
if ( $btn1 ) {
	printf( '<a href="#shochu" class="btn btn--solid">%s</a>', esc_html( $btn1 ) );
}
if ( $btn2 ) {
	printf( '<a href="#visit" class="btn btn--ghost">%s</a>', esc_html( $btn2 ) );
}
$ctas = ob_get_clean();
?>
<section id="top" class="hero">
	<div class="hero__copy">
		<?php if ( $vt ) : ?>
			<p class="vt jp hero__vt" lang="ja"><?php echo esc_html( $vt ); ?></p>
		<?php endif; ?>
		<div class="hero__inner">
			<div>
				<?php if ( $kicker ) : ?>
					<p class="hero__kicker"><?php echo yugen_ja( $kicker ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<?php endif; ?>
				<?php if ( $title ) : ?>
					<h1 class="display h1"><?php echo yugen_accent( $title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
				<?php endif; ?>
				<?php if ( $lead ) : ?>
					<p class="body hero__lead"><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $ctas ) : ?>
				<div class="hero__ctas"><?php echo $ctas; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</div>
	</div>
	<div class="hero__media">
		<?php
		// LCP image: never lazy, high priority.
		echo yugen_image( // phpcs:ignore WordPress.Security.EscapeOutput
			$img_id,
			'bottle_green.jpg',
			array(
				'alt'           => $alt,
				'sizes'         => '(max-width: 760px) 150px, 240px',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
			)
		);
		?>
	</div>
	<div class="hero__strip t-green" aria-hidden="true"></div>
	<?php if ( $ctas ) : ?>
		<div class="hero__ctas--mobile"><?php echo $ctas; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<?php endif; ?>
</section>
