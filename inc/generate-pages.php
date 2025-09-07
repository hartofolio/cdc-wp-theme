<?php
/*------------------------
	CREATE PAGES
------------------------*/
add_action( 'after_switch_theme', 'create_page_on_theme_activation' );
function create_page_on_theme_activation(){
    /*
    $new_page_title     = __('About Us','text-domain'); // Page's title
    $new_page_content   = '';                           // Content goes here
    $new_page_template  = 'page-custom-page.php';       // The template to use for the page
    $page_check = get_page_by_title($new_page_title);   // Check if the page already exists
    // Store the above data in an array
    $new_page = array(
            'post_type'     => 'page', 
            'post_title'    => $new_page_title,
            'post_content'  => $new_page_content,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => 'about-us'
    );
    // If the page doesn't already exist, create it
    if(!isset($page_check->ID)){
        $new_page_id = wp_insert_post($new_page);
        if(!empty($new_page_template)){
            update_post_meta($new_page_id, '_wp_page_template', $new_page_template);
        }
    }
	*/
	$pcontent   = '';
	
	$ptitle1     = __('Address List','cdc'); 
	$pslug1		= 'address-list';
    $pcheck1 	= get_page_by_title($ptitle1);   
    $new_page1 = array(
            'post_type'     => 'page', 
            'post_title'    => $ptitle1,
            'post_content'  => $pcontent,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => $pslug1,
    );
    if(!isset($pcheck1->ID)){
        $new_page_id1 = wp_insert_post($new_page1);
    }
	
	$ptitle2     = __('Create Address','cdc'); 
	$pslug2		= 'create-address';
    $pcheck2 	= get_page_by_title($ptitle2);   
    $new_page2 = array(
            'post_type'     => 'page', 
            'post_title'    => $ptitle2,
            'post_content'  => $pcontent,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => $pslug2,
    );
    if(!isset($pcheck2->ID)){
        $new_page_id2 = wp_insert_post($new_page2);
    }
	
	$ptitle3     = __('Do Request','cdc'); 
	$pslug3		= 'do-request';
    $pcheck3 	= get_page_by_title($ptitle3);   
    $new_page3 = array(
            'post_type'     => 'page', 
            'post_title'    => $ptitle3,
            'post_content'  => $pcontent,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => $pslug3,
    );
    if(!isset($pcheck3->ID)){
        $new_page_id3 = wp_insert_post($new_page3);
    }
	
	$ptitle4     = __('My Orders','cdc'); 
	$pslug4		= 'my-orders';
    $pcheck4 	= get_page_by_title($ptitle4);   
    $new_page4 = array(
            'post_type'     => 'page', 
            'post_title'    => $ptitle4,
            'post_content'  => $pcontent,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => $pslug4,
    );
    if(!isset($pcheck4->ID)){
        $new_page_id4 = wp_insert_post($new_page4);
    }
	
	$ptitle5     = __('My Profile','cdc'); 
	$pslug5		= 'my-profile';
    $pcheck5 	= get_page_by_title($ptitle5);   
    $new_page5 = array(
            'post_type'     => 'page', 
            'post_title'    => $ptitle5,
            'post_content'  => $pcontent,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => $pslug5,
    );
    if(!isset($pcheck5->ID)){
        $new_page_id5 = wp_insert_post($new_page5);
    }
	
	$ptitle6     = __('Print','cdc'); 
	$pslug6		= 'print';
    $pcheck6 	= get_page_by_title($ptitle6);   
    $new_page6 = array(
            'post_type'     => 'page', 
            'post_title'    => $ptitle6,
            'post_content'  => $pcontent,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => $pslug6,
    );
    if(!isset($pcheck6->ID)){
        $new_page_id6 = wp_insert_post($new_page6);
    }
	
	$ptitle7     = __('Submit Order','cdc'); 
	$pslug7		= 'submit-order';
    $pcheck7 	= get_page_by_title($ptitle7);   
    $new_page7 = array(
            'post_type'     => 'page', 
            'post_title'    => $ptitle7,
            'post_content'  => $pcontent,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => $pslug7,
    );
    if(!isset($pcheck7->ID)){
        $new_page_id7 = wp_insert_post($new_page7);
    }
	
	$ptitle8     = __('Track','cdc'); 
	$pslug8		= 'track';
    $pcheck8 	= get_page_by_title($ptitle8);   
    $new_page8 = array(
            'post_type'     => 'page', 
            'post_title'    => $ptitle8,
            'post_content'  => $pcontent,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_slug'     => $pslug8,
    );
    if(!isset($pcheck8->ID)){
        $new_page_id8 = wp_insert_post($new_page8);
    }
}

?>