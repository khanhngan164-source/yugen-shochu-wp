<?php
/**
 * Fallback template. The site is a one-page home; anything else is a simple list.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="page-simple container" tabindex="-1">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'prose' ); ?>>
				<h2 class="display h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p class="body"><?php echo esc_html( yugen_t( 'not_found' ) ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
