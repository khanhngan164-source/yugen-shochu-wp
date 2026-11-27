<?php
/**
 * Footer: pattern strip, brand, social links, legal line.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$ig       = (string) yugen_mod( 'yugen_instagram', 'https://www.instagram.com/yugen.shochu/' );
$fb       = (string) yugen_mod( 'yugen_facebook', 'https://www.facebook.com/people/Yugen-Shochu/100090767547781/' );
$tagline  = (string) yugen_field( 'footer_tagline' );
$line     = (string) yugen_field( 'footer_line' );
$legal    = trim( (string) yugen_field( 'footer_legal' ) );
$importer = trim( (string) yugen_field( 'footer_importer' ) );
$visit    = (string) yugen_field( 'nav_visit' );
if ( '' === $legal ) {
	$legal = yugen_t( 'legal' ); // The legal line can never disappear.
}
?>
<div class="footer-strip t-green" aria-hidden="true"></div>
<footer class="site-footer">
	<div class="container top">
		<div class="brand">
			<?php echo yugen_logo( 'white', array( 'alt' => 'Yugen', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 140px, 180px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $tagline ) : ?>
				<p class="tag"><?php echo esc_html( $tagline ); ?></p>
			<?php endif; ?>
			<?php if ( $line ) : ?>
				<p><?php echo esc_html( $line ); ?></p>
			<?php endif; ?>
		</div>
		<nav aria-label="<?php echo esc_attr( yugen_t( 'nav_footer' ) ); ?>">
			<?php if ( $ig ) : ?>
				<a href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener">Instagram</a>
			<?php endif; ?>
			<?php if ( $fb ) : ?>
				<a href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener">Facebook</a>
			<?php endif; ?>
			<?php if ( $visit ) : ?>
				<a href="<?php echo esc_url( yugen_anchor( 'visit' ) ); ?>"><?php echo esc_html( $visit ); ?></a>
			<?php endif; ?>
		</nav>
	</div>
	<div class="container bottom">
		<span><?php echo esc_html( $legal ); ?></span>
		<?php if ( $importer ) : ?>
			<span class="importer"><?php echo yugen_lines( $importer ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?></span>
		<?php endif; ?>
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Yugen Shochu</span>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
