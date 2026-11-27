<?php
/**
 * Simple content page (e.g. a privacy notice). Same header, footer and age gate.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="page-simple container" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'prose' ); ?>>
			<h1 class="display h2"><?php the_title(); ?></h1>
			<div class="body"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
