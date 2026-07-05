<?php
/**
 * Booking custom post type: stores "Book a Meeting" submissions,
 * linked to a speaker, and lists them in the admin.
 *
 * @package AIFOD_Speakers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the (admin-only) booking post type.
 */
function aifod_register_booking_cpt() {
	register_post_type(
		'aifod_booking',
		array(
			'labels'       => array(
				'name'          => __( 'Bookings', 'aifod-speakers' ),
				'singular_name' => __( 'Booking', 'aifod-speakers' ),
				'edit_item'     => __( 'Booking', 'aifod-speakers' ),
				'search_items'  => __( 'Search Bookings', 'aifod-speakers' ),
				'not_found'     => __( 'No bookings yet.', 'aifod-speakers' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-calendar-alt',
			'supports'     => array( 'title' ),
			'capabilities' => array(
				// Bookings are created from the front-end form only.
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'aifod_register_booking_cpt' );

/**
 * Admin list columns: speaker, visitor name, email, date.
 *
 * @param array $columns Default columns.
 * @return array
 */
function aifod_booking_admin_columns( $columns ) {
	return array(
		'cb'                  => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'title'               => __( 'Booking', 'aifod-speakers' ),
		'aifod_speaker'       => __( 'Speaker', 'aifod-speakers' ),
		'aifod_visitor_name'  => __( 'Visitor Name', 'aifod-speakers' ),
		'aifod_visitor_email' => __( 'Visitor Email', 'aifod-speakers' ),
		'date'                => __( 'Date', 'aifod-speakers' ),
	);
}
add_filter( 'manage_aifod_booking_posts_columns', 'aifod_booking_admin_columns' );

/**
 * Render the custom booking columns (escaped).
 *
 * @param string $column  Column key.
 * @param int    $post_id Booking post ID.
 */
function aifod_booking_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'aifod_speaker':
			$speaker_id = (int) get_post_meta( $post_id, '_aifod_booking_speaker_id', true );
			$speaker    = $speaker_id ? get_post( $speaker_id ) : null;

			if ( $speaker && 'speaker' === $speaker->post_type ) {
				printf(
					'<a href="%s">%s</a>',
					esc_url( get_edit_post_link( $speaker_id ) ),
					esc_html( get_the_title( $speaker ) )
				);
			} else {
				echo '<span aria-hidden="true">&#8212;</span>';
			}
			break;

		case 'aifod_visitor_name':
			echo esc_html( get_post_meta( $post_id, '_aifod_visitor_name', true ) );
			break;

		case 'aifod_visitor_email':
			$email = get_post_meta( $post_id, '_aifod_visitor_email', true );
			if ( $email ) {
				printf(
					'<a href="%s">%s</a>',
					esc_url( 'mailto:' . $email ),
					esc_html( $email )
				);
			}
			break;
	}
}
add_action( 'manage_aifod_booking_posts_custom_column', 'aifod_booking_admin_column_content', 10, 2 );
