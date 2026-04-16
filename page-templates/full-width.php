<?php
/**
 * Template Name: Full Width (No Sidebar)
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

			<div class="entry-content">
				<?php the_content(); ?>

				<?php
				wp_link_pages( [
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'servora' ),
					'after'  => '</div>',
				] );
				?>
			</div>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>

		<?php endwhile; ?>

	</div>
</section>

<?php get_footer(); ?>
