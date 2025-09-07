<?php

function options_show_if_front_page( $cmb ) {
	if ( get_option( 'page_on_front' ) !== $cmb->object_id ){
		return false;
	}
	return true;
}
function options_hide_if_front_page( $cmb ) {
	if ( get_option( 'page_on_front' ) == $cmb->object_id ){
		return false;
	}
	return true;
}
function options_show_if_page_aside( $cmb ) {
	if ( 'tmp-aside.php' !== get_page_template_slug($cmb->object_id) ){
		return false;
	}
	return true;
}

add_action( 'cmb2_admin_init', 'cmb2_page_metaboxes' );
/**
 * Define the metabox and field configurations.
 */
function cmb2_page_metaboxes(){
	
	/* GET PAGES */
	$pages = get_pages();
	$listpage = array();
	foreach ( $pages as $page ){
		$listpage[$page->ID] = esc_html__( $page->post_title, 'cmb2' );		
	}
	wp_reset_postdata();
	
	/* GET USERS */
	$users = get_users();
	$listuser = array();
	foreach ( $users as $user ){
		$listuser[$user->ID] = esc_html__( $user->display_name.' ('.$user->user_nicename.')', 'cmb2' );		
	}
	
	$time = current_time( 'timestamp' );

	$prefix = 'option_';

	/**
	 * Initiate the metabox
	 */
	
	/*--------------------------------
	FRONT PAGE
	--------------------------------*/
	$front_cmb = new_cmb2_box( array(
		'id'            => 'frontpage_metabox',
		'title'         => __( 'Home Page Options', 'cmb2' ),
		'object_types'  => array( 'page' ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'show_on_cb' => 'options_show_if_front_page',
		// 'cmb_styles' => false, // false to disable the CMB stylesheet
		// 'closed'     => true, // Keep the metabox closed by default
	) );			
			/*--------------------------------
			Banner
			--------------------------------*/
			$front_cmb->add_field( array(
				'name' => __( '<h2 style="background: #999;font-weight: bold;color: #fff;font-size: 1.15em;">Heading Images</h2>', 'cmb2' ),
				'id'   => $prefix . 'fp_title1',
				'type' => 'title',
			) );
			$banner = $front_cmb->add_field( array(
				'id'          => $prefix . 'banner',
				'type'        => 'group',
				'description' => esc_html__( 'Add slide', 'cmb2' ),
				'options'     => array(
					'group_title'   => esc_html__( 'Slide {#}', 'cmb2' ), // {#} gets replaced by row number
					'add_button'    => esc_html__( 'Add Another Slide', 'cmb2' ),
					'remove_button' => esc_html__( 'Remove Slide', 'cmb2' ),
					'sortable'      => true, // beta
					'closed'     => true, // true to have the groups closed by default
				),
			) );
			$front_cmb->add_group_field( $banner, array(
				'name' => esc_html__( 'Image', 'cmb2' ),
				'id'   => 'image',
				'type' => 'file',
			) );
			
			/*--------------------------------
			Benefit
			--------------------------------*/
			$front_cmb->add_field( array(
				'name' => __( '<h2 style="background: #999;font-weight: bold;color: #fff;font-size: 1.15em;">Benefits</h2>', 'cmb2' ),
				'id'   => $prefix . 'fp_title2',
				'type' => 'title',
			) );
			$hexagons = $front_cmb->add_field( array(
				'id'          => $prefix . 'hexagons',
				'type'        => 'group',
				'description' => esc_html__( 'Add hexagon', 'cmb2' ),
				'options'     => array(
					'group_title'   => esc_html__( 'Hexagon {#}', 'cmb2' ), // {#} gets replaced by row number
					'add_button'    => esc_html__( 'Add Another Hexagon', 'cmb2' ),
					'remove_button' => esc_html__( 'Remove Hexagon', 'cmb2' ),
					'sortable'      => true, // beta
					'closed'     => true, // true to have the groups closed by default
				),
			) );
			$front_cmb->add_group_field( $hexagons, array(
				'name' => esc_html__( 'Line 1', 'cmb2' ),
				'id'   => 'line1',
				'type' => 'text_small',
			) );
			$front_cmb->add_group_field( $hexagons, array(
				'name' => esc_html__( 'Line 2', 'cmb2' ),
				'id'   => 'line2',
				'type' => 'text_small',
			) );
			
			/*--------------------------------
			Why
			--------------------------------*/
			$front_cmb->add_field( array(
				'name' => __( '<h2 style="background: #999;font-weight: bold;color: #fff;font-size: 1.15em;">Why CDC?</h2>', 'cmb2' ),
				'id'   => $prefix . 'fp_title3',
				'type' => 'title',
			) );
			$reasons = $front_cmb->add_field( array(
				'id'          => $prefix . 'reasons',
				'type'        => 'group',
				'description' => esc_html__( 'Add reason', 'cmb2' ),
				'options'     => array(
					'group_title'   => esc_html__( 'Reason {#}', 'cmb2' ), // {#} gets replaced by row number
					'add_button'    => esc_html__( 'Add Another Reason', 'cmb2' ),
					'remove_button' => esc_html__( 'Remove Reason', 'cmb2' ),
					'sortable'      => true, // beta
					'closed'     => true, // true to have the groups closed by default
				),
			) );
			$front_cmb->add_group_field( $reasons, array(
				'name' => esc_html__( 'Icon', 'cmb2' ),
				'id'   => 'icon',
				'type' => 'file',
			) );
			$front_cmb->add_group_field( $reasons, array(
				'name' => esc_html__( 'Title', 'cmb2' ),
				'id'   => 'title',
				'type' => 'text_small',
			) );
			$front_cmb->add_group_field( $reasons, array(
				'name' => esc_html__( 'Short Content', 'cmb2' ),
				'id'   => 'content',
				'type' => 'textarea_small',
			) );	
			$front_cmb->add_group_field( $reasons, array(
				'name'    => esc_html__( 'Text Color', 'cmb2' ),
				'id'      => 'text_color',
				'type'    => 'colorpicker',
				'default' => '#231f20',
				'options' => array(
					'alpha' => true, 
				),
			) );			
			$front_cmb->add_group_field( $reasons, array(
				'name'    => esc_html__( 'Background Color', 'cmb2' ),
				'id'      => 'bg_color',
				'type'    => 'colorpicker',
				//'default' => '#fff',
				'options' => array(
					'alpha' => true, 
				),
			) );	
	/*--------------------------------
	ADDRESS
	--------------------------------*/
	$addr_cmb = new_cmb2_box( array(
		'id'            => 'addrpost_metabox',
		'title'         => __( 'Address Data', 'cmb2' ),
		'object_types'  => array( 'cdc_address' ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		// 'cmb_styles' => false, // false to disable the CMB stylesheet
		// 'closed'     => true, // Keep the metabox closed by default
	) );
			$addr_cmb->add_field( array(
				'name' => esc_html__( 'Email', 'cmb2' ),
				'id'   => $prefix . 'addr_data_email',
				'type' => 'text_email',
			) );
			$addr_cmb->add_field( array(
				'name' => esc_html__( 'Phone', 'cmb2' ),
				'id'   => $prefix . 'addr_data_phone',
				'type' => 'text',
			) );
			$addr_cmb->add_field( array(
				'name' => esc_html__( 'Address', 'cmb2' ),
				'id'   => $prefix . 'addr_data_address',
				'type' => 'textarea',
			) );
			$addr_cmb->add_field( array(
				'name' => esc_html__( 'ZIP', 'cmb2' ),
				'id'   => $prefix . 'addr_data_zip',
				'type' => 'text_small',
			) );
	/*--------------------------------
	ORDER
	--------------------------------*/
	$ordr_cmb = new_cmb2_box( array(
		'id'            => 'ordrpost_metabox',
		'title'         => __( 'Order Data', 'cmb2' ),
		'object_types'  => array( 'cdc_order' ), // Post type
		'context'       => 'after_title',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		// 'cmb_styles' => false, // false to disable the CMB stylesheet
		// 'closed'     => true, // Keep the metabox closed by default
	) );
			$ordr_cmb->add_field( array(
				'name' => esc_html__( 'ID', 'cmb2' ),
				'id'   => 'order_id',
				'type' => 'text',
				'attributes'  	=> array(
					'readonly' 		=> 'readonly',
					'required'    	=> 'required',
				),
			) );
			$ordr_cmb->add_field( array(
				'name'             => esc_html__( 'Status', 'cmb2' ),
				'id'               => 'generatewp_edit_status',
				'type'             => 'select',
				'show_option_none' => false,
				'options'          => array(
					'inprocess'   	=> esc_html__( 'Inprocess', 'cmb2' ),
					'pending' 		=> esc_html__( 'Pending', 'cmb2' ),
					'confirmed' 	=> esc_html__( 'Confirmed', 'cmb2' ),
					'delivered'     => esc_html__( 'Delivered', 'cmb2' ),
					'declined'     	=> esc_html__( 'Declined', 'cmb2' ),						
				),
			) );
			$ordr_cmb->add_field( array(
					'name' 		=> esc_html__( 'Delivery Time', 'cmb2' ),
					'id'   		=> 'order_delivery_time',
					'type' 		=> 'text_datetime_timestamp',
					'description' => __( '<p class="cmb2-metabox-description">When was package delivered?<br><em>( Fill this field when package has been delivered )</em></p>', 'cmb2' ),
				) );
			$ordr_cmb->add_field( array(
				'name' => esc_html__( 'Received by', 'cmb2' ),
				'id'   => 'order_received_by',
				'type' => 'text',
				'description' => __( 'Who did receive the package?<br><em>( Fill this field when package has been delivered )</em>', 'cmb2' ),
			) );
			/*
			$ordr_cmb->add_field( array(
				//'default_cb'	=> 'cdc_order_set_default_from_posted_values',
				'name' 			=> __( 'Pickup Time', 'cmb2' ),
				'id'   			=> 'order_pickup_time',
				'type' 			=> 'text_time',
				//'default' 		=> $time,
				//'attributes'  	=> array(
				//	'required'    	=> 'required',
				//),
			) );
			$ordr_cmb->add_field( array(
				//'default_cb'	=> 'cdc_order_set_default_from_posted_values',
				'name' 			=> __( 'Appointment Time', 'cmb2' ),
				'id'   			=> 'order_appointment_time',
				'type' 			=> 'text_date',
				//'default' 		=> $time,
			) );
			*/
			$trackers = $ordr_cmb->add_field( array(
				'id'          => 'order_tracks',
				'type'        => 'group',
				'description' => esc_html__( 'Add track', 'cmb2' ),
				'options'     => array(
					'group_title'   => esc_html__( 'Track {#}', 'cmb2' ), // {#} gets replaced by row number
					'add_button'    => esc_html__( 'Add Another Track', 'cmb2' ),
					'remove_button' => esc_html__( 'Remove Track', 'cmb2' ),
					'sortable'      => true, // beta
					'closed'     	=> false, // true to have the groups closed by default
				),
			) );
				$ordr_cmb->add_group_field( $trackers, array(
					'name' => esc_html__( 'Current Position', 'cmb2' ),
					'id'   => 'description',
					'type' => 'textarea_small',
				) );	
				$ordr_cmb->add_group_field( $trackers, array(
					'name' 		=> esc_html__( 'Time', 'cmb2' ),
					'id'   		=> 'time',
					'type' 		=> 'text_datetime_timestamp',
					//'default'	=> $time,
				) );
	/*--------------------------------
	DISCOUNT
	--------------------------------*/
	$discount_cmb = new_cmb2_box( array(
		'id'            => 'discountpost_metabox',
		'title'         => __( 'Discount Specification', 'cmb2' ),
		'object_types'  => array( 'cdc_discount' ), // Post type
		'context'       => 'after_title',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		// 'cmb_styles' => false, // false to disable the CMB stylesheet
		// 'closed'     => true, // Keep the metabox closed by default
	) );
			$discount_cmb->add_field( array(
				'name' => esc_html__( 'Code', 'cmb2' ),
				'id'   => 'discount_code',
				'type' => 'text_small',
				'description' => esc_html__( 'Case sensitive!<br>Use combination of alphabet and number only<br>Must be <strong>Unique</strong> to prevent error in cost counting', 'cmb2' ),
				'attributes'  	=> array(
					'required'    	=> 'required',
				),
			) );
			$discount_cmb->add_field( array(
				'name' => esc_html__( 'Amount', 'cmb2' ),
				'id'   => 'discount_amount',
				'type' => 'text_small',
				'description' => esc_html__( 'Number only', 'cmb2' ),
				'attributes'  	=> array(
					'required'    	=> 'required',
				),
			) );
			$discount_cmb->add_field( array(
				'name'             => esc_html__( 'Type', 'cmb2' ),
				'id'               => 'discount_type',
				'type'             => 'select',
				'show_option_none' => false,
				'options'          => array(
					'' 	=> esc_html__( 'Persen of Cost', 'cmb2' ),
					'fixed'   	=> esc_html__( 'Fixed (in CAD)', 'cmb2' ),					
				),
			) );
			$discount_cmb->add_field( array(
				'name'    => esc_html__( 'For who ? ', 'cmb2' ),
				'desc'    => esc_html__( 'who can use this discount code', 'cmb2' ),
				'id'      => 'discount_users',
				'type'    => 'multicheck',
				// 'multiple' => true, // Store values in individual rows
				'options' => $listuser,
				'inline'  => true, // Toggles display to inline
				//'select_all_button' => true,
			) );
}

?>