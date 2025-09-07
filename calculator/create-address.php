<?php
/**
 * @link http://webdevstudios.com/2015/03/30/use-cmb2-to-create-a-new-post-submission-form/ Original tutorial
 */


/**
 * Register the form and fields for our front-end submission form
 */
function cdc_create_addr_form() {
	$cmb = new_cmb2_box( array(
		'id'           => 'cdc-create-addr-form',
		'object_types' => array( 'cdc_address' ),
		'hookup'       => false,
		'save_fields'  => false,
	) );

	$cmb->add_field( array(
		'name'    => __( 'Name/Label', 'cdc' ),
		'id'      => 'submitted_post_title',
		'type'    => 'text',
		/*'default' => ! empty( $_POST['submitted_post_title'] )
			? $_POST['submitted_post_title']
			: __( 'New Title', 'cdc' ),
		*/
		'default' => __( 'New Address', 'cdc' ),
		'attributes'  => array(
			'required'    => 'required',
		),
	) );
	
	$cmb->add_field( array(
		'default_cb' => 'cdc_maybe_set_default_from_posted_values',
		'name'       => __( 'Email', 'cdc' ),
		'id'         => 'option_addr_data_email',
		'type'       => 'text_email',
		'attributes'  => array(
			'placeholder' => 'example@mail.com',
			'required'    => 'required',
		),
	) );

	$cmb->add_field( array(
		'default_cb' => 'cdc_maybe_set_default_from_posted_values',
		'name'       => __( 'Phone', 'cdc' ),
		'id'         => 'option_addr_data_phone',
		'type'       => 'text',
		'attributes'  => array(
			'required'    => 'required',
		),
	) );
	
	$cmb->add_field( array(
		'default_cb' => 'cdc_maybe_set_default_from_posted_values',
		'name'       => __( 'Address', 'cdc' ),
		'id'         => 'option_addr_data_address',
		'type'       => 'textarea',
		'attributes'  => array(
			'placeholder' => 'enter your complete address',
			'required'    => 'required',
		),
	) );
	
	$cmb->add_field( array(
		'default_cb' => 'cdc_maybe_set_default_from_posted_values',
		'name'       => __( 'Postal Code', 'cdc' ),
		'id'         => 'option_addr_data_zip',
		'type'       => 'text_small',
		'attributes'  => array(
			'placeholder' => 'xxx xxx',
			'required'    => 'required',
		),
	) );

	

}
add_action( 'cmb2_init', 'cdc_create_addr_form' );

/**
 * Sets the front-end-post-form field values if form has already been submitted.
 *
 * @return string
 */
function cdc_maybe_set_default_from_posted_values( $args, $field ) {
	if ( ! empty( $_POST[ $field->id() ] ) ) {
		return $_POST[ $field->id() ];	}

	return '';
}

/**
 * Gets the front-end-post-form cmb instance
 *
 * @return CMB2 object
 */
function cdc_frontend_cmb2_get() {
	// Use ID of metabox in cdc_frontend_form_register
	$metabox_id = 'cdc-create-addr-form';

	// Post/object ID is not applicable since we're using this form for submission
	$object_id  = 'fake-oject-id';

	// Get CMB2 metabox object
	return cmb2_get_metabox( $metabox_id, $object_id );
}

/**
 * Handle the cmb_frontend_form shortcode
 *
 * @param  array  $atts Array of shortcode attributes
 * @return string       Form html
 */
function cdc_do_frontend_form_submission_shortcode( $atts = array() ) {

	// Get CMB2 metabox object
	$cmb = cdc_frontend_cmb2_get();

	// Get $cmb object_types
	$post_types = $cmb->prop( 'object_types' );

	// Current user
	$user_id = get_current_user_id();

	// Parse attributes
	$atts = shortcode_atts( array(
		'post_author' => $user_id, // Current user, or admin
		'post_status' => 'publish',
		'post_type'   => reset( $post_types ), // Only use first object_type in array
	), $atts, 'cmb_frontend_form' );

	/*
	 * Let's add these attributes as hidden fields to our cmb form
	 * so that they will be passed through to our form submission
	 */
	foreach ( $atts as $key => $value ) {
		$cmb->add_hidden_field( array(
			'field_args'  => array(
				'id'    => "atts[$key]",
				'type'  => 'hidden',
				'default' => $value,
			),
		) );
	}

	// Initiate our output variable
	$output = '';

	// Get any submission errors
	if ( ( $error = $cmb->prop( 'submission_error' ) ) && is_wp_error( $error ) ) {
		// If there was an error with the submission, add it to our ouput.
		$output .= '<h3>' . sprintf( __( 'There was an error in the submission: %s', 'cdc' ), '<strong>'. $error->get_error_message() .'</strong>' ) . '</h3>';
	}

	// If the post was submitted successfully, notify the user.
	if ( isset( $_GET['post_submitted'] ) && ( $post = get_post( absint( $_GET['post_submitted'] ) ) ) ) {

		// Get submitter's name
		$user_info = get_userdata($user_id);
		$nicename = $user_info->user_nicename;
	
		$name = get_post_meta( $post->ID, 'submitted_author_name', 1 );
		$name = $name ? ' '. $name : '';

		// Add notice of submission to our output
		$output .= '<h3>' . sprintf( __( 'Thank you%s, your new post has been submitted and is pending review by a site administrator.', 'cdc' ), esc_html( $nicename ) ) . '</h3>';
	}

	// Get our form
	$output .= cmb2_get_metabox_form( $cmb, 'fake-oject-id', array( 'save_button' => __( 'Submit Address', 'cdc' ) ) );

	return $output;
}
add_shortcode( 'cmb_frontend_form', 'cdc_do_frontend_form_submission_shortcode' );

/**
 * Handles form submission on save. Redirects if save is successful, otherwise sets an error message as a cmb property
 *
 * @return void
 */
function cdc_handle_frontend_new_post_form_submission() {

	// If no form submission, bail
	if ( empty( $_POST ) || ! isset( $_POST['submit-cmb'], $_POST['object_id'] ) ) {
		return false;
	}

	// Get CMB2 metabox object
	$cmb = cdc_frontend_cmb2_get();

	$post_data = array();

	// Get our shortcode attributes and set them as our initial post_data args
	if ( isset( $_POST['atts'] ) ) {
		$field_error = '';
		foreach ( (array) $_POST['atts'] as $key => $value ) {
			if(trim($value) !=='' ){ 
				$post_data[ $key ] = sanitize_text_field( $value );
			} else {
				$field_error .= 'error on '.$key;
			}
		}
		if(trim($field_error) !==''){  return $cmb->prop( 'submission_error', new WP_Error( 'post_data_missing', __( 'All fields must be filled' ) ) ); } else {
			unset( $_POST['atts'] );		
		}
	} else {
		return $cmb->prop( 'submission_error', new WP_Error( 'post_data_missing', __( 'All fields must be filled' ) ) );
	} 

	// Check security nonce
	if ( ! isset( $_POST[ $cmb->nonce() ] ) || ! wp_verify_nonce( $_POST[ $cmb->nonce() ], $cmb->nonce() ) ) {
		return $cmb->prop( 'submission_error', new WP_Error( 'security_fail', __( 'Security check failed.' ) ) );
	}

	// Check title submitted
	if ( empty( $_POST['submitted_post_title'] ) ) {
		return $cmb->prop( 'submission_error', new WP_Error( 'post_data_missing', __( 'New post requires a title.' ) ) );
	}

	// And that the title is not the default title
	if ( $cmb->get_field( 'submitted_post_title' )->default() == $_POST['submitted_post_title'] ) {
		return $cmb->prop( 'submission_error', new WP_Error( 'post_data_missing', __( 'Please enter a new title.' ) ) );
	}

	/**
	 * Fetch sanitized values
	 */
	$sanitized_values = $cmb->get_sanitized_values( $_POST );

	// Set our post data arguments
	$post_data['post_title']   = $sanitized_values['submitted_post_title'];
	unset( $sanitized_values['submitted_post_title'] );
	
	//$post_data['post_content'] = $sanitized_values['submitted_post_content'];
	//unset( $sanitized_values['submitted_post_content'] );

	// Create the new post
	$new_submission_id = wp_insert_post( $post_data, true );

	// If we hit a snag, update the user
	if ( is_wp_error( $new_submission_id ) ) {
		return $cmb->prop( 'submission_error', $new_submission_id );
	}

	$cmb->save_fields( $new_submission_id, 'post', $sanitized_values );

	/**
	 * Other than post_type and post_status, we want
	 * our uploaded attachment post to have the same post-data
	 */
	unset( $post_data['post_type'] );
	unset( $post_data['post_status'] );
	/*
	// Try to upload the featured image
	$img_id = cdc_frontend_form_photo_upload( $new_submission_id, $post_data );

	// If our photo upload was successful, set the featured image
	if ( $img_id && ! is_wp_error( $img_id ) ) {
		set_post_thumbnail( $new_submission_id, $img_id );
	}
	*/
	/*
	 * Redirect back to the form page with a query variable with the new post ID.
	 * This will help double-submissions with browser refreshes
	 */
	//wp_redirect( esc_url_raw( add_query_arg( 'post_submitted', $new_submission_id ) ) );
	$siteurl 	= get_option('siteurl');
	$add_list = $siteurl.'/address-list';
	wp_redirect( $add_list );
	exit;
}
add_action( 'cmb2_after_init', 'cdc_handle_frontend_new_post_form_submission' );