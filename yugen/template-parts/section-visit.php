<?php
/**
 * 六 — Visit + Follow.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = (string) yugen_field( 'visit_eyebrow' );
$name      = (string) yugen_field( 'visit_name' );
$address   = (string) yugen_field( 'visit_address' );
$btn       = (string) yugen_field( 'visit_btn' );
$f_eyebrow = (string) yugen_field( 'follow_eyebrow' );
$f_title   = (string) yugen_field( 'follow_title' );
$fine      = (string) yugen_field( 'visit_fineprint' );
$tel       = yugen_tel();
$ig        = (string) yugen_mod( 'yugen_instagram', 'https://www.instagram.com/yugen.shochu/' );
$ig_label  = (string) yugen_mod( 'yugen_instagram_handle', '@yugen.shochu' );
$fb        = (string) yugen_mod( 'yugen_facebook', 'https://www.facebook.com/people/Yugen-Shochu/100090767547781/' );
$fb_label  = (string) yugen_mod( 'yugen_facebook_label', 'Yugen Shochu' );
?>
<section id="visit" class="visit t-paper">
	<div class="container">
		<div class="panel">
			<?php if ( $eyebrow ) : ?>
				<p class="eyebrow"><?php echo yugen_ja( $eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( $name ) : ?>
				<h3 class="display h3"><?php echo esc_html( $name ); ?></h3>
			<?php endif; ?>
			<?php if ( $address || $tel ) : ?>
				<p class="body">
					<?php echo yugen_lines( $address ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $tel ) : ?>
						<?php echo $address ? '<br>' : ''; ?><a href="<?php echo esc_url( $tel, array( 'tel' ) ); ?>"><?php echo esc_html( yugen_phone() ); ?></a>
					<?php endif; ?>
				</p>
			<?php endif; ?>
			<?php if ( $btn && $tel ) : ?>
				<a href="<?php echo esc_url( $tel, array( 'tel' ) ); ?>" class="btn btn--solid"><?php echo esc_html( $btn ); ?></a>
			<?php endif; ?>
		</div>
		<div class="panel">
			<?php if ( $f_eyebrow ) : ?>
				<p class="eyebrow"><?php echo yugen_ja( $f_eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( $f_title ) : ?>
				<h3 class="display h3"><?php echo esc_html( $f_title ); ?></h3>
			<?php endif; ?>
			<?php if ( $ig || $fb ) : ?>
				<p class="body">
					<?php if ( $ig ) : ?>
						Instagram <a href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $ig_label ); ?></a>
					<?php endif; ?>
					<?php if ( $fb ) : ?>
						<?php echo $ig ? '<br>' : ''; ?>Facebook <a href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $fb_label ); ?></a>
					<?php endif; ?>
				</p>
			<?php endif; ?>
			<?php if ( $fine ) : ?>
				<p class="fineprint"><?php echo esc_html( $fine ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
