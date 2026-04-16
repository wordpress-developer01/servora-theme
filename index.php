<?php
/**
 * The main template file — blog index fallback.
 *
 * @package ServoraClassic
 */

get_header();
?>

<!-- Page header -->
<div class="page-header">
	<div class="container">
		<?php if ( is_home() && ! is_front_page() ) : ?>
			<h1><?php single_post_title(); ?></h1>
		<?php else : ?>
			<h1><?php esc_html_e( 'Blog', 'servora' ); ?></h1>
		<?php endif; ?>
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
