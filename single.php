<?php
/**
 * The template for displaying single posts.
 *
 * @package ServoraClassic
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

	<?php get_template_part( 'template-parts/content/content-single' ); ?>

	<!-- Post navigation -->
	<div style="background:var(--color-neutral-50); padding-block: var(--spacing-8);">
		<div class="container container--narrow">
			<div style="display:flex; justify-content:space-between; gap: 2rem; flex-wrap:wrap;">
				<?php
				$prev = get_previous_post();
				$next = get_next_post();
				if ( $prev ) : ?>
				<a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="read-more" style="display:flex;flex-direction:column;gap:0.25rem;">
					<span style="font-size:var(--font-size-xs); color:var(--color-neutral-mid);"><?php esc_html_e( '← Previous', 'servora' ); ?></span>
					<span><?php echo esc_html( get_the_title( $prev ) ); ?></span>
				</a>
				<?php endif; ?>
				<?php if ( $next ) : ?>
				<a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="read-more" style="display:flex;flex-direction:column;gap:0.25rem;text-align:right;margin-left:auto;">
					<span style="font-size:var(--font-size-xs); color:var(--color-neutral-mid);"><?php esc_html_e( 'Next →', 'servora' ); ?></span>
					<span><?php echo esc_html( get_the_title( $next ) ); ?></span>
				</a>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- Comments -->
	<?php if ( comments_open() || get_comments_number() ) : ?>
	<div class="container container--narrow">
		<?php comments_template(); ?>
	</div>
	<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>
