<?php
/**
 * The template for displaying archive pages (categories, tags, dates, authors).
 *
 * @package ServoraClassic
 */

get_header();
?>

<!-- Archive header -->
<div class="page-header">
	<div class="container">
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
		<?php the_archive_description( '<p style="color:var(--color-neutral-300); margin-top:1rem; max-width:640px;">', '</p>' ); ?>
	</div>
</div>

<section style="padding-block: var(--spacing-16);">
	<div class="container">

		<?php if ( have_posts() ) : ?>

			<div class="posts-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content/content' ); ?>
				<?php endwhile; ?>
			</div>

			<?php servora_posts_pagination(); ?>

		<?php else : ?>

			<?php get_template_part( 'template-parts/content/content-none' ); ?>

		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
