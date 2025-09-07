<?php 
/*
-- $_POST['action'] and $_POST['subtotal'] from ajax data
*/
if ( is_user_logged_in() ){
	global $current_user;
	wp_get_current_user();		
	$userid = get_current_user_id();
}
if (isset($_POST['action'])){
	$error 			= '';
	$msg 			= '';
	$cost_total 	= $_POST['subtotal'];
	$success		= false;
	
	$disc_code 		= $_POST['action'];
	$cost_subtotal 	= (float)$_POST['subtotal'];
	$disc_id = get_post_id_by_meta_key_and_value('discount_code', $disc_code);
	
	$rows = array();
	if($disc_id){		
		$discount_amount 	= (float)get_post_meta( $disc_id, 'discount_amount', true );
		$discount_type 		= get_post_meta( $disc_id, 'discount_type', true );
		$discount_users 	= get_post_meta( $disc_id, 'discount_users', true );
		if(in_array($userid, $discount_users)){
			
			if($discount_type == '' || $discount_type == 'persen'){
				if( ($discount_amount > 0) && ($discount_amount <= 100) ){
					$error 		= '<span style="color:#33cc33">Coupon Applied</span>';
					$cost_total = $cost_subtotal * (100 - $discount_amount) / 100;
					$msg 		= '<p class="has-new-price"><span style="text-decoration:line-through;">'.$cost_subtotal.'</span></p>';
					$success	= true;
				} else {
					$error 		= '<span style="color:#f00;">Invalid Coupon Code</span>'; // Error discount amount setting > 100%
					$cost_total = $cost_subtotal;
				}
			} else{
				if( ($discount_amount > 0) && ($discount_amount < $cost_subtotal) ){
					$error 		= '<span style="color:#33cc33">Coupon Applied</span>';
					$cost_total = $cost_subtotal - $discount_amount;
					$msg 		= '<p class="has-new-price"><span style="text-decoration:line-through;">'.$cost_subtotal.'</span></p>';
					$success	= true;
				} else if($discount_amount >= $cost_subtotal){
					$error 		= '<span style="color:#33cc33">Coupon Applied</span>';
					$cost_total = 0;
					$msg 		= '<p class="has-new-price"><span style="text-decoration:line-through;">'.$cost_subtotal.'</span></p>';
					$success	= true;
				} else {
					$error 		= '<span style="color:#f00;">Invalid Coupon Code</span>'; // Error discount amount setting > subtotal
					$cost_total = $cost_subtotal;
				}
			}
		} else { $error = '<span style="color:#f00;">You Can\'t Use This Coupon Code</span>'; }
	} else {
		$error = '<span style="color:#f00;">Invalid Coupon Code</span>';
	}	
	$rows = array('finalcost' => $cost_total, 'error' => $error, 'message' => $msg, 'sukses' => $success);
	$json = json_encode($rows);     
	echo $json;
	
	exit;
} 
get_header(); 
	/*------------------------
	Get current user data
	------------------------
	if ( is_user_logged_in() ){
		global $current_user;
		wp_get_current_user();		
		$userid = get_current_user_id();
	} */
?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<section class="cdc-main-content customer-pages">
	<header class="cust_pages-head-content">
		<div class="box">
			<h1>Create Order : Step II</h1>
		</div>
	</header>
	<article class="cust_pages-body-content">
		<div class="box">
		<?php 					
			if ( is_user_logged_in() ){			
			
				$order_id = $sender_id = $sender_addres = $sender_zip = $receiver_id = $receiver_addres = $receiver_zip = $shippingOrder = $shipping_order = $shipping_order_name = $shipping_order_price = $package_items = $package_services = '';
				
				if ($_SERVER ["REQUEST_METHOD"] == "POST") {
					if( current_user_can( 'delete_cdc_address' ) ) {
						echo '<!-- user can delete address -->';
					} else {
						echo '<!-- user can NOT delete address -->';
					}
					
					/* Order ID */
						if (isset($_POST['order_id'])) { $order_id 		= $_POST['order_id']; }
					
					/* Sender Data */
					if (isset($_POST['sender_id'])) { $sender_id 		= $_POST['sender_id']; }
					if(trim($sender_id) !==''){
						$sender_id 		= (int)$sender_id;
						$sender_post 	= get_post( $sender_id ); 
						
						$sender_name	= $sender_post->post_title;
						$sender_email	= get_post_meta( $sender_id, 'option_addr_data_email', true );
						$sender_phone	= get_post_meta( $sender_id, 'option_addr_data_phone', true );
						$sender_addres	= get_post_meta( $sender_id, 'option_addr_data_address', true );
						$sender_zip		= get_post_meta( $sender_id, 'option_addr_data_zip', true );
					} else {
						$sender_name	= '';
						$sender_email	= '';
						$sender_phone	= '';
						if (isset($_POST['sender_addr'])) { $sender_addres 	= $_POST['sender_addr']; }
						if (isset($_POST['sender_zip'])) { $sender_zip 	= $_POST['sender_zip']; }
					}
					
					/* Raceiver Data */
					if (isset($_POST['receiver_id'])) { $receiver_id 		= $_POST['receiver_id']; }
					if(trim($receiver_id) !==''){
						$receiver_id 		= $_POST['receiver_id'];
						$receiver_post 		= get_post( $receiver_id ); 
						
						$receiver_name		= $receiver_post->post_title;
						$receiver_email		= get_post_meta( $receiver_id, 'option_addr_data_email', true );
						$receiver_phone		= get_post_meta( $receiver_id, 'option_addr_data_phone', true );
						$receiver_addres	= get_post_meta( $receiver_id, 'option_addr_data_address', true );
						$receiver_zip		= get_post_meta( $receiver_id, 'option_addr_data_zip', true );					
					} else {
						$receiver_name		= '';
						$receiver_email		= '';
						$receiver_phone		= '';
						if (isset($_POST['receiver_addr'])) { $receiver_addres 	= $_POST['receiver_addr']; }
						if (isset($_POST['receiver_zip'])) { $receiver_zip 		= $_POST['receiver_zip']; }
					}
					
					/* Packages Data */
					if (isset($_POST['package_items'])) { $package_items 		= $_POST['package_items']; }
					if (isset($_POST['package_services'])) { $package_services 	= $_POST['package_services']; }
					
					/* Services Data */
					if (isset($_POST['services'])) { $shippingOrder 	= $_POST['services']; }
					$shipping_order = explode('|', $shippingOrder);
					$shipping_order_name = $shipping_order[0];
					if( isset($shipping_order[1]) ){
						$shipping_order_price = $shipping_order[1];
					}
					// $shipping_order[0] => Name
					// $shipping_order[1] => Price
					
					echo 'ID : <strong>'.$order_id.'</strong> (for tracking)<div class="spacer"></div>';
					/*
					echo '<h3>Sender</h3>Name : '.$sender_name;
					echo '<br>Email : '.$sender_email;
					echo '<br>Phone : '.$sender_phone;
					echo '<br>Address : '.$sender_addres;
					echo '<br>ZIP : '.$sender_zip;
					
					echo '<h3>Receiver</h3>Name : '.$receiver_name;
					echo '<br>Email : '.$receiver_email;
					echo '<br>Phone : '.$receiver_phone;
					echo '<br>Address : '.$receiver_addres;
					echo '<br>ZIP : '.$receiver_zip;
					*/
					$shortcode = '[cmb_order]';
					echo '<div class="box-of-form">';
					echo do_shortcode($shortcode);
					echo '<div class="discount-box"><form name="discountCost" id="discountCost" method="post"><input type="text" name="disc_code" placeholder="COUPON CODE" value=""><input type="hidden" name="cost_subtotal" value="'.$shipping_order_price.'"><input id="discgo" type="submit" value="APPLY"></form><div id="disc-msg"></div></div>';
					echo '</div>';
				} else {
					echo '<p><span style="color:#f00;">Error</span>. <a href="'.$siteurl.'/do-request">Restart from Step I</a></p>';
				}
			} else {
				echo '<p>Login to submit new order. <a href="'.$siteurl.'/login">Go to Login Page</a></p>';
			} // endif is_user_logged_in()
		?>
		</div><!--.box-->
	</article>
</section>
<?php endwhile; endif; ?>
<?php get_footer('customer'); ?>