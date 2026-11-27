<?php
/**
 * 五 — UNVEILED (past experiences). Acts come from the "Acts" post type.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) yugen_field( 'unveiled_eyebrow' );
$title   = (string) yugen_field( 'unveiled_title' );
$btn     = (string) yugen_field( 'unveiled_btn' );
$ig      = (string) yugen_mod( 'yugen_instagram', 'https://www.instagram.com/yugen.shochu/' );
$acts    = yugen_acts();

if ( ! $title && ! $acts ) {
	return;
}
?>
<section id="unveiled" class="unveiled t-salmon">
	<div class="unveiled__box">
		<?php if ( $eyebrow ) : ?>
			<p class="eyebrow"><?php echo yugen_ja( $eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<?php endif; ?>
		<?php echo yugen_logo( 'green', array( 'class' => 'unveiled__wm', 'alt' => 'Yugen', 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 160px, 220px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $title ) : ?>
			<h2 class="display unveiled__title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( $acts ) : ?>
			<ul class="acts" role="list">
				<?php
				foreach ( $acts as $act ) :
					$date = function_exists( 'get_field' ) ? (string) get_field( 'act_date', $act->ID ) : '';
					$text = function_exists( 'get_field' ) ? (string) get_field( 'act_text', $act->ID ) : '';
					?>
					<li class="act">
						<h3 class="act__name"><?php echo esc_html( get_the_title( $act ) ); ?></h3>
						<?php if ( $date ) : ?>
							<p class="act__date"><?php echo esc_html( $date ); ?></p>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="body-sm"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( $btn && $ig ) : ?>
			<a href="<?php echo esc_url( $ig ); ?>" class="btn btn--pink" target="_blank" rel="noopener"><?php echo esc_html( $btn ); ?></a>
		<?php endif; ?>
	</div>
</section>
