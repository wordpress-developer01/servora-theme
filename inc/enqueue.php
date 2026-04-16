<?php
/**
 * Servora Classic — Enqueue
 *
 * Registers and enqueues all front-end assets.
 * Web fonts (Plus Jakarta Sans + Inter) are loaded from Google Fonts.
 *
 * @package ServoraClassic
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'servora_enqueue_assets' );

function servora_enqueue_assets(): void {

	// Google Fonts — Plus Jakarta Sans + Inter
	wp_enqueue_style(
		'servora-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		[],
		null
	);

	// Main stylesheet (style.css in root = design tokens + all CSS)
	wp_enqueue_style(
		'servora-style',
		get_stylesheet_uri(),
		[ 'servora-fonts' ],
		SERVORA_VERSION
	);

	// Additional asset CSS (empty by default, for child themes or overrides)
	if ( file_exists( SERVORA_DIR . '/assets/css/style.css' ) ) {
		wp_enqueue_style(
			'servora-assets',
			SERVORA_URI . '/assets/css/style.css',
			[ 'servora-style' ],
			SERVORA_VERSION
		);
	}

	// Mobile navigation JS
	wp_enqueue_script(
		'servora-navigation',
		SERVORA_URI . '/assets/js/navigation.js',
		[],
		SERVORA_VERSION,
		true
	);

	// General JS
	wp_enqueue_script(
		'servora-main',
		SERVORA_URI . '/assets/js/main.js',
		[],
		SERVORA_VERSION,
		true
	);

	// Comment reply script
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

add_action( 'wp_head', 'servora_preconnect_fonts', 5 );

function servora_preconnect_fonts(): void {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
