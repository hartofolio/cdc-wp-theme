<?php get_header(); 
	/*------------------------
	Get current user data
	------------------------*/
	if ( is_user_logged_in() ){
		global $current_user;
		wp_get_current_user();		
		$userid = get_current_user_id();
	}
?>
<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$metas = get_post_meta( get_the_ID() );
	$order_id 					= get_post_meta( get_the_ID(), 'order_id', true );
				
	$order_sender_name 			= get_post_meta( get_the_ID(), 'order_sender_name', true );
	$order_sender_email 		= get_post_meta( get_the_ID(), 'order_sender_email', true );
	$order_sender_phone 		= get_post_meta( get_the_ID(), 'order_sender_phone', true );
	$order_sender_address 		= get_post_meta( get_the_ID(), 'order_sender_address', true );
	$order_sender_zip 			= get_post_meta( get_the_ID(), 'order_sender_zip', true );
	
	$order_receiver_name 		= get_post_meta( get_the_ID(), 'order_receiver_name', true );
	$order_receiver_email 		= get_post_meta( get_the_ID(), 'order_receiver_email', true );
	$order_receiver_phone 		= get_post_meta( get_the_ID(), 'order_receiver_phone', true );
	$order_receiver_address 	= get_post_meta( get_the_ID(), 'order_receiver_address', true );
	$order_receiver_zip 		= get_post_meta( get_the_ID(), 'order_receiver_zip', true );
	
	$order_packages 			= get_post_meta( get_the_ID(), 'order_packages', true );
	
	$order_selected_service 	= get_post_meta( get_the_ID(), 'order_selected_service', true );
	$order_selected_price 		= get_post_meta( get_the_ID(), 'order_selected_price', true );
	$order_final_price 			= get_post_meta( get_the_ID(), 'order_final_price', true );
	$order_discount_code 		= get_post_meta( get_the_ID(), 'order_discount_code', true );
	
	if(trim($order_discount_code)!==''){
		$cutoff = 'CAD <span style="text-decoration:line-through;">'.$order_selected_price.'</span> <strong>'.$order_final_price.'</strong> (coupon: '.$order_discount_code.')';
	} else{
		$cutoff = 'CAD '.$order_final_price;
	}
	
	$order_pickup_location		= get_post_meta( get_the_ID(), 'order_pickup_location', true );
	$order_pickup_time			= get_post_meta( get_the_ID(), 'order_pickup_time', true );
	$order_pickup_date			= get_post_meta( get_the_ID(), 'order_pickup_date', true );
	
	$order_appointment_time		= get_post_meta( get_the_ID(), 'order_appointment_time', true );
	$order_appointment_date		= get_post_meta( get_the_ID(), 'order_appointment_date', true );
	
	$order_delivery_location	= get_post_meta( get_the_ID(), 'order_delivery_location', true );
	
	$order_reference			= get_post_meta( get_the_ID(), 'order_reference', true );
	$order_note 				= get_post_meta( get_the_ID(), 'order_note', true );
	$order_status 				= get_post_meta( get_the_ID(), 'generatewp_edit_status', true );
	$order_tracks 				= get_post_meta( get_the_ID(), 'order_tracks', true );
	$tracks = '';
	if (!empty($order_tracks)){
		//$order_tracks = array_reverse($order_tracks);
		$k = 1;
		$prev_date = '';
		$tracks .= '<div class="tracks">';
		foreach ( (array) $order_tracks as $key => $entry ) {
			$time = $desc = $date = $clock = '';
			if ( isset( $entry['time'] ) ){
				$time = $entry['time'];
				$date = date("Y-m-d", $time);
				$clock = date("H:i:s", $time);
			}
			if ( isset( $entry['description'] ) ) {
				$desc = esc_html($entry['description']);
			}
			if( $date !== $prev_date ){
				if($k==1){ $tracks .= '<div class="track-item track-'.$k.'"><h4 class="track-date">'.$date.'</h4>'; } else { $tracks .= '</div><div class="track-item track-'.$k.'"><h4 class="track-date">'.$date.'</h4>'; }
			}
			$tracks .= '<div><span class="'.$time.'">'.$clock.'</span><p class="track-desc">'.$desc.'</p></div>';
			if($date !== $prev_date){
				//$tracks .= '</div>';
			}
			$prev_date = date("Y-m-d", $time);
			$k++;
		}
		$tracks .= '</div></div>';
	}
?>
<section class="cdc-main-content customer-pages">
	<header class="cust_pages-head-content">
		<div class="box">
			<h1><?php the_title(); ?></h1>
			<?php 
				if ( is_user_logged_in() && ( $userid == get_the_author_meta('ID') || current_user_can( 'administrator' )) ){					
					echo '<div class="shipment-meta clr"><strong>ID : '.$order_id.'</strong><a target="_blank" href="'.$siteurl.'/print/?target='.$post->post_name.'">Print Label</a></div>';
				}
			?>
		</div>
	</header>
	<article class="cust_pages-body-content">
		<div class="box">
		<?php //print_r($metas); 	
			if(current_user_can( 'administrator' )){
				$edit = '<p><a href="'.get_edit_post_link(get_the_ID()).'">[ Edit Status ]</a></p>';
			} else {
				$edit = '';
			}
			if ( is_user_logged_in() && ( $userid == get_the_author_meta('ID') || current_user_can( 'administrator' )) ){
				echo $edit;
				echo '<div class="shipment-status now-is-'.$order_status.'"><strong>'.$order_status.'</strong>'.$tracks.'</div><!-- -->';				
				echo '<ul class="shipment-data">';
				echo '<li><strong>Origin</strong><br>'.$order_sender_name.'<br>'.$order_sender_email.' | '.$order_sender_phone.'<br>'.$order_sender_address.' - '.$order_sender_zip.'</li>';
				echo '<li><strong>Destination</strong><br>'.$order_receiver_name.'<br>'.$order_receiver_email.' | '.$order_receiver_phone.'<br>'.$order_receiver_address.' - '.$order_receiver_zip.'</li>';
				echo '<li><strong>Shipment(s)</strong><br><div class="package-info-group">';
				the_content();
				echo '</div></li>';	
				echo '<li><strong>Service Type</strong><br>'.$order_selected_service.'</li>';
				echo '<li><strong>Total Cost</strong><br>'.$cutoff.'</li>';				
				echo '<li><strong>Pickup Location</strong><br>'.$order_pickup_location.'</li>';				
				echo '<li><strong>Pickup Time</strong><br>'.$order_pickup_date.'<br><span style="font-size:.8em;">[ '.$order_pickup_time.' ]</span></li>';				
				echo '<li><strong>Appointment Time</strong><br>'.$order_appointment_date.'<br><span style="font-size:.8em;">[ '.$order_appointment_time.' ]</span></li>';				
				echo '<li><strong>Delivery Location</strong><br>'.$order_delivery_location.'</li>';				
				echo '<li><strong>Reference</strong><br>'.nl2br($order_reference).'</li>';
				echo '<li><strong>Note</strong><br>'.$order_note.'</li>';
				echo '</ul>';
			} else {
				echo '<p>You don\'t have privilage to access this page!</p>';
			} // endif is_user_logged_in()
		?>
		</div><!--.box-->
	</article>
</section>
<?php endwhile; endif; ?>
<?php get_footer('customer'); ?>