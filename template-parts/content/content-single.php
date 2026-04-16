<?php
/**
 * Template part for displaying single post content.
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<!-- Post header -->
	<div class="single-post-header">
		<div class="container container--narrow">

			<?php servora_post_meta( true, true ); ?>

			<h1 class="entry-title"><?php the_title(); ?></h1>

			<?php if ( has_post_thumbnail() ) : ?>
			<div class="single-post__thumbnail" style="margin-top: 2rem;">
				<?php the_post_thumbnail( 'servora-hero', [ 'style' => 'border-radius: var(--radius-xl); width:100%; max-height:480px; object-fit:cover;' ] ); ?>
			</div>
			<?php endif; ?>

		</div>
	</div>

	<!-- Post content -->
	<div class="entry-content">
		<div class="container container--narrow">
			<?php the_content(); ?>

			<?php
			wp_link_pages( [
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'servora' ),
				'after'  => '</div>',
			] );
			?>
		</div>
	</div>

	<!-- Post footer: tags, author -->
	<footer class="entry-footer">
		<div class="container container--narrow" style="padding-bottom: 3rem;">
			<?php
			$tags = get_the_tag_list( '<div class="post-tags">', ', ', '</div>' );
			if ( $tags ) {
				echo $tags;
			}
			?>
		</div>
	</footer>

</article>
