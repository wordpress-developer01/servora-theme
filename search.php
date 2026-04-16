<?php
/**
 * The template for displaying search results.
 *
 * @package ServoraClassic
 */

get_header();
?>

<!-- Search header -->
<div class="page-header">
	<div class="container">
		<?php if ( get_search_query() ) : ?>
			<h1>
				<?php
				printf(
					esc_html__( 'Search results for: %s', 'servora' ),
					'<span style="color:var(--color-accent);">' . get_search_query() . '</span>'
				);
				?>
			</h1>
		<?php else : ?>
			<h1><?php esc_html_e( 'Search', 'servora' ); ?></h1>
		<?php endif; ?>
	</div>
</div>

<section style="padding-block: var(--spacing-16);">
	<div class="container">

		<!-- Search form -->
		<div style="margin-bottom: var(--spacing-10); max-width: 500px;">
			<?php get_search_form(); ?>
		</div>

		<?php if ( have_posts() ) : ?>

			<p style="color:var(--color-neutral-mid); margin-bottom: var(--spacing-8);">
				<?php
				printf(
					esc_html( _n( '%d result found', '%d results found', $wp_query->found_posts, 'servora' ) ),
					intval( $wp_query->found_posts )
				);
				?>
			</p>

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
