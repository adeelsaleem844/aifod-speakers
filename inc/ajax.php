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
