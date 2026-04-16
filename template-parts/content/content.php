<?php
/**
 * Template part for displaying posts in a loop (archive / blog).
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

	<?php servora_post_thumbnail( 'servora-card', 'post-card__thumbnail' ); ?>

	<div class="post-card__body">

		<?php servora_post_meta(); ?>

		<h2 class="post-card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark">
				<?php the_title(); ?>
			</a>
		</h2>

		<div class="post-card__excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a href="<?php the_permalink(); ?>" class="read-more" aria-label="<?php printf( esc_attr__( 'Read more: %s', 'servora' ), get_the_title() ); ?>">
			<?php esc_html_e( 'Read more →', 'servora' ); ?>
		</a>

	</div><!-- .post-card__body -->

</article>
