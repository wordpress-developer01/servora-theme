<?php
/**
 * Servora Classic — Theme Setup
 *
 * Core theme support declarations, nav menus, widget areas, and
 * WordPress feature registration.
 *
 * @package ServoraClassic
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'servora_setup' );

function servora_setup(): void {

	load_theme_textdomain( 'servora', SERVORA_DIR . '/languages' );

	// Basic WordPress support
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );

	// HTML5 markup
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	] );

	// Custom logo
	add_theme_support( 'custom-logo', [
		'height'      => 88,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
		'header-text' => [ 'site-title', 'site-description' ],
	] );

	// Navigation menus
	register_nav_menus( [
		'primary' => __( 'Primary Navigation', 'servora' ),
		'footer'  => __( 'Footer Navigation', 'servora' ),
	] );

	// Image sizes
	add_image_size( 'servora-card',     800, 500, true );
	add_image_size( 'servora-hero',     1600, 700, true );
	add_image_size( 'servora-portrait', 600, 800, true );

	// Gutenberg editor width
	add_theme_support( 'align-wide' );
}

add_action( 'widgets_init', 'servora_register_widgets' );

function servora_register_widgets(): void {

	register_sidebar( [
		'name'          => __( 'Sidebar', 'servora' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Widgets in this area appear in the sidebar on posts and pages.', 'servora' ),
		'before_widget' => '<div id="%1$s" class="sidebar-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="sidebar-widget-title">',
		'after_title'   => '</h3>',
	] );

	register_sidebar( [
		'name'          => __( 'Footer Widget Area', 'servora' ),
		'id'            => 'footer-1',
		'description'   => __( 'Optional widgets displayed in the footer.', 'servora' ),
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	] );
}
