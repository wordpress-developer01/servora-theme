<?php
/**
 * Servora Classic — Template Functions
 *
 * Helper functions used throughout templates.
 *
 * @package ServoraClassic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the phone number from the customizer.
 */
function servora_phone(): string {
	return get_theme_mod( 'servora_phone', '(555) 123-4567' );
}

/**
 * Returns the email address from the customizer.
 */
function servora_email(): string {
	return get_theme_mod( 'servora_email', 'hello@servora.com' );
}

/**
 * Returns the address from the customizer.
 */
function servora_address(): string {
	return get_theme_mod( 'servora_address', '123 Main Street, Your City' );
}

/**
 * Returns the footer tagline from the customizer.
 */
function servora_footer_tagline(): string {
	return get_theme_mod(
		'servora_footer_tagline',
		'Premium services for homes and businesses. Licensed, insured, and trusted by thousands of customers.'
	);
}

/**
 * Returns the copyright text.
 */
function servora_copyright_text(): string {
	$custom = get_theme_mod( 'servora_copyright', '' );
	if ( $custom ) {
		return esc_html( $custom );
	}
	return '&copy; ' . date( 'Y' ) . ' ' . esc_html( get_bloginfo( 'name' ) ) . '. ' . __( 'All rights reserved.', 'servora' );
}

/**
 * Returns header CTA link text.
 */
function servora_header_cta_text(): string {
	return get_theme_mod( 'servora_header_cta_text', __( 'Get a Quote', 'servora' ) );
}

/**
 * Returns header CTA URL.
 */
function servora_header_cta_url(): string {
	return get_theme_mod( 'servora_header_cta_url', '#contact' );
}

/**
 * Returns hero label text.
 */
function servora_hero_label(): string {
	return get_theme_mod( 'servora_hero_label', __( 'Trusted Local Service', 'servora' ) );
}

/**
 * Returns hero heading text.
 */
function servora_hero_heading(): string {
	return get_theme_mod( 'servora_hero_heading', __( 'Professional Services You Can Count On', 'servora' ) );
}

/**
 * Returns hero subtext.
 */
function servora_hero_subtext(): string {
	return get_theme_mod(
		'servora_hero_subtext',
		__( 'Fast, reliable, and affordable services for homes and businesses. Licensed, insured, and backed by a 100% satisfaction guarantee.', 'servora' )
	);
}

/**
 * Returns hero primary CTA text.
 */
function servora_hero_cta_text(): string {
	return get_theme_mod( 'servora_hero_cta_text', __( 'Get a Free Quote', 'servora' ) );
}

/**
 * Returns hero primary CTA URL.
 */
function servora_hero_cta_url(): string {
	return get_theme_mod( 'servora_hero_cta_url', '#contact' );
}

/**
 * Returns hero secondary CTA text.
 */
function servora_hero_cta2_text(): string {
	return get_theme_mod( 'servora_hero_cta2_text', __( 'View Our Services', 'servora' ) );
}

/**
 * Returns hero secondary CTA URL.
 */
function servora_hero_cta2_url(): string {
	return get_theme_mod( 'servora_hero_cta2_url', '#services' );
}

/**
 * Outputs post navigation for single posts.
 */
function servora_post_navigation(): void {
	the_post_navigation( [
		'prev_text' => '<span class="nav-subtitle">' . __( 'Previous', 'servora' ) . '</span> <span class="nav-title">%title</span>',
		'next_text' => '<span class="nav-subtitle">' . __( 'Next', 'servora' ) . '</span> <span class="nav-title">%title</span>',
	] );
}

/**
 * Outputs archive/blog pagination.
 */
function servora_posts_pagination(): void {
	the_posts_pagination( [
		'mid_size'  => 2,
		'prev_text' => __( '&laquo; Previous', 'servora' ),
		'next_text' => __( 'Next &raquo;', 'servora' ),
		'class'     => 'pagination',
	] );
}

/**
 * Checks whether the current page has a sidebar.
 */
function servora_has_sidebar(): bool {
	return is_active_sidebar( 'sidebar-1' ) && ( is_single() || is_page() || is_archive() || is_home() );
}
