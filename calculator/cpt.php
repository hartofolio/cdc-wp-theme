<?php
/*-----------------------------
Custom Post Types
-----------------------------*/
add_action( 'init', 'create_post_type' );
function create_post_type() {
	$themeplace = get_bloginfo('template_directory');
	
	/* POST TYPE ADDRESS */
	$labels1 = array(
		'name'               => _x( 'Address', 'post type general name' ),
		'singular_name'      => _x( 'Address', 'post type singular name' ),
		'add_new'            => _x( 'Add New', 'address' ),
		'add_new_item'       => __( 'Add New Address' ),
		'edit_item'          => __( 'Edit Address' ),
		'new_item'           => __( 'New Address' ),
		'all_items'          => __( 'All Addresses' ),
		'view_item'          => __( 'View Address' ),
		'search_items'       => __( 'Search Address' ),
		'not_found'          => __( 'No address found' ),
		'not_found_in_trash' => __( 'No address found in the Trash' ), 
		'parent_item_colon'  => '',
		'menu_name'          => 'Addresses'
	);
	$args1 = array(
		'labels'        => $labels1,
		'public' => true,
		'publicly_queryable' => true,
		'menu_position' => 10,
		'supports'      => array( 'title', 'editor'),
		'has_archive'   => false,
		'show_in_nav_menus' => false,
		'exclude_from_search' => true,
		//'menu_icon' => $themeplace.'/images/icon-address.png'
	);
	register_post_type( 'cdc_address', $args1 );
	
	/* POST TYPE ORDERS */
	$labels2 = array(
		'name'               => _x( 'Order', 'post type general name' ),
		'singular_name'      => _x( 'Order', 'post type singular name' ),
		'add_new'            => _x( 'Add New', 'order' ),
		'add_new_item'       => __( 'Add New Order' ),
		'edit_item'          => __( 'Edit Order' ),
		'new_item'           => __( 'New Order' ),
		'all_items'          => __( 'All Orders' ),
		'view_item'          => __( 'View Order' ),
		'search_items'       => __( 'Search Order' ),
		'not_found'          => __( 'No order found' ),
		'not_found_in_trash' => __( 'No order found in the Trash' ), 
		'parent_item_colon'  => '',
		'menu_name'          => 'Orders'
	);
	$args2 = array(
		'labels'        => $labels2,
		'public' => true,
		'publicly_queryable' => true,
		'menu_position' => 10,
		'supports'      => array( 'title', 'editor'),
		'has_archive'   => false,
		'show_in_nav_menus' => false,
		'exclude_from_search' => true,
		//'menu_icon' => $themeplace.'/images/icon-address.png'
	);
	register_post_type( 'cdc_order', $args2 );
}

/*-----------------
FLUSH-REWRITE
-----------------*/
function my_rewrite_flush(){
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'my_rewrite_flush' );
?>