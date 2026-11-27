<?php
/**
 * Template Name: Trang chủ Yugen
 *
 * One-page home. Each section is a template part; all copy comes from the
 * ACF fields of this page (one page per language).
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" tabindex="-1">
	<?php
	foreach ( array( 'hero', 'yugen', 'story', 'product', 'enjoy', 'unveiled', 'visit' ) as $part ) {
		get_template_part( 'template-parts/section', $part );
	}
	?>
</main>
<?php
get_footer();
