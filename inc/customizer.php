<?php
/**
 * Servora Classic — Customizer Options
 *
 * Adds theme-specific Customizer sections, settings, and controls.
 *
 * @package ServoraClassic
 */

defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', 'servora_customize_register' );

function servora_customize_register( WP_Customize_Manager $wp_customize ): void {

	/* ── Hero Section ─────────────────────────────────────────────── */

	$wp_customize->add_section( 'servora_hero', [
		'title'    => __( 'Hero Section', 'servora' ),
		'priority' => 30,
	] );

	// Hero eyebrow label
	$wp_customize->add_setting( 'servora_hero_label', [
		'default'           => __( 'Trusted Local Service', 'servora' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	] );
	$wp_customize->add_control( 'servora_hero_label', [
		'label'   => __( 'Eyebrow Label', 'servora' ),
		'section' => 'servora_hero',
		'type'    => 'text',
	] );

	// Hero heading
	$wp_customize->add_setting( 'servora_hero_heading', [
		'default'           => __( 'Professional Services You Can Count On', 'servora' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	] );
	$wp_customize->add_control( 'servora_hero_heading', [
		'label'   => __( 'Hero Heading', 'servora' ),
		'section' => 'servora_hero',
		'type'    => 'text',
	] );

	// Hero subtext
	$wp_customize->add_setting( 'servora_hero_subtext', [
		'default'           => __( 'Fast, reliable, and affordable services for homes and businesses. Licensed, insured, and backed by a 100% satisfaction guarantee.', 'servora' ),
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'postMessage',
	] );
	$wp_customize->add_control( 'servora_hero_subtext', [
		'label'   => __( 'Hero Subtext', 'servora' ),
		'section' => 'servora_hero',
		'type'    => 'textarea',
	] );

	// Primary CTA text
	$wp_customize->add_setting( 'servora_hero_cta_text', [
		'default'           => __( 'Get a Free Quote', 'servora' ),
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'servora_hero_cta_text', [
		'label'   => __( 'Primary CTA Button Text', 'servora' ),
		'section' => 'servora_hero',
		'type'    => 'text',
	] );

	// Primary CTA URL
	$wp_customize->add_setting( 'servora_hero_cta_url', [
		'default'           => '#contact',
		'sanitize_callback' => 'esc_url_raw',
	] );
	$wp_customize->add_control( 'servora_hero_cta_url', [
		'label'   => __( 'Primary CTA URL', 'servora' ),
		'section' => 'servora_hero',
		'type'    => 'url',
	] );

	// Secondary CTA text
	$wp_customize->add_setting( 'servora_hero_cta2_text', [
		'default'           => __( 'View Our Services', 'servora' ),
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'servora_hero_cta2_text', [
		'label'   => __( 'Secondary CTA Button Text', 'servora' ),
		'section' => 'servora_hero',
		'type'    => 'text',
	] );

	// Secondary CTA URL
	$wp_customize->add_setting( 'servora_hero_cta2_url', [
		'default'           => '#services',
		'sanitize_callback' => 'esc_url_raw',
	] );
	$wp_customize->add_control( 'servora_hero_cta2_url', [
		'label'   => __( 'Secondary CTA URL', 'servora' ),
		'section' => 'servora_hero',
		'type'    => 'url',
	] );

	/* ── Contact & CTA ────────────────────────────────────────────── */

	$wp_customize->add_section( 'servora_contact', [
		'title'    => __( 'Contact Info & CTA', 'servora' ),
		'priority' => 35,
	] );

	// Phone number
	$wp_customize->add_setting( 'servora_phone', [
		'default'           => '(555) 123-4567',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	] );
	$wp_customize->add_control( 'servora_phone', [
		'label'   => __( 'Phone Number', 'servora' ),
		'section' => 'servora_contact',
		'type'    => 'text',
	] );

	// Email
	$wp_customize->add_setting( 'servora_email', [
		'default'           => 'hello@servora.com',
		'sanitize_callback' => 'sanitize_email',
	] );
	$wp_customize->add_control( 'servora_email', [
		'label'   => __( 'Email Address', 'servora' ),
		'section' => 'servora_contact',
		'type'    => 'email',
	] );

	// Address
	$wp_customize->add_setting( 'servora_address', [
		'default'           => '123 Main Street, Your City',
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'servora_address', [
		'label'   => __( 'Physical Address', 'servora' ),
		'section' => 'servora_contact',
		'type'    => 'text',
	] );

	// Header CTA text
	$wp_customize->add_setting( 'servora_header_cta_text', [
		'default'           => __( 'Get a Quote', 'servora' ),
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'servora_header_cta_text', [
		'label'   => __( 'Header CTA Button Text', 'servora' ),
		'section' => 'servora_contact',
		'type'    => 'text',
	] );

	// Header CTA URL
	$wp_customize->add_setting( 'servora_header_cta_url', [
		'default'           => '#contact',
		'sanitize_callback' => 'esc_url_raw',
	] );
	$wp_customize->add_control( 'servora_header_cta_url', [
		'label'   => __( 'Header CTA URL', 'servora' ),
		'section' => 'servora_contact',
		'type'    => 'url',
	] );

	/* ── Footer ───────────────────────────────────────────────────── */

	$wp_customize->add_section( 'servora_footer', [
		'title'    => __( 'Footer', 'servora' ),
		'priority' => 40,
	] );

	// Footer tagline
	$wp_customize->add_setting( 'servora_footer_tagline', [
		'default'           => __( 'Premium services for homes and businesses. Licensed, insured, and trusted by thousands of customers.', 'servora' ),
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'postMessage',
	] );
	$wp_customize->add_control( 'servora_footer_tagline', [
		'label'   => __( 'Footer Tagline', 'servora' ),
		'section' => 'servora_footer',
		'type'    => 'textarea',
	] );

	// Copyright text
	$wp_customize->add_setting( 'servora_copyright', [
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'servora_copyright', [
		'label'       => __( 'Copyright Text', 'servora' ),
		'description' => __( 'Leave blank to use the default: © [Year] [Site Name]', 'servora' ),
		'section'     => 'servora_footer',
		'type'        => 'text',
	] );

	/* ── Colors ───────────────────────────────────────────────────── */

	$wp_customize->add_section( 'servora_colors', [
		'title'    => __( 'Brand Colors', 'servora' ),
		'priority' => 45,
	] );

	// Accent color
	$wp_customize->add_setting( 'servora_accent_color', [
		'default'           => '#E84B35',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'postMessage',
	] );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'servora_accent_color', [
		'label'   => __( 'Accent Color', 'servora' ),
		'section' => 'servora_colors',
	] ) );

	// Accent dark color
	$wp_customize->add_setting( 'servora_accent_dark_color', [
		'default'           => '#C03C28',
		'sanitize_callback' => 'sanitize_hex_color',
	] );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'servora_accent_dark_color', [
		'label'   => __( 'Accent Color (Hover/Dark)', 'servora' ),
		'section' => 'servora_colors',
	] ) );
}

/**
 * Output inline CSS for customizer color overrides.
 */
add_action( 'wp_head', 'servora_customizer_css' );

function servora_customizer_css(): void {

	$accent      = get_theme_mod( 'servora_accent_color', '#E84B35' );
	$accent_dark = get_theme_mod( 'servora_accent_dark_color', '#C03C28' );

	if ( $accent === '#E84B35' && $accent_dark === '#C03C28' ) {
		return; // No overrides needed
	}

	echo '<style id="servora-customizer-css">';
	echo ':root {';
	echo '--color-accent: ' . esc_attr( $accent ) . ';';
	echo '--color-accent-dark: ' . esc_attr( $accent_dark ) . ';';
	echo '--wp--preset--color--accent: ' . esc_attr( $accent ) . ';';
	echo '--wp--preset--color--accent-dark: ' . esc_attr( $accent_dark ) . ';';
	echo '}';
	echo '</style>' . "\n";
}
