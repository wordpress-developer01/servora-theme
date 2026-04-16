<?php
/**
 * The template for displaying all pages.
 *
 * @package ServoraClassic
 */

get_header();
?>

<!-- Page banner -->
<div class="page-header">
	<div class="container">
		<h1><?php the_title(); ?></h1>
	</div>
</div>

<section style="padding-block: var(--spacing-16);">
	<div class="container">

		<?php while ( have_posts() ) : the_post(); ?>

			<?php get_template_part( 'template-parts/content/content-page' ); ?>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>

		<?php endwhile; ?>

	</div>
</section>

<?php get_footer(); ?>
