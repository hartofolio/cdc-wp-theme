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
		</div>
	</header>
	<article class="cust_pages-body-content">
		<div class="box">
		<?php 					
			if ( is_user_logged_in() ){
				echo '<p style="color:#d54e21;">All fields required!</p>';
				echo do_shortcode('[cmb_frontend_form]');
			} else {
				echo '<p>Login to create new saved address. <a href="'.$siteurl.'/login">Go to Login Page</a></p>';
			} // endif is_user_logged_in()
		?>
		</div><!--.box-->		
	</article>
</section>

<div class="loader"><span>calculating...</span></div>

<?php get_footer('customer'); ?>