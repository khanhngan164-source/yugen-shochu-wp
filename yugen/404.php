<?php
/**
 * 404.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="page-simple page-404 container" tabindex="-1">
	<p class="vt jp hero__vt" lang="ja" aria-hidden="true">幽玄</p>
	<div>
		<p class="eyebrow">404</p>
		<h1 class="display h2"><?php echo esc_html( yugen_t( 'not_found' ) ); ?></h1>
		<p><a class="btn btn--solid" href="<?php echo esc_url( yugen_home_url() ); ?>"><?php echo esc_html( yugen_t( 'back_home' ) ); ?></a></p>
	</div>
</main>
<?php
get_footer();
