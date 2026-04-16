<?php
/**
 * Service Card Component
 *
 * Accepts args:
 *   - icon        (string) icon slug: wrench|home|emergency|star|clean|grid
 *   - title       (string)
 *   - description (string)
 *   - link_text   (string)
 *   - link_url    (string)
 */

$icon        = $args['icon']        ?? 'wrench';
$title       = $args['title']       ?? '';
$description = $args['description'] ?? '';
$link_text   = $args['link_text']   ?? '';
$link_url    = $args['link_url']    ?? '#';

$icons = [
	'wrench' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
	'home'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
	'emergency' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
	'star'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28"><path d="M12 3l1.5 5.5L19 10l-5.5 1.5L12 17l-1.5-5.5L5 10l5.5-1.5L12 3z"/><path d="M5 3l.5 2L7 5.5 5.5 6 5 8l-.5-2L3 5.5 4.5 5z"/><path d="M19 17l.5 1.5 1.5.5-1.5.5-.5 1.5-.5-1.5L17 19l1.5-.5z"/></svg>',
	'clean'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28"><path d="M3 12h18M3 6h18M3 18h18"/><circle cx="7" cy="6" r="1" fill="currentColor" stroke="none"/><circle cx="7" cy="12" r="1" fill="currentColor" stroke="none"/><circle cx="7" cy="18" r="1" fill="currentColor" stroke="none"/></svg>',
	'grid'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="28" height="28"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg>',
];

$icon_svg = $icons[ $icon ] ?? $icons['wrench'];
?>

<div class="servora-card service-card">
	<div class="servora-demo-icon" aria-hidden="true">
		<?php echo $icon_svg; ?>
	</div>
	<h3 class="service-card__title"><?php echo wp_kses_post( $title ); ?></h3>
	<p class="service-card__description"><?php echo esc_html( $description ); ?></p>
	<?php if ( $link_text ) : ?>
	<p class="service-card__link">
		<a href="<?php echo esc_url( $link_url ); ?>" class="read-more">
			<?php echo esc_html( $link_text ); ?>
		</a>
	</p>
	<?php endif; ?>
</div>
