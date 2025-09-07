<?php global $themeurl,$sitename,$siteurl,$sitedesc;  
	$target = get_query_var( 'target' ); 
	if ( $post = get_page_by_path( $target, OBJECT, 'cdc_order' ) ){
		$id = $post->ID;
		$order_title = get_the_title($id);
		
		$order_id 					= get_post_meta( $id, 'order_id', true );
				
		$order_sender_name 			= get_post_meta( $id, 'order_sender_name', true );
		$order_sender_email 		= get_post_meta( $id, 'order_sender_email', true );
		$order_sender_phone 		= get_post_meta( $id, 'order_sender_phone', true );
		$order_sender_address 		= get_post_meta( $id, 'order_sender_address', true );
		$order_sender_zip 			= get_post_meta( $id, 'order_sender_zip', true );
		
		$order_receiver_name 		= get_post_meta( $id, 'order_receiver_name', true );
		$order_receiver_email 		= get_post_meta( $id, 'order_receiver_email', true );
		$order_receiver_phone 		= get_post_meta( $id, 'order_receiver_phone', true );
		$order_receiver_address 	= get_post_meta( $id, 'order_receiver_address', true );
		$order_receiver_zip 		= get_post_meta( $id, 'order_receiver_zip', true );
		
		$order_packages 			= get_post_meta( $id, 'order_packages', true );
		
		$order_selected_service 	= get_post_meta( $id, 'order_selected_service', true );
		$order_selected_price 		= get_post_meta( $id, 'order_selected_price', true );
		
		$order_reference			= get_post_meta( $id, 'order_reference', true );
		$order_note 				= get_post_meta( $id, 'order_note', true );
		$order_status 				= get_post_meta( $id, 'generatewp_edit_status', true );
	} else {
		$id = 0;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta charset="utf-8"> 
	<title>Print Label <?php echo $order_title; ?></title>
	<link href="https://fonts.googleapis.com/css?family=Oswald:300,500" rel="stylesheet">
	<link media="all" rel="stylesheet" type="text/css" href="<?php echo $themeurl; ?>/css/reset.css" />	
	<link media="all" rel="stylesheet" type="text/css" href="<?php echo $themeurl; ?>/css/paper.css" />	
	<style>@page { size: A5 landscape }</style>
</head>
<body  class="A5 landscape">
	<section class="sheet padding-10mm">
		<header>
			<div class="logo"><img src="<?php echo $themeurl.'/images/logo.png'; ?>"/></div>
			<div class="data-sender">
				<p>FROM : <strong><?php echo $order_sender_name; ?></strong></p>
				<p><?php echo $order_sender_address.'<br>'.$order_sender_zip; ?></p>
			</div>
		</header>
		<article>
			<div class="data-receiver">
				<p><strong><?php echo $order_receiver_name; ?></strong></p>
				<p><?php echo $order_receiver_address.'<br>'.$order_receiver_zip; ?></p>
			</div>
			<div class="data-shipping">
				<table>
					<tr><td><strong>Ref</strong></td><td>:</td><td><?php echo nl2br($order_reference); ?></td></tr>
					<tr><td><strong>Ord</strong></td><td>:</td><td><?php echo $order_id; ?></td></tr>
					<tr><td><strong>Note</strong></td><td>:</td><td><?php echo nl2br($order_note); ?></td></tr>
				</table>
			</div>
			<div class="data-service">
				<p>Service Type<br><strong><?php echo $order_selected_service; ?></strong></p>
			</div>
			<div class="data-barcode"><?php echo bar128(stripslashes($order_id)); ?><span></span></div>
		</article>
	</section>
</body>
</html>