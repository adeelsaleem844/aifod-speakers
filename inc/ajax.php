<?php
/**
 * AJAX handlers (admin-ajax.php pattern) for the speaker directory.
 *
 * @package AIFOD_Speakers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Distinct organization values across published speakers, alphabetical.
 *
 * @return string[]
 */
function aifod_get_speaker_organizations() {
	global $wpdb;

	$organizations = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT pm.meta_value
			 FROM {$wpdb->postmeta} pm
			 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			 WHERE pm.meta_key = %s
			   AND p.post_type = %s
			   AND p.post_status = 'publish'
			   AND pm.meta_value <> ''
			 ORDER BY pm.meta_value ASC",
			'_aifod_organization',
			'speaker'
		)
	);

	return is_array( $organizations ) ? $organizations : array();
}

/**
 * Shared query for speakers, optionally filtered by organization (server-side).
 *
 * @param string $organization Exact organization value, or '' for all.
 * @return WP_Query
 */
function aifod_speakers_query( $organization = '' ) {
	$args = array(
		'post_type'      => 'speaker',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	);

	if ( '' !== $organization ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'     => '_aifod_organization',
				'value'   => $organization,
				'compare' => '=',
			),
		);
	}

	return new WP_Query( $args );
}

/**
 * AJAX: return the speaker card grid HTML for the selected organization.
 */
function aifod_ajax_filter_speakers() {
	check_ajax_referer( 'aifod_filter_speakers', 'nonce' );

	$organization = isset( $_POST['organization'] )
		? sanitize_text_field( wp_unslash( $_POST['organization'] ) )
		: '';

	$query = aifod_speakers_query( $organization );

	ob_start();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/speaker-card' );
		}
		wp_reset_postdata();
	}

	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html'  => $html,
			'count' => (int) $query->post_count,
		)
	);
}
add_action( 'wp_ajax_aifod_filter_speakers', 'aifod_ajax_filter_speakers' );
add_action( 'wp_ajax_nopriv_aifod_filter_speakers', 'aifod_ajax_filter_speakers' );

/**
 * AJAX: save a "Book a Meeting" submission linked to a speaker.
 */
function aifod_ajax_submit_booking() {
	check_ajax_referer( 'aifod_submit_booking', 'nonce' );

	$speaker_id    = isset( $_POST['speaker_id'] ) ? absint( $_POST['speaker_id'] ) : 0;
	$visitor_name  = isset( $_POST['visitor_name'] ) ? sanitize_text_field( wp_unslash( $_POST['visitor_name'] ) ) : '';
	$visitor_email = isset( $_POST['visitor_email'] ) ? sanitize_email( wp_unslash( $_POST['visitor_email'] ) ) : '';

	$speaker = $speaker_id ? get_post( $speaker_id ) : null;
	if ( ! $speaker || 'speaker' !== $speaker->post_type || 'publish' !== $speaker->post_status ) {
		wp_send_json_error(
			array( 'message' => __( 'This speaker is no longer available.', 'aifod-speakers' ) ),
			400
		);
	}

	if ( '' === $visitor_name ) {
		wp_send_json_error(
			array( 'message' => __( 'Please enter your name.', 'aifod-speakers' ) ),
			400
		);
	}

	// Server-side email validation — HTML5 attributes are not enough.
	if ( ! is_email( $visitor_email ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Please enter a valid email address.', 'aifod-speakers' ) ),
			400
		);
	}

	$booking_id = wp_insert_post(
		array(
			'post_type'   => 'aifod_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf(
				/* translators: 1: visitor name, 2: speaker name. */
				__( '%1$s → %2$s', 'aifod-speakers' ),
				$visitor_name,
				get_the_title( $speaker )
			),
			'meta_input'  => array(
				'_aifod_booking_speaker_id' => $speaker_id,
				'_aifod_visitor_name'       => $visitor_name,
				'_aifod_visitor_email'      => $visitor_email,
			),
		),
		true
	);

	if ( is_wp_error( $booking_id ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Your booking could not be saved. Please try again.', 'aifod-speakers' ) ),
			500
		);
	}

	wp_send_json_success(
		array(
			'message' => sprintf(
				/* translators: %s: speaker name. */
				__( 'Thank you! Your meeting request with %s has been received.', 'aifod-speakers' ),
				get_the_title( $speaker )
			),
		)
	);
}
add_action( 'wp_ajax_aifod_submit_booking', 'aifod_ajax_submit_booking' );
add_action( 'wp_ajax_nopriv_aifod_submit_booking', 'aifod_ajax_submit_booking' );
