<?php
	$siteurl 	= get_option('siteurl');
	$themeurl 	= $siteurl.'/wp-content/themes/'.get_option('template');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta charset="utf-8"> 
	<title>Apreneur</title>
	<meta name="description" content=""> 
	<link rel="shortcut icon" href="<?php echo $themeurl; ?>/lp_assets/images/favicon.png">
	<link media="all" rel="stylesheet" type="text/css" href="<?php echo $themeurl; ?>/lp_assets/css/reset.css" />
	<link media="all" rel="stylesheet" type="text/css" href="<?php echo $themeurl; ?>/lp_assets/style.css" />		
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script type="text/javascript" src="<?php echo $themeurl; ?>/lp_assets/jquery-2.1.1.min.js"></script>
</head>
<body>

<header id="header" class="header">
	<div class="box">
		<div id="logo"><h1>Apreneur.com</h1><a href="<?php echo $siteurl; ?>"><img src="<?php echo $themeurl; ?>/lp_assets/images/logo.png"/></a></div>	
		<div class="user-form"><?php 
		$args = array(
			'echo'           => true,
			'remember'       => true,
			'redirect'       => $siteurl,
			'form_id'        => 'loginform',
			'id_username'    => 'user_login',
			'id_password'    => 'user_pass',
			'id_remember'    => 'rememberme',
			'id_submit'      => 'wp-submit',
			'label_username' => __( '' ),
			'label_password' => __( '' ),
			'label_remember' => __( 'remember me' ),
			'label_log_in'   => __( 'Log In' ),
			'value_username' => '',
			'value_remember' => false
		);
		if ( !is_user_logged_in() ){ 
			wp_login_form( $args ); 
		} ?>
			<div class="buttons">
				<?php if ( !is_user_logged_in() ){ ?><a class="su" href="<?php echo $siteurl; ?>/signup">Sign Up</a><?php } ?>
				<?php if ( is_user_logged_in() ){ ?><a href="<?php echo wp_logout_url( home_url() ); ?>">Logout</a><?php } ?>
			</div>
		</div>
	</div>
</header>	

<section class="sec-desc">
	<div class="box">
		<div class="frow">
			<div class="fcol">
				<article>
					<h2>Connect with like-minded entrepreneurs in Africa.</h2>
					<p>Join Africa's social network for  entrepreneurs, advisors, mentors and investors and get ahead.</p>
					<p class="dl-1"><a href="https://play.google.com/store/apps/details?id=appapreneurcom.wpapp" target="_blank" title="Get Apreneur App for Android"><img src="<?php echo $themeurl; ?>/lp_assets/images/playstore.png"/></a></p>
				</article>
			</div>
			<div class="fcol">
				<div class="vid"><iframe width="560" height="315" src="https://www.youtube.com/embed/6ExnmQ2ddG0?rel=0&amp;controls=0&amp;showinfo=0;autoplay=0;" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe></div>
			</div>
		</div>		
	</div>		
</section>	
<section class="sec-startups">
	<div class="box">
		<div class="startups">
			<p>Startups in Our Network</p>
			<ul>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/startups/aban.png"/></li>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/startups/accounteer.png"/></li>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/startups/ja-africa.png"/></li>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/startups/logos.png"/></li>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/startups/sia.png"/></li>
			</ul>
		</div>
	</div>
</section>
<section class="sec-features">
	<div class="box">
		<div class="features">
			<ul>
				<li><div class="word"><p>Share Who You Are<br>& What You Do</p></div><img src="<?php echo $themeurl; ?>/lp_assets/images/w1.jpg"/></li>
				<li><div class="word"><p>Share Your Journey</p></div><img src="<?php echo $themeurl; ?>/lp_assets/images/w2.jpg"/></li>
				<li><div class="word"><p>Create & Join<br>Groups</p></div><img src="<?php echo $themeurl; ?>/lp_assets/images/w3.jpg"/></li>
				<li><div class="word"><p>Connect With Messenger<br>& Collaborate</p></div><img src="<?php echo $themeurl; ?>/lp_assets/images/w4.jpg"/></li>
				<li><div class="word"><p>Be Inspired</p></div><img src="<?php echo $themeurl; ?>/lp_assets/images/w5.jpg"/></li>
			</ul>
		</div>
	</div>
</section>
<section class="sec-reasons">
	<div class="box">
		<div class="reasons">
			<p>Join the <strong>Network</strong> Today</p>
			<ul>
				<li><div class="words"><img src="<?php echo $themeurl; ?>/lp_assets/images/free.png"/><p>NETWORK WITH</p><p>ENTREPRENEURS</p></div></li>
				<li class="mid"><div class="words"><img src="<?php echo $themeurl; ?>/lp_assets/images/dollar.png"/><p>PARTNER WITH A</p><p>COFOUNDER</p></div></li>
				<li><div class="words"><img src="<?php echo $themeurl; ?>/lp_assets/images/free.png"/><p>FIND OR BE AN</p><p>ADVISER</p></div></li>
			</ul>
		</div>
	</div>
</section>
<section class="sec-cta">
	<div class="box">
		<a href="<?php echo $siteurl; ?>/signup">SIGN UP NOW</a>
	</div>
</section>
<section class="sec-partners">
	<div class="box">
		<div class="partners">
			<p>Our Partners</p>
			<ul>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/partners/aidah.png"/></li>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/partners/oyapay.png"/></li>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/partners/qisimah.png"/></li>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/partners/slatecube.png"/></li>
				<li><img src="<?php echo $themeurl; ?>/lp_assets/images/partners/termii.png"/></li>
			</ul>
			<p class="dl-2"><a href="https://play.google.com/store/apps/details?id=appapreneurcom.wpapp" target="_blank" title="Get Apreneur App for Android"><img src="<?php echo $themeurl; ?>/lp_assets/images/playstore.png"/></a></p>
		</div>
	</div>
</section>

<footer id="footer" class="footer">
	<div class="box">
		<ul class="footer-menu">
			<li><a href="https://apreneur.com/about-apreneur-network/">About</a></li>
			<li><a href="https://apreneur.com/faqs/">FAQs</a></li>
			<li><a href="https://apreneur.com/contribute/">Contribute</a></li>
			<li><a href="https://apreneur.com/advertise-apreneur/">Advertise</a></li>
			<li><a href="https://apreneur.com/privacy-policy/">Privacy Policy</a></li>
			<li><a href="https://apreneur.com/terms-of-service/">Term of Services</a></li>
			<li><a href="https://apreneur.com/contact/">Contact</a></li>
		</ul>
		<p>Apreneur Network &copy; Copyright 2018. All rights reserved</p>
	</div>
</footer>
<script>
	jQuery(document).ready(function($) {
		$('#loginform input[type="text"]').attr('placeholder', 'username');
		$('#loginform input[type="password"]').attr('placeholder', 'password');		
		$('#loginform label[for="user_login"]').contents().filter(function() {
			return this.nodeType === 3;
		}).remove();
		$('#loginform label[for="user_pass"]').contents().filter(function() {
			return this.nodeType === 3;
		}).remove();		
	});
</script>
</body>
</html>