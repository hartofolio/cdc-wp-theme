<?php
/**
 * @link http://webdevstudios.com/2015/03/30/use-cmb2-to-create-a-new-post-submission-form/ Original tutorial
 */


/**
 * Register the form and fields for our front-end submission form
 */
function cdc_create_order_form() {
	$now = current_time( 'timestamp' );
	
	$order_id = $order_total_items = $sender_id = $sender_addres = $sender_zip = $receiver_id = $receiver_addres = $receiver_zip = $shippingOrder = $shipping_order = $shipping_order_name = $shipping_order_price = $package_items = $package_services = '';
	$sender_name = $sender_email = $sender_phone	= '';
	$receiver_name = $receiver_email = $receiver_phone	= '';
	
	if ( isset( $_POST['order_submission'] ) && '1' == $_POST['order_submission'] ) {
		if (isset($_POST['order_id'])) 		{ $order_id 		= $_POST['order_id']; }
		if (isset($_POST['order_total_items'])) 		{ $order_total_items 		= $_POST['order_total_items']; }
		
		/* Sender Data */
		if (isset($_POST['sender_id'])) 	{ $sender_id 		= $_POST['sender_id']; }
		if(trim($sender_id) !==''){
			$sender_id 		= (int)$sender_id;
			$sender_post 	= get_post( $sender_id ); 
			
			$sender_name	= $sender_post->post_title;
			$sender_email	= get_post_meta( $sender_id, 'option_addr_data_email', true );
			$sender_phone	= get_post_meta( $sender_id, 'option_addr_data_phone', true );
			$sender_addres	= get_post_meta( $sender_id, 'option_addr_data_address', true );
			$sender_zip		= get_post_meta( $sender_id, 'option_addr_data_zip', true );
		} else {
			if (isset($_POST['sender_addr']))	{ $sender_addres 	= $_POST['sender_addr']; }
			if (isset($_POST['sender_zip'])) 	{ $sender_zip 		= $_POST['sender_zip']; }
		}
		//if (isset($_POST['sender_addr'])) 	{ $sender_addr 		= $_POST['sender_addr']; }
		//if (isset($_POST['sender_zip'])) 	{ $sender_zip 		= $_POST['sender_zip']; }
		
		/* Receiver Data */
		if (isset($_POST['receiver_id'])) 	{ $receiver_id 		= $_POST['receiver_id']; }
		if(trim($receiver_id) !==''){
			$receiver_id 		= $_POST['receiver_id'];
			$receiver_post 		= get_post( $receiver_id ); 
			
			$receiver_name		= $receiver_post->post_title;
			$receiver_email		= get_post_meta( $receiver_id, 'option_addr_data_email', true );
			$receiver_phone		= get_post_meta( $receiver_id, 'option_addr_data_phone', true );
			$receiver_addres	= get_post_meta( $receiver_id, 'option_addr_data_address', true );
			$receiver_zip		= get_post_meta( $receiver_id, 'option_addr_data_zip', true );					
		} else {
			if (isset($_POST['receiver_addr'])) { $receiver_addres 	= $_POST['receiver_addr']; }
			if (isset($_POST['receiver_zip'])) { $receiver_zip 		= $_POST['receiver_zip']; }
		}
		//if (isset($_POST['receiver_addr'])) { $receiver_addr 	= $_POST['receiver_addr']; }
		//if (isset($_POST['receiver_zip'])) 	{ $receiver_zip 	= $_POST['receiver_zip']; }
		
		if (isset($_POST['package_items']))		{ $package_items 		= $_POST['package_items']; }
		if (isset($_POST['package_services']))	{ $package_services 	= $_POST['package_services']; }		
		
		if (isset($_POST['services'])){
			$shippingOrder 			= $_POST['services']; 
			$shipping_order 		= explode('|', $shippingOrder);
			$shipping_order_name 	= $shipping_order[0];
			$shipping_order_price 	= $shipping_order[1];
		}		
	}
	$ocmb = new_cmb2_box( array(
		'id'           => 'cdc-create-order-form',
		'object_types' => array( 'cdc_order' ),
		'hookup'       => false,
		'save_fields'  => false,
	) );
	$ocmb->add_field( array(
		'name'    => __( 'Label', 'cdc' ),
		'id'      => 'order_title',
		'type'    => 'text',
		/*
		'default' => ! empty( $_POST['order_title'] )
			? $_POST['order_title']
			: __( 'New Order', 'cdc' ),
		*/
		'default' => __( 'Order - '.$order_id, 'cdc' ),	
		'attributes'  => array(
			'required'    => 'required',
		), 
		
	) );
	$ocmb->add_field( array(
		'name'       	=> __( 'Order ID', 'cdc' ),
		'id'         	=> 'order_id',
		'type'       	=> 'text',
		'default' 		=> $order_id,
		'attributes'  	=> array(
			'readonly' 		=> 'readonly',
			'required'    	=> 'required',
		),
	) );
	
	/* GET SENDER DATA */
	if($sender_id == ''){
		$ocmb->add_field( array(
			'name'       	=> __( 'Name', 'cdc' ),
			'id'         	=> 'order_sender_name',
			'type'       	=> 'text',
			'attributes'  	=> array(
				'placeholder' 	=> 'name',
				'required'    	=> 'required',
			),
			'before_row' => '<div class="sender-group person-info-group"><h2>Sender</h2>',
		) );
		$ocmb->add_field( array(
			'name'       	=> __( 'Email', 'cdc' ),
			'id'         	=> 'order_sender_email',
			'type'       	=> 'text_email',
			'attributes'  	=> array(
				'placeholder' 	=> 'example@mail.com',
				'required'    	=> 'required',
			),
		) );
		$ocmb->add_field( array(
			'name'       	=> __( 'Phone', 'cdc' ),
			'id'         	=> 'order_sender_phone',
			'type'       	=> 'text',
			'attributes'  	=> array(
				'required'    	=> 'required',
			),
		) );
	} else {
		$ocmb->add_field( array(
			'name'       	=> __( 'Name', 'cdc' ),
			'id'         	=> 'order_sender_name',
			'type'       	=> 'text',
			'default' 		=> $sender_name,
			'attributes'  	=> array(
				'readonly' 		=> 'readonly',
				'required'    	=> 'required',
			),
			'before_row' => '<div class="sender-group person-info-group"><h2>Sender</h2>',
		) );
		$ocmb->add_field( array(
			'name'       	=> __( 'Email', 'cdc' ),
			'id'         	=> 'order_sender_email',
			'type'       	=> 'text_email',
			'default' 		=> $sender_email,
			'attributes'  	=> array(
				'readonly' 		=> 'readonly',
				'required'    	=> 'required',
			),
		) );
		$ocmb->add_field( array(
			'name'       	=> __( 'Phone', 'cdc' ),
			'id'         	=> 'order_sender_phone',
			'type'       	=> 'text',
			'default' 		=> $sender_phone,
			'attributes'  	=> array(
				'readonly' 		=> 'readonly',
				'required'    	=> 'required',
			),
		) );
	}
	$ocmb->add_field( array(
		'name'       	=> __( 'Address', 'cdc' ),
		'id'         	=> 'order_sender_address',
		'type'       	=> 'textarea_small',
		'default' 		=> $sender_addres,
		'attributes'  	=> array(
			'readonly' 		=> 'readonly',
			'required'    	=> 'required',
		),
	) );
	$ocmb->add_field( array(
		'name'       	=> __( 'Postal Code', 'cdc' ),
		'id'         	=> 'order_sender_zip',
		'type'       	=> 'text_small',
		'default' 		=> $sender_zip,
		'attributes'  	=> array(
			'readonly' 		=> 'readonly',
			'required'    	=> 'required',
		),
		'after_row' => '</div><!-- .sender-group -->',
	) );
	
	/* GET RECEIVER DATA */
	if($receiver_id == ''){
		$ocmb->add_field( array(
			'name'       	=> __( 'Name', 'cdc' ),
			'id'         	=> 'order_receiver_name',
			'type'       	=> 'text',
			'attributes'  	=> array(
				'placeholder' 	=> 'name',
				'required'    	=> 'required',
			),
			'before_row' => '<div class="receiver-group person-info-group"><h2>receiver</h2>',
		) );
		$ocmb->add_field( array(
			'name'       	=> __( 'Email', 'cdc' ),
			'id'         	=> 'order_receiver_email',
			'type'       	=> 'text_email',
			'attributes'  	=> array(
				'placeholder' 	=> 'example@mail.com',
				'required'    	=> 'required',
			),
		) );
		$ocmb->add_field( array(
			'name'       	=> __( 'Phone', 'cdc' ),
			'id'         	=> 'order_receiver_phone',
			'type'       	=> 'text',
			'attributes'  	=> array(
				'required'    	=> 'required',
			),
		) );
	} else {
		$ocmb->add_field( array(
			'name'       	=> __( 'Name', 'cdc' ),
			'id'         	=> 'order_receiver_name',
			'type'       	=> 'text',
			'default' 		=> $receiver_name,
			'attributes'  	=> array(
				'readonly' 		=> 'readonly',
				'required'    	=> 'required',
			),
			'before_row' => '<div class="receiver-group person-info-group"><h2>Receiver</h2>',
		) );
		$ocmb->add_field( array(
			'name'       	=> __( 'Email', 'cdc' ),
			'id'         	=> 'order_receiver_email',
			'type'       	=> 'text_email',
			'default' 		=> $receiver_email,
			'attributes'  	=> array(
				'readonly' 		=> 'readonly',
				'required'    	=> 'required',
			),
		) );
		$ocmb->add_field( array(
			'name'       	=> __( 'Phone', 'cdc' ),
			'id'         	=> 'order_receiver_phone',
			'type'       	=> 'text',
			'default' 		=> $receiver_phone,
			'attributes'  	=> array(
				'readonly' 		=> 'readonly',
				'required'    	=> 'required',
			),
		) );
	}
	$ocmb->add_field( array(
		'name'       	=> __( 'Address', 'cdc' ),
		'id'         	=> 'order_receiver_address',
		'type'       	=> 'textarea_small',
		'default' 		=> $receiver_addres,
		'attributes'  	=> array(
			'readonly' 		=> 'readonly',
			'required'    	=> 'required',
		),
	) );
	$ocmb->add_field( array(
		'name'       	=> __( 'Postal Code', 'cdc' ),
		'id'         	=> 'order_receiver_zip',
		'type'       	=> 'text_small',
		'default' 		=> $receiver_zip,
		'attributes'  	=> array(
			'readonly' 		=> 'readonly',
			'required'    	=> 'required',
		),
		'after_row' => '</div><!-- .receiver-group -->',
	) );
	$ocmb->add_field( array(
		'name' => '',
		'type' => 'title',
		'id' => 'freights_title',
		'before_row' => '<div class="package-info-group"><h2>Shipment(s)</h2>'.$package_items.'<br>'.$package_services.'</div>',
	) );
	$ocmb->add_field( array(
		'name'       	=> __( 'Packages', 'cdc' ),
		'id'         	=> 'order_packages',
		'type'       	=> 'textarea_code',
		'show_names'	=> false,
		'default' 		=> $package_items.$package_services,
		'classes'		=> 'cmb-packages-data',
		'attributes'  	=> array(
			'readonly' 		=> 'readonly',
			'required'    	=> 'required',
		),					
	) );
	$ocmb->add_field( array(
		'name'       	=> __( 'Type', 'cdc' ),
		'id'         	=> 'order_selected_service',
		'type'       	=> 'text',
		'default' 		=> $shipping_order_name,
		'attributes'  	=> array(
			'readonly' 		=> 'readonly',
			'required'    	=> 'required',
		),					
		'before_row' => '<div class="service-info-group"><h2>Selected Service</h2>',
	) );	
	$ocmb->add_field( array(
		'id'   => 'order_selected_price',
		'type' => 'hidden',
		'default' => $shipping_order_price,
	) );
	$ocmb->add_field( array(
		'id'   => 'order_discount_code',
		'type' => 'hidden',
		'default' => '',
	) );	
	$ocmb->add_field( array(
		'name'       	=> __( 'Cost (<em>CAD</em>)', 'cdc' ),
		'id'         	=> 'order_final_price',
		'type'       	=> 'text_small',
		'default' 		=> $shipping_order_price,
		'attributes'  	=> array(
			'readonly' 		=> 'readonly',
			'required'    	=> 'required',
		),
		'before_field'	=> '<div id="pricing-message"></div>',
		'after_row' => '</div><!-- .service-info-group -->',
	) );
	$ocmb->add_field( array(
		'default_cb' 	=> 'cdc_order_set_default_from_posted_values',
		'name'       	=> __( 'Pickup Location <span class="is_req">*</span>', 'cdc' ),
		'id'         	=> 'order_pickup_location',
		'type'       	=> 'text',
		'attributes'  	=> array(
			'required'    	=> 'required',
		),
		'before_row' => '<div class="pickupdelivery-info-group"><h2>Pickup & Delivery</h2>',
	) );
	$ocmb->add_field( array(
		//'default_cb'	=> 'cdc_order_set_default_from_posted_values',
		'name' 			=> __( 'Pickup Time <span class="is_req">*</span>', 'cmb2' ),
		'id'   			=> 'order_pickup_time',
		'type' 			=> 'text_time',
		//'default' 		=> $now,
		'attributes'  	=> array(
			'required'    	=> 'required',
		),
	) );
	$ocmb->add_field( array(
		//'default_cb'	=> 'cdc_order_set_default_from_posted_values',
		'name' 			=> __( 'Pickup Date <span class="is_req">*</span>', 'cmb2' ),
		'id'   			=> 'order_pickup_date',
		'type' 			=> 'text_date',
		//'default' 		=> $now,
		'attributes'  	=> array(
			'required'    	=> 'required',
		),
	) );
	$ocmb->add_field( array(
		//'default_cb'	=> 'cdc_order_set_default_from_posted_values',
		'name' 			=> __( 'Appointment Time <span class="is_req">*</span>', 'cmb2' ),
		'id'   			=> 'order_appointment_time',
		'type' 			=> 'text_time',
		//'default' 		=> $now,
		'attributes'  	=> array(
			'required'    	=> 'required',
		),
	) );
	$ocmb->add_field( array(
		//'default_cb'	=> 'cdc_order_set_default_from_posted_values',
		'name' 			=> __( 'Appointment Date <span class="is_req">*</span>', 'cmb2' ),
		'id'   			=> 'order_appointment_date',
		'type' 			=> 'text_date',
		//'default' 		=> $now,
		'attributes'  	=> array(
			'required'    	=> 'required',
		),
	) );
	$ocmb->add_field( array(
		'default_cb' 	=> 'cdc_order_set_default_from_posted_values',
		'name'       	=> __( 'Delivery Location <span class="is_req">*</span>', 'cdc' ),
		'id'         	=> 'order_delivery_location',
		'type'       	=> 'text',
		'attributes'  	=> array(
			'required'    	=> 'required',
		),
		'after_row' => '</div><!-- .pickupdelivery-info-group -->',
	) );
	$ocmb->add_field( array(
		'default_cb' => 'cdc_order_set_default_from_posted_values',
		'name'       => __( 'Reference (optional)', 'cdc' ),
		'id'         => 'order_reference',
		'type'       => 'textarea_small',
		'before_row' => '<div class="additional-info-group">',
	) );
	$ocmb->add_field( array(
		'default_cb' => 'cdc_order_set_default_from_posted_values',
		'name'       => __( 'Note (optional)', 'cdc' ),
		'id'         => 'order_note',
		'type'       => 'textarea_small',
		'after_row' => '</div><!-- .additional-info-group -->',
	) );
	$ocmb->add_field( array(
		'id'   => 'order_total_items',
		'type' => 'hidden',
		'default' => $order_total_items,
	) );
	$ocmb->add_field( array(
		'id'   => 'generatewp_edit_status',
		'type' => 'hidden',
		'default' => 'inprocess',
	) );
	
}
add_action( 'cmb2_init', 'cdc_create_order_form' );

/**
 * Sets the front-end-post-form field values if form has already been submitted.
 *
 * @return string
 */
function cdc_order_set_default_from_posted_values( $args, $field ) {
	if ( ! empty( $_POST[ $field->id() ] ) ) {
		return $_POST[ $field->id() ];	}

	return '';
}

/**
 * Gets the front-end-post-form cmb instance
 *
 * @return CMB2 object
 */
function cdc_order_frontend_cmb2_get() {
	// Use ID of metabox in cdc_frontend_form_register
	$metabox_ido = 'cdc-create-order-form';

	// Post/object ID is not applicable since we're using this form for submission
	$object_ido  = 'fake-object-id';

	// Get CMB2 metabox object
	return cmb2_get_metabox( $metabox_ido, $object_ido );
}

/**
 * Handle the cmb_frontend_form shortcode
 *
 * @param  array  $atts Array of shortcode attributes
 * @return string       Form html
 */
function cdc_order_frontend_form_submission_shortcode( $attso = array(), $content = '' ) {
//function cdc_order_frontend_form_submission_shortcode( $attso = array() ) {	
	
	// Get CMB2 metabox object
	$ocmb = cdc_order_frontend_cmb2_get();

	// Get $cmb object_types
	$post_typeso = $ocmb->prop( 'object_types' );

	// Current user
	$user_ido = get_current_user_id();

	// Parse attributes
	$attso = shortcode_atts( array(
		'post_author' => $user_ido, // Current user, or admin
		'post_status' => 'publish',
		'post_type'   => reset( $post_typeso ), // Only use first object_type in array		
	), $attso, 'cmb_order' );

	/*
	 * Let's add these attributes as hidden fields to our cmb form
	 * so that they will be passed through to our form submission
	 */
	foreach ( $attso as $key => $value ) {		
		$ocmb->add_hidden_field( array(
			'field_args'  => array(
				'id'    => "attso[$key]",
				'type'  => 'hidden',
				'default' => $value,
			),
		) );					
	}

	// Initiate our output variable
	$output = '';

	// Get any submission errors
	if ( ( $error = $ocmb->prop( 'submission_error' ) ) && is_wp_error( $error ) ) {
		// If there was an error with the submission, add it to our ouput.
		$output .= '<h3>' . sprintf( __( 'There was an error in the submission: %s', 'cdc' ), '<strong>'. $error->get_error_message() .'</strong>' ) . '</h3>';
	}

	// If the post was submitted successfully, notify the user.
	if ( isset( $_GET['post_submitted'] ) && ( $post = get_post( absint( $_GET['post_submitted'] ) ) ) ) {

		// Get submitter's name
		$user_infoo = get_userdata($user_ido);
		$nicenameo = $user_infoo->user_nicename;
	
		$name = get_post_meta( $post->ID, 'submitted_author_name', 1 );
		$name = $name ? ' '. $name : '';

		// Add notice of submission to our output
		$output .= '<h3>' . sprintf( __( 'Thank you%s, your new post has been submitted and is pending review by a site administrator.', 'cdc' ), esc_html( $nicenameo ) ) . '</h3>';
	}

	// Get our form
	$output .= cmb2_get_metabox_form( $ocmb, 'fake-object-id', array( 'save_button' => __( 'Submit Order', 'cdc' ) ) );

	return $output;
}
add_shortcode( 'cmb_order', 'cdc_order_frontend_form_submission_shortcode' );

/**
 * Handles form submission on save. Redirects if save is successful, otherwise sets an error message as a cmb property
 *
 * @return void
 */
function cdc_handle_frontend_new_order_form_submission() {

	// If no form submission, bail
	if ( empty( $_POST ) || ! isset( $_POST['submit-cmb'], $_POST['object_id'] ) ) {
		return false;
	}

	// Get CMB2 metabox object
	$ocmb = cdc_order_frontend_cmb2_get();

	$post_datao = array();

	// Get our shortcode attributes and set them as our initial post_data args
	/*
	if ( isset( $_POST['atts'] ) ) {
		$field_error = '';
		foreach ( (array) $_POST['atts'] as $key => $value ) {
			if(trim($value) !=='' ){ 
				$post_data[ $key ] = sanitize_text_field( $value );
			} else {
				$field_error .= 'error on '.$key;
			}
		}
		
		if(trim($field_error) !==''){  
			return $cmb->prop( 'submission_error', new WP_Error( 'post_data_missing', __( 'All fields must be filled bro!' ) ) ); 
		} else {
			unset( $_POST['atts'] );		
		}
		
	} else {
		return $cmb->prop( 'submission_error', new WP_Error( 'post_data_missing', __( 'All fields must be filled sis!' ) ) );
	} */
	
	if ( isset( $_POST['attso'] ) ) {
		foreach ( (array) $_POST['attso'] as $key => $value ) {
			$post_datao[ $key ] = sanitize_text_field( $value );
		}
		unset( $_POST['attso'] );
	}

	// Check security nonce
	if ( ! isset( $_POST[ $ocmb->nonce() ] ) || ! wp_verify_nonce( $_POST[ $ocmb->nonce() ], $ocmb->nonce() ) ) {
		return $ocmb->prop( 'submission_error', new WP_Error( 'security_fail', __( 'Security check failed.' ) ) );
	}

	// Check title submitted
	if ( empty( $_POST['order_title'] ) ) {
		return $ocmb->prop( 'submission_error', new WP_Error( 'post_data_missing', __( 'New post requires a title.' ) ) );
	}

	// And that the title is not the default title
	if ( $ocmb->get_field( 'order_title' )->default() == $_POST['order_title'] ) {
		return $ocmb->prop( 'submission_error', new WP_Error( 'post_data_missing', __( 'Please enter a new title.' ) ) );
	}

	/**
	 * Fetch sanitized values
	 */
	$sanitized_valueso = $ocmb->get_sanitized_values( $_POST );

	// Set our post data arguments
	$post_datao['post_title']   = $sanitized_valueso['order_title'];
	unset( $sanitized_valueso['order_title'] );
	
	$post_datao['post_content'] = $sanitized_valueso['order_packages'];
	unset( $sanitized_valueso['order_packages'] );

	// Create the new post
	$new_submission_ido = wp_insert_post( $post_datao, true );

	// If we hit a snag, update the user
	if ( is_wp_error( $new_submission_ido ) ) {
		return $ocmb->prop( 'submission_error', $new_submission_ido );
	}

	$ocmb->save_fields( $new_submission_ido, 'post', $sanitized_valueso );

	/**
	 * Other than post_type and post_status, we want
	 * our uploaded attachment post to have the same post-data
	 */
	unset( $post_datao['post_type'] );
	unset( $post_datao['post_status'] );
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
	$add_list = $siteurl.'/my-orders';
	wp_redirect( $add_list );
	exit;
}
add_action( 'cmb2_after_init', 'cdc_handle_frontend_new_order_form_submission' );