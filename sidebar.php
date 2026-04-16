<?php
/**
 * The sidebar template.
 *
 * @package ServoraClassic
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'servora' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
