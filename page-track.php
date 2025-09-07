<?php 
$track_id = $result = $post_id = $author_id = '';
$order_title = $order_tracking = '';
if(isset($_POST['submit'])){ //check if form was submitted
  $track_id 	= $_POST['track_id']; //get input text
  $result 		= '<p>There\'s no shipment with ID <strong>'.$track_id.'</strong><br>Make sure you entered correct ID</p>';
  $post_id 		= get_post_id_by_meta_key_and_value('order_id',$track_id);
  if($post_id){
		$order_title 				= get_the_title($post_id);
		$order_sender_address 		= get_post_meta( $post_id, 'order_sender_address', true );
		$order_sender_zip 			= get_post_meta( $post_id, 'order_sender_zip', true );
		
		$order_receiver_address 	= get_post_meta( $post_id, 'order_receiver_address', true );
		$order_receiver_zip 		= get_post_meta( $post_id, 'order_receiver_zip', true );
		
		$order_selected_service 	= get_post_meta( $post_id, 'order_selected_service', true );
		$order_tracks 				= get_post_meta( $post_id, 'order_tracks', true );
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
				$tracks .= '<div><span>'.$clock.'</span><p class="track-desc">'.$desc.'</p></div>';
				if($date !== $prev_date){
					//$tracks .= '</div>';
				}
				$prev_date = date("Y-m-d", $time);
				$k++;
			}
			$tracks .= '</div></div>';
		}
		$author_id 	= get_post_field( 'post_author', $post_id ); 
		
		$result = '<table><tbody>';
		$result .= '<tr><td>Order</td><td>:</td><td>'.$order_title.'</td></tr>';
		$result .= '<tr><td>Origin</td><td>:</td><td>'.$order_sender_address.'<br>'.$order_sender_zip.'</td></tr>';
		$result .= '<tr><td>Destination</td><td>:</td><td>'.$order_receiver_address.'<br>'.$order_receiver_zip.'</td></tr>';
		$result .= '<tr><td>Type</td><td>:</td><td>'.$order_selected_service.'</td></tr>';
		$result .= '</tbody></table>'.$tracks;
		/*------------------------
		Get current user data 003041118SPKZ
		------------------------*/
		if ( is_user_logged_in()){
			global $current_user;
			wp_get_current_user();		
			$userid = get_current_user_id();
			if($author_id == $userid){
				$result .= '<div class="detail-link"><a href="'.get_the_permalink($post_id).'">View Detail of This Shipment</a></div>';
			}
		}
  }
} 
get_header(); 	
?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<section class="cdc-main-content customer-pages">
	<header class="cust_pages-head-content">
		<div class="box">
			<h1><?php the_title(); ?></h1>
		</div>
	</header>
	<article class="cust_pages-body-content">
		<div class="box">
		<p>Enter your Order/Shipment ID in form below, then press "Submit"</p>
		<form action="" method="post">
			<input type="text" name="track_id" placeholder="tracking number"/>
			<input type="submit" name="submit"/>
		</form>	
		<?php echo $result; ?>
		</div><!--.box-->
	</article>
</section>
<?php endwhile; endif; ?>
<?php get_footer('customer'); ?>