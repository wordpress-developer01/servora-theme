<?php
/**
 * The template for displaying 404 error pages.
 *
 * @package ServoraClassic
 */

get_header();
?>

<section class="error-404" style="padding-block: var(--spacing-24); text-align:center;">
	<div class="container container--narrow">

		<div class="error-404__number" aria-hidden="true">404</div>

		<h1><?php esc_html_e( 'Page Not Found', 'servora' ); ?></h1>

		<p style="color:var(--color-neutral-mid); font-size:var(--font-size-lg); margin-bottom: var(--spacing-10); max-width:480px; margin-inline:auto;">
			<?php esc_html_e( "Sorry, but the page you were looking for doesn't exist. It may have been moved or deleted.", 'servora' ); ?>
		</p>

		<div style="display:flex; gap:1rem; flex-wrap:wrap; justify-content:center; margin-bottom: var(--spacing-12);">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
				<?php esc_html_e( '← Back to Home', 'servora' ); ?>
			</a>
			<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/?s=' ) ); ?>" class="btn btn-outline-dark">
				<?php esc_html_e( 'Browse Posts', 'servora' ); ?>
			</a>
		</div>

		<div style="max-width:400px; margin-inline:auto;">
			<p style="font-size:var(--font-size-sm); color:var(--color-neutral-mid); margin-bottom:0.75rem;">
				<?php esc_html_e( 'Or search for what you need:', 'servora' ); ?>
			</p>
			<?php get_search_form(); ?>
		</div>

	</div>
</section>

<?php get_footer(); ?>
