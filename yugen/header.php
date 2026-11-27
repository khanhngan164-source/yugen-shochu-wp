<?php
/**
 * Header: <head>, age gate (every page) and sticky site header.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$tel = yugen_tel();
$nav = array(
	'story'    => yugen_field( 'nav_story' ),
	'shochu'   => yugen_field( 'nav_shochu' ),
	'enjoy'    => yugen_field( 'nav_enjoy' ),
	'unveiled' => yugen_field( 'nav_unveiled' ),
	'visit'    => yugen_field( 'nav_visit' ),
);
$nav_cta    = (string) yugen_field( 'nav_cta' );
$header_btn = (string) yugen_field( 'header_btn' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php echo esc_html( yugen_t( 'skip' ) ); ?></a>

<?php get_template_part( 'template-parts/age-gate' ); ?>

<header class="site-header">
	<div class="container">
		<a href="<?php echo esc_url( yugen_home_url() ); ?>" class="logo" aria-label="<?php echo esc_attr( yugen_t( 'home' ) ); ?>"><?php echo yugen_logo( 'green', array( 'alt' => '', 'sizes' => '(max-width: 760px) 96px, 120px', 'fetchpriority' => 'auto' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?></a>
		<nav class="nav" id="main-nav" aria-label="<?php echo esc_attr( yugen_t( 'nav_main' ) ); ?>">
			<?php foreach ( $nav as $id => $label ) : ?>
				<?php if ( $label ) : ?>
					<a href="<?php echo esc_url( yugen_anchor( $id ) ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
			<?php if ( $nav_cta && $tel ) : ?>
				<a href="<?php echo esc_url( $tel, array( 'tel' ) ); ?>" class="nav-cta"><?php echo esc_html( $nav_cta ); ?></a>
			<?php endif; ?>
		</nav>
		<div class="header-actions">
			<?php echo yugen_lang_switcher(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
			<?php if ( $header_btn && $tel ) : ?>
				<a href="<?php echo esc_url( $tel, array( 'tel' ) ); ?>" class="btn btn--solid"><?php echo esc_html( $header_btn ); ?></a>
			<?php endif; ?>
			<button type="button" class="menu-toggle" aria-controls="main-nav" aria-expanded="false" aria-label="<?php echo esc_attr( yugen_t( 'menu_open' ) ); ?>" data-label-open="<?php echo esc_attr( yugen_t( 'menu_open' ) ); ?>" data-label-close="<?php echo esc_attr( yugen_t( 'menu_close' ) ); ?>">
				<svg class="i-open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
				<svg class="i-close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M5 5l14 14M19 5L5 19"/></svg>
			</button>
		</div>
	</div>
</header>
