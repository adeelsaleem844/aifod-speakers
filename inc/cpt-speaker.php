<?php
/**
 * Speaker custom post type and its meta boxes.
 *
 * @package AIFOD_Speakers
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the `speaker` post type.
 */
function aifod_register_speaker_cpt() {
	$labels = array(
		'name'               => __( 'Speakers', 'aifod-speakers' ),
		'singular_name'      => __( 'Speaker', 'aifod-speakers' ),
		'add_new'            => __( 'Add New Speaker', 'aifod-speakers' ),
		'add_new_item'       => __( 'Add New Speaker', 'aifod-speakers' ),
		'edit_item'          => __( 'Edit Speaker', 'aifod-speakers' ),
		'new_item'           => __( 'New Speaker', 'aifod-speakers' ),
		'view_item'          => __( 'View Speaker', 'aifod-speakers' ),
		'search_items'       => __( 'Search Speakers', 'aifod-speakers' ),
		'not_found'          => __( 'No speakers found.', 'aifod-speakers' ),
		'not_found_in_trash' => __( 'No speakers found in Trash.', 'aifod-speakers' ),
		'featured_image'     => __( 'Portrait Photo', 'aifod-speakers' ),
		'set_featured_image' => __( 'Set portrait photo', 'aifod-speakers' ),
	);

	register_post_type(
		'speaker',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-groups',
			'supports'     => array( 'title', 'thumbnail' ),
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'speakers' ),
		)
	);
}
add_action( 'init', 'aifod_register_speaker_cpt' );

/**
 * Add the Speaker Details meta box.
 */
function aifod_add_speaker_meta_boxes() {
	add_meta_box(
		'aifod_speaker_details',
		__( 'Speaker Details', 'aifod-speakers' ),
		'aifod_render_speaker_meta_box',
		'speaker',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'aifod_add_speaker_meta_boxes' );

/**
 * Render the Speaker Details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function aifod_render_speaker_meta_box( $post ) {
	wp_nonce_field( 'aifod_speaker_meta_save', 'aifod_speaker_meta_nonce' );

	$job_title    = get_post_meta( $post->ID, '_aifod_job_title', true );
	$organization = get_post_meta( $post->ID, '_aifod_organization', true );
	?>
	<p>
		<label for="aifod_job_title"><strong><?php esc_html_e( 'Job Title', 'aifod-speakers' ); ?></strong></label><br />
		<input type="text" class="widefat" id="aifod_job_title" name="aifod_job_title"
			value="<?php echo esc_attr( $job_title ); ?>"
			placeholder="<?php esc_attr_e( 'e.g. Minister of Digital Economy', 'aifod-speakers' ); ?>" />
	</p>
	<p>
		<label for="aifod_organization"><strong><?php esc_html_e( 'Organization', 'aifod-speakers' ); ?></strong></label><br />
		<input type="text" class="widefat" id="aifod_organization" name="aifod_organization"
			value="<?php echo esc_attr( $organization ); ?>"
			placeholder="<?php esc_attr_e( 'e.g. United Nations Development Programme', 'aifod-speakers' ); ?>" />
	</p>
	<?php
}

/**
 * Save the Speaker Details meta box values.
 *
 * @param int $post_id Post ID being saved.
 */
function aifod_save_speaker_meta( $post_id ) {
	if ( ! isset( $_POST['aifod_speaker_meta_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( $_POST['aifod_speaker_meta_nonce'] ), 'aifod_speaker_meta_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'aifod_job_title'    => '_aifod_job_title',
		'aifod_organization' => '_aifod_organization',
	);

	foreach ( $fields as $field => $meta_key ) {
		if ( isset( $_POST[ $field ] ) ) {
			$value = sanitize_text_field( wp_unslash( $_POST[ $field ] ) );

			if ( '' !== $value ) {
				update_post_meta( $post_id, $meta_key, $value );
			} else {
				delete_post_meta( $post_id, $meta_key );
			}
		}
	}
}
add_action( 'save_post_speaker', 'aifod_save_speaker_meta' );
