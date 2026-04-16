<?php
/**
 * Template part for displaying a message when no posts are found.
 */
?>

<section class="no-results not-found" style="text-align:center; padding-block: 5rem;">
	<div class="container container--narrow">

		<h1 class="page-title" style="font-size: 6rem; color: var(--color-neutral-light); line-height:1; margin-bottom: 1rem;">
			<?php esc_html_e( '¯\_(ツ)_/¯', 'servora' ); ?>
		</h1>

		<h2><?php esc_html_e( 'Nothing Found', 'servora' ); ?></h2>

		<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p>
				<?php
				printf(
					wp_kses(
						__( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'servora' ),
						[ 'a' => [ 'href' => [] ] ]
					),
					esc_url( admin_url( 'post-new.php' ) )
				);
				?>
			</p>
		<?php elseif ( is_search() ) : ?>
			<p>
				<?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'servora' ); ?>
			</p>
			<?php get_search_form(); ?>
		<?php else : ?>
			<p>
				<?php esc_html_e( "It seems we can't find what you're looking for. Perhaps searching can help.", 'servora' ); ?>
			</p>
			<?php get_search_form(); ?>
		<?php endif; ?>

		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary" style="margin-top: 2rem;">
			<?php esc_html_e( '← Back to Home', 'servora' ); ?>
		</a>

	</div>
</section>
