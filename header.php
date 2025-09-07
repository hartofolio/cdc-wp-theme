<?php global $themeurl,$sitename,$siteurl,$sitedesc; 
	$to_csphone 	= myprefix_get_option('to_csphone');
	$to_email 		= myprefix_get_option('to_email');
	$to_cdc 		= myprefix_get_option('to_cdc');
	$support = $user_nav = $log_button = '';
	if (!empty($to_csphone)){
		$support .= '<span><img src="'.$themeurl.'/images/icon-phone.png"/></span> ';
		foreach ( (array) $to_csphone as $key => $entry ) {
			$name = $phone = '';
			if ( isset( $entry['name'] ) ) {
				$name = '['.$entry['name'].']';
			}
			if ( isset( $entry['phone'] ) ) {
				$phone = $entry['phone'];
				$realphone = preg_replace('/[^0-9]/', '', $phone);
				$support .= '<a href="tel:'.$realphone.'">'.$phone.' '.$name.'</a>';
			}
			?><?php
		}
	}
	if(trim($to_email) !==''){
		$mail = $to_email;
	} else {
		$mail = 'Service@citydirect.com';
	}
	/*---------------
	Get User Data
	---------------*/	
	
	if ( is_user_logged_in() ) { 
		global $current_user;
		$userid 		= get_current_user_id();	
		$user_info 		= get_userdata($userid);
		$userloginname 	= $user_info->user_login;
		$nicename 		= $user_info->user_nicename;
		$email 			= $user_info->user_email;
		
		$is_addrlist = $is_ordering = $is_orderlist = '';
		if(is_page('address-list') || is_page('create-address')){ $is_addrlist = 'class="current"'; }
		if(is_page('do-request') || is_page('submit-order')){ $is_ordering = 'class="current"'; }
		if(is_page('my-orders') || is_singular('cdc_order')){ $is_orderlist = 'class="current"'; }
		
		$user_nav = '<nav class="customer-menu">
			<div class="box clr">
				<p>Hello <a href="'.$siteurl.'/my-profile"><strong>'.$userloginname.'</strong>!</a></p>
				<ul>
					<li><a href="'.$siteurl.'/address-list" '.$is_addrlist.'>Address List</a></li>
					<li><a href="'.$siteurl.'/do-request" '.$is_ordering.'>Create Order</a></li>
					<li><a href="'.$siteurl.'/my-orders" '.$is_orderlist.'>My Order(s)</a></li>
				</ul>
			</div>
		</nav>';
		$log_button .= '<a class="loginout" href="'. wp_logout_url( home_url() ) .'">Logout</a>';
	} else {
		$log_button .= '<a class="loginout" href="'. site_url('/login') .'">Login</a>';
	}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta charset="utf-8"> 
	<title><?php wp_title(' | ', true, 'right'); ?></title>
	<meta name="description" content=""> 
	<link rel="shortcut icon" href="<?php echo $themeurl; ?>/favicon.png">
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,600|Oswald" rel="stylesheet">
	<link media="all" rel="stylesheet" type="text/css" href="<?php echo $themeurl; ?>/css/reset.css" />
	<?php if(is_page('my-orders')){ ?><link rel="stylesheet" href="<?php echo $themeurl; ?>/js/dcalendar/dcalendar.picker.css" type="text/css" media="screen" /><?php } ?>
	<link rel="stylesheet" href="<?php echo $themeurl; ?>/flex/flexslider.css" type="text/css" media="screen" />
	<link media="all" rel="stylesheet" type="text/css" href="<?php echo get_stylesheet_uri(); ?>" />	
	<link media="screen" rel="stylesheet" type="text/css" href="<?php echo $themeurl; ?>/css/screen.css" />		
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
	<script type="text/javascript" src="<?php echo $themeurl; ?>/js/jquery-2.1.1.min.js"></script>
	<script type="text/javascript" src="<?php echo $themeurl; ?>/js/css3-mediaqueries.js"></script>
	<script defer src="<?php echo $themeurl; ?>/flex/jquery.flexslider.js"></script>
	<?php if(is_page('my-orders')){ ?><script defer src="<?php echo $themeurl; ?>/js/dcalendar/dcalendar.picker.js"></script><?php } ?>
	<script defer src="<?php echo $themeurl; ?>/js/main.js"></script>
</head>
<body  <?php body_class(); ?>>
<div class="wrap">

<header class="site-head">
	<div class="box clr">
		<?php if(is_front_page() || is_home() || is_archive()){ $h1 = 'h1'; $h2 = 'h2'; } else { $h1 = 'h2'; $h2 = 'h1'; } ?>
		<div class="logo">
			<<?php echo $h1; ?> class="site-title"><?php echo $sitename.' | '.$sitedesc; ?></<?php echo $h1; ?>>
			<a title="<?php echo $sitename; ?>" href="<?php echo $siteurl; ?>"><img src="<?php echo $themeurl.'/images/logo.png'; ?>"/></a>
		</div>		
		<?php if (function_exists('has_nav_menu') && has_nav_menu('main-menu')){ ?>
			<a class="mmenu" id="mmenu" href="#"><span></span></a>
			<nav class="main-menu">
					<?php wp_nav_menu( array( 'container' => 'false', 'menu_class' => 'menu-list', 'theme_location' => 'main-menu', 'depth' => 1 ) ); ?>
			</nav>
		<?php } ?>
	</div>
	<div class="contact-info">
		<div class="box clr">
			<p><?php echo $support; ?><a href="mailto:<?php echo $mail; ?>"><img src="<?php echo $themeurl.'/images/icon-mail.png'; ?>"/></a><?php echo $log_button; ?></p>
		</div>
	</div>
</header>
<div class="head-height"></div><?php echo $user_nav; ?>