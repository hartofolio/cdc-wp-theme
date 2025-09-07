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
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<section class="cdc-main-content customer-pages">
	<header class="cust_pages-head-content">
		<div class="box">
			<h1><?php the_title(); ?></h1>
		</div>
	</header>
	<article class="cust_pages-body-content">
		<div class="box">
		<?php 					
			if ( is_user_logged_in() ){
				$arg_ordr = array(
					'posts_per_page' 	=> '-1',
					'author' 			=> $userid,
					'post_type'			=> 'cdc_order',
					'meta_query'		=> array( 
						array(
							'key'	=> 'generatewp_edit_status',
							'value'	=> array('inprocess','confirmed'),
						),
					),
				);
				$ordr_posts = new WP_Query($arg_ordr);
				if($ordr_posts->have_posts()){ 
					$k = 1;
					$url = get_bloginfo('url');		
					echo '<h2 style="font-weight:600;margin-bottom:.5em;">Active Shipment(s) - We are processing them.</h2>';
					echo '<table class="table-customer ordr-list"><thead><tr><th>#</th><th>Name/Label</th><th>Shipment ID</th><th>Destination</th><th>Type<br>Cost</th><th style="text-align:center;">Status</th></tr></thead><tbody>';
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
						
						$order_note 				= get_post_meta( get_the_ID(), 'order_note', true );
						$order_status 				= get_post_meta( get_the_ID(), 'generatewp_edit_status', true );
						
						if(trim($order_discount_code)!==''){
							$cutoff = '<em style="text-decoration:line-through;">CAD '.$order_selected_price.'</em><br><em>CAD '.$order_final_price.'</em><br>(coupon: '.$order_discount_code.')';
						} else{
							$cutoff = '<em>CAD '.$order_final_price.'</em>';
						}
						echo '<tr class="is-'.$order_status.'"><td class="td-numb">'.$k.'</td><td><a title="View Shipment Detail" href="'.get_permalink($post->ID).'"><strong>'.get_the_title().'</strong></a><br><span style="font-size:.8em;line-height:1.1;">'.get_the_date().'</span></td><td>'.$order_id.'</td><td><strong>'.$order_receiver_name.'</strong><br>'.$order_receiver_address.'<br>'.$order_receiver_zip.'</td><td style="text-align:right;">'.$order_selected_service.'<br>'.$cutoff.'</td><td style="text-align:center;">'.$order_status.'</td></tr>';       
						$k++;           
					endwhile; 
					echo '</tbody></table>';
				} else {
					echo '<p><em>You have no any saved address</em></p>';
				}
				wp_reset_query();
			} else {
				echo '<p>Login to see your profile page. <a href="'.$siteurl.'/login">Go to Login Page</a></p>';
			} // endif is_user_logged_in()
			echo '<div class="original-content"><h2>Knowledge Base</h2><div class="original-content-post post">';
			the_content();
			echo '</div></div>';
		?>
		</div><!--.box-->
	</article>
</section>
<?php endwhile; endif; ?>
<?php get_footer('customer'); ?>