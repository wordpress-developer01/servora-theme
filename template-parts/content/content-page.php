<?php
/**
 * Template part for displaying page content.
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<div class="entry-content">
		<div class="container container--narrow">
			<?php
			the_content();

			wp_link_pages( [
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'servora' ),
				'after'  => '</div>',
			] );
			?>
		</div>
	</div>

	<?php if ( get_edit_post_link() ) : ?>
	<footer class="entry-footer">
		<div class="container container--narrow">
			<?php edit_post_link( __( 'Edit Page', 'servora' ), '<span class="edit-link">', '</span>' ); ?>
		</div>
	</footer>
	<?php endif; ?>

</article>
