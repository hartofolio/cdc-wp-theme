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

<section class="cdc-main-content customer-pages">
	<header class="cust_pages-head-content">
		<div class="box">
			<h1><?php the_title(); ?></h1>
			<p>Click on Order <strong>Name/Label</strong> to see detail of the Shipping Order.</p>
		</div>
	</header>
	<article class="cust_pages-body-content">
		
		<?php 					
			if ( is_user_logged_in() ){
				if( current_user_can( 'delete_cdc_address' ) ) {
					echo '<!-- user can delete address -->';
				} else {
					echo '<!-- user can NOT delete address -->';
				}
				
				$ppp = 5;
				$date_start = $date_end = '';
				$checked = $show_name = $show_type = $show_destination = $show_status = '';
				
				if(isset($_GET['all'])){ $ppp = -1; $checked = 'checked'; }
				if(isset($_GET['date_start'])){ $date_start = $_GET['date_start']; }
				if(isset($_GET['date_end'])){ $date_end 	= $_GET['date_end']; }
				
				if(isset($_GET['show_name'])){ 			$show_name 			= 'checked'; }
				if(isset($_GET['show_type'])){ 			$show_type 			= 'checked'; }
				if(isset($_GET['show_destination'])){ 	$show_destination 	= 'checked'; }
				if(isset($_GET['show_status'])){ 		$show_status 		= 'checked'; }
					
				echo '<div class="box">';
				echo '<p><a href="'.$siteurl.'/do-request">[+] Add New Order</a></p>';
				$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
				//$ppp = 5;
				$arg_ordr = array(
					'posts_per_page' 	=> $ppp,
					'author' 			=> $userid,
					'post_type'			=> 'cdc_order',
					'paged' 			=> $paged,
				);
				$ordr_posts = new WP_Query($arg_ordr);
				if($ordr_posts->have_posts()){ 
					echo '<div class="filterer"><form method="get" action=""><ul><li><label for="date_start">Start Date</label><input id="date_start" type="text" class="date-picker" value="'.$date_start.'" name="date_start"></li><li><label for="date_end">End Date</label><input id="date_end" type="text" class="date-picker" value="'.$date_end.'" name="date_end"></li><li><button id="clrdate">Clear Date</button></li></ul><div class="hr"></div><p>Show more data</p><ul>';
					echo '<li><input id="show_name" type="checkbox" name="show_name" value="true" '.$show_name.'><label for="show_name">Name/Label</label></li>';
					echo '<li><input id="show_type" type="checkbox" name="show_type" value="true" '.$show_type.'><label for="show_type">Service Type</label></li>';
					echo '<li><input id="show_destination" type="checkbox" name="show_destination" value="true" '.$show_destination.'><label for="show_destination">Shipment Destination</label></li>';
					echo '<li><input id="show_status" type="checkbox" name="show_status" value="true" '.$show_status.'><label for="show_status">Status</label></li>';
					echo '</ul><div class="hr"></div><p><input id="all" type="checkbox" name="all" value="all" '.$checked.'><label for="all">Show All <em>(no paging)</em></label></p><p><input type="submit" value="FILTER"></p></form></div>';					
					echo '</div><!--.box-->';
					
					$k = 1;
					if($paged == 1){
						$no = $k;
					} else{
						$no = ($paged-1) * $ppp + 1;
					}
					$url = get_bloginfo('url');					
					echo '<div class="table-box"><table class="table-customer ordr-list '.$paged.'" id="table-orders"><thead><tr><th>#</th>';
					if($show_name  == 'checked'){ echo '<th>Name/Label</th>'; }
					echo '<th>Date</th><th>Shipment ID</th><th>Pcs</th><th>Pickup Location</th><th>Pickup Time</th><th>Appointment Time</th><th>Delivery Location</th><th>Delivery Time</th><th>Received by</th><th>Cost</th>';
					if($show_type  == 'checked'){ echo '<th>Type</th>'; }
					if($show_destination  == 'checked'){ echo '<th>Destination</th>'; }
					if($show_status  == 'checked'){ echo '<th style="text-align:center;">Status</th>'; }
					echo '</tr></thead><tbody>';
					
					echo '<tr style="display:none;"><td>#</td>';
					if($show_name  == 'checked'){ echo '<td>Name/Label</td>'; }
					echo '<td>Date</td><td>Shipment ID</td><td>Pcs</td><td>Pickup Location</td><td>Pickup Time</td><td>Appointment Time</td><td>Delivery Location</td><td>Delivery Time</td><td>Received by</td><td>Cost</td>';
					if($show_type  == 'checked'){ echo '<td>Type</td>'; }
					if($show_destination  == 'checked'){ echo '<td>Destination</td>'; }
					if($show_status  == 'checked'){ echo '<td>Status</td>'; }
					echo '</tr>'; 
						
					while($ordr_posts->have_posts()) : $ordr_posts->the_post();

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
						
						$order_pickup_location		= get_post_meta( get_the_ID(), 'order_pickup_location', true );
						$order_pickup_time			= get_post_meta( get_the_ID(), 'order_pickup_time', true );
						$order_pickup_date			= get_post_meta( get_the_ID(), 'order_pickup_date', true );
						
						$order_appointment_time		= get_post_meta( get_the_ID(), 'order_appointment_time', true );
						$order_appointment_date		= get_post_meta( get_the_ID(), 'order_appointment_date', true );
						
						$order_delivery_location	= get_post_meta( get_the_ID(), 'order_delivery_location', true );
						
						$order_received_by			= get_post_meta( get_the_ID(), 'order_received_by', true );
						$order_delivery_time		= get_post_meta( get_the_ID(), 'order_delivery_time', true );
						if(trim($order_delivery_time) !==''){
							$ddate = date("Y-m-d", $order_delivery_time);
							$dclock = '['.date("H:i:s", $order_delivery_time).']';
						} else {
							$ddate = $dclock = '';
						}
						
						$order_total_items 				= get_post_meta( get_the_ID(), 'order_total_items', true );
						
						$order_note 				= get_post_meta( get_the_ID(), 'order_note', true );
						$order_status 				= get_post_meta( get_the_ID(), 'generatewp_edit_status', true );
						
						if(trim($order_discount_code)!==''){
							$cutoff = '<em>CAD '.$order_final_price.'</em> <br>( <em style="text-decoration:line-through;">CAD '.$order_selected_price.'</em> | coupon: '.$order_discount_code.' )';
						} else{
							$cutoff = '<em>CAD '.$order_final_price.'</em>';
						}
						
						echo '<tr class="is-'.$order_status.'"><td class="td-numb"><a title="View Detail" href="'.get_permalink($post->ID).'">'.$no.'</a></td>';
						if($show_name  == 'checked'){ echo '<td><a title="View Detail" href="'.get_permalink($post->ID).'"><strong>'.get_the_title().'</strong></a></td>'; }
						echo '<td>'.get_the_date().'</td><td>'.$order_id.'</td><td style="text-align:right;">'.$order_total_items.'</td><td>'.$order_pickup_location.'</td><td>'.$order_pickup_date .' ['.$order_pickup_time.']</td><td>'.$order_appointment_date.' ['.$order_appointment_time.']</td><td>'.$order_delivery_location.'</td><td>'.$ddate.' '.$dclock.'</td><td>'.$order_received_by.'</td><td style="text-align:right;">'.$cutoff.'</td>';
						if($show_type  == 'checked'){ echo '<td>'.$order_selected_service.'</td>'; }
						if($show_destination  == 'checked'){ echo '<td><strong>'.$order_receiver_name.'</strong> <br>( '.$order_receiver_address.' '.$order_receiver_zip.' )</td>'; }
						if($show_status  == 'checked'){ echo '<td style="text-align:center;">'.$order_status.'</td>'; }
						echo '</tr>';       
						$k++; $no++;       
					endwhile; 
					echo '</tbody></table></div>';
					?><div class="box"><div class="paging">
						<?php 
							echo paginate_links( array(
								'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
								'total'        => $ordr_posts->max_num_pages,
								'current'      => max( 1, get_query_var( 'paged' ) ),
								'format'       => '?paged=%#%',
								'show_all'     => false,
								'type'         => 'plain',
								'end_size'     => 2,
								'mid_size'     => 1,
								'prev_next'    => true,
								'prev_text'    => sprintf( '<i></i> %1$s', __( '&laquo; Newer', 'cdc' ) ),
								'next_text'    => sprintf( '%1$s <i></i>', __( 'Older &raquo;', 'cdc' ) ),
								'add_args'     => false,
								'add_fragment' => '',
							) );
						?>
					</div><div class="table-actions" style="text-align:right;"><br><a class="getfile" href="#">Download CSV</a></div></div><!--.box--><?php
				} else {
					echo '<div class="box"><p><em>You have no any saved address</em></p></div><!--.box-->';
				}
				wp_reset_query();
			} else {
				echo '<div class="box"><p>Login to see your saved address list. <a href="'.$siteurl.'/login">Go to Login Page</a></p></div><!--.box-->';
			} // endif is_user_logged_in()
		?>
		
	</article>
</section>
<script>
	$('.getfile').click( function(){ 
		exportTableToCSV.apply(this, [$('#table-orders'), 'my-orders.csv']);
		//return false;
	});
	$('#clrdate').click( function(){ 
		 $(".date-picker").val('');
		 return false;
	});
	$(document).ready(function(){	
		$('.date-picker').dcalendarpicker();
	});
</script>
<?php get_footer('customer'); ?>