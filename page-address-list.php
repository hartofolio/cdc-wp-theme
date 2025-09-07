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
				if( current_user_can( 'delete_cdc_address' ) ) {
					echo '<!-- user can delete address -->';
				} else {
					echo '<!-- user can NOT delete address -->';
				}
				
				echo '<p><a href="'.$siteurl.'/create-address">[+] Add New Address</a></p>';
				$arg_addr = array(
					'posts_per_page' 	=> '-1',
					'author' 			=> $userid,
					'post_type'			=> 'cdc_address',
				);
				$addr_posts = new WP_Query($arg_addr);
				if($addr_posts->have_posts()){ 
					$k = 1;
					$url = get_bloginfo('url');					
					echo '<table class="table-customer addr-list"><thead><tr><th>#</th><th>Name/Label</th><th>Email | Phone</th><th>Address</th><th>ZIP</th><th>Delete</th></tr></thead><tbody>';
					while($addr_posts->have_posts()) : $addr_posts->the_post();
						$email 		= get_post_meta( get_the_ID(), 'option_addr_data_email', true );
						$phone 		= get_post_meta( get_the_ID(), 'option_addr_data_phone', true );
						$address 	= get_post_meta( get_the_ID(), 'option_addr_data_address', true );
						$zip 		= get_post_meta( get_the_ID(), 'option_addr_data_zip', true );
						echo '<tr><td class="td-numb">'.$k.'</td><td><strong>'.get_the_title().'</strong></td><td>'.$email.'<br>'.$phone.'</td><td>'.$address.'</td><td>'.$zip.'</td><td class="td-link">';			
						?><a onclick="return confirm('Are you SURE you want to delete this address?')" href="<?php echo get_delete_post_link( get_the_ID(), '', true ) ?>">[x]</a><?php
						echo '</td></tr>';       
						$k++;           
					endwhile; 
					echo '</tbody></table>';
				} else {
					echo '<p><em>You have no any saved address</em></p>';
				}
			} else {
				echo '<p>Login to see your saved address list. <a href="'.$siteurl.'/login">Go to Login Page</a></p>';
			} // endif is_user_logged_in()
		?>
		</div><!--.box-->
	</article>
</section>
<?php endwhile; endif; ?>
<?php get_footer('customer'); ?>