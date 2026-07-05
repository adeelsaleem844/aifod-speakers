<?php
/**
 * AIFOD Speakers theme bootstrap.
 *
 * @package AIFOD_Speakers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AIFOD_THEME_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/cpt-speaker.php';
require_once get_template_directory() . '/inc/cpt-booking.php';
require_once get_template_directory() . '/inc/ajax.php';

/**
 * Theme supports.
 */
function aifod_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	// Consistent 5:6 portrait crop for speaker cards.
	add_image_size( 'aifod-portrait', 600, 720, true );
}
add_action( 'after_setup_theme', 'aifod_theme_setup' );

/**
 * Enqueue front-end styles and scripts.
 */
function aifod_enqueue_assets() {
	wp_enqueue_style(
		'aifod-fonts',
		'https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts manages its own cache.
	);

	wp_enqueue_style(
		'aifod-style',
		get_stylesheet_uri(),
		array( 'aifod-fonts' ),
		(string) filemtime( get_template_directory() . '/style.css' )
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'aifod-main',
			get_template_directory_uri() . '/assets/js/main.js',
			array(),
			(string) filemtime( get_template_directory() . '/assets/js/main.js' ),
			true
		);

		wp_localize_script(
			'aifod-main',
			'aifodData',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'filterNonce'  => wp_create_nonce( 'aifod_filter_speakers' ),
				'bookingNonce' => wp_create_nonce( 'aifod_submit_booking' ),
				'i18n'         => array(
					'loading'   => __( 'Loading speakers…', 'aifod-speakers' ),
					'noResults' => __( 'No speakers found for this organization.', 'aifod-speakers' ),
					'error'     => __( 'Something went wrong. Please try again.', 'aifod-speakers' ),
					'sending'   => __( 'Sending…', 'aifod-speakers' ),
				),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aifod_enqueue_assets' );

/**
 * Build up-to-two-letter initials for the portrait fallback.
 *
 * @param string $name Speaker display name.
 * @return string
 */
function aifod_get_initials( $name ) {
	$initials = '';
	$words    = preg_split( '/\s+/', trim( (string) $name ) );

	foreach ( array_slice( array_filter( (array) $words ), 0, 2 ) as $word ) {
		$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}

	return $initials ? $initials : '?';
}
