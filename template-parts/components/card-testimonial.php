<?php
/**
 * Testimonial Card Component
 *
 * Accepts args:
 *   - quote  (string) The testimonial quote text
 *   - author (string) Author name
 *   - role   (string) Author role / location
 */

$quote  = $args['quote']  ?? '';
$author = $args['author'] ?? '';
$role   = $args['role']   ?? '';
?>

<div class="servora-card testimonial-card">
	<div class="servora-stars" aria-label="<?php esc_attr_e( '5 stars', 'servora' ); ?>">★★★★★</div>
	<p class="testimonial-card__quote"><?php echo wp_kses_post( $quote ); ?></p>
	<hr class="testimonial-card__divider">
	<div class="testimonial-card__attribution">
		<p class="testimonial-card__author"><?php echo esc_html( $author ); ?></p>
		<?php if ( $role ) : ?>
		<p class="testimonial-card__role"><?php echo esc_html( $role ); ?></p>
		<?php endif; ?>
	</div>
</div>
