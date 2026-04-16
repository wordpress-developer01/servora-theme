<?php
/**
 * The template for displaying comments.
 *
 * @package ServoraClassic
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>

		<h2 class="comments-title">
			<?php
			$servora_comment_count = get_comments_number();
			if ( '1' === $servora_comment_count ) {
				printf(
					esc_html__( 'One comment on &ldquo;%1$s&rdquo;', 'servora' ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			} else {
				printf(
					esc_html(
						_n( '%1$s comment on &ldquo;%2$s&rdquo;', '%1$s comments on &ldquo;%2$s&rdquo;', $servora_comment_count, 'servora' )
					),
					number_format_i18n( $servora_comment_count ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			}
			?>
		</h2>

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments( [
				'style'      => 'ol',
				'short_ping' => true,
				'callback'   => 'servora_comment',
			] );
			?>
		</ol>

		<?php the_comments_navigation(); ?>

		<?php if ( ! comments_open() ) : ?>
		<p class="no-comments" style="color:var(--color-neutral-mid); font-style:italic;">
			<?php esc_html_e( 'Comments are closed.', 'servora' ); ?>
		</p>
		<?php endif; ?>

	<?php endif; ?>

	<?php
	comment_form( [
		'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title" style="font-size:var(--font-size-2xl);margin-bottom:var(--spacing-6);">',
		'title_reply_after'  => '</h3>',
		'class_submit'       => 'btn btn-primary',
	] );
	?>

</div><!-- #comments -->

<?php
/**
 * Custom comment callback for consistent markup.
 */
if ( ! function_exists( 'servora_comment' ) ) {
	function servora_comment( WP_Comment $comment, array $args, int $depth ): void {
		?>
		<li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment', $comment ); ?>>
			<div class="comment-body">
				<div class="comment-meta">
					<div class="comment-author vcard">
						<?php echo get_avatar( $comment, 48, '', '', [ 'class' => 'avatar' ] ); ?>
						<b class="fn"><?php comment_author_link( $comment ); ?></b>
					</div>
					<a href="<?php echo esc_url( get_comment_link( $comment ) ); ?>" class="comment-time" style="font-size:var(--font-size-xs); color:var(--color-neutral-mid);">
						<?php echo get_comment_date( '', $comment ); ?>
					</a>
				</div>

				<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="comment-awaiting-moderation" style="font-style:italic; color:var(--color-neutral-mid);">
					<?php esc_html_e( 'Your comment is awaiting moderation.', 'servora' ); ?>
				</p>
				<?php endif; ?>

				<div class="comment-content">
					<?php comment_text(); ?>
				</div>

				<?php
				comment_reply_link( array_merge( $args, [
					'add_below' => 'comment',
					'depth'     => $depth,
					'max_depth' => $args['max_depth'],
					'before'    => '<div class="reply" style="margin-top:0.5rem;">',
					'after'     => '</div>',
				] ) );
				?>
			</div>
		<?php
	}
}
