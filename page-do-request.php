<?php 
get_header(); 
	global $current_user;
	wp_get_current_user();		
	$userid = get_current_user_id();
?>
<?php if (have_posts()) : while (have_posts()) : the_post(); 
	if ( is_user_logged_in() ){
		$arg_addr = array(
			'posts_per_page' 	=> '-1',
			'author' 			=> $userid,
			'post_type'			=> 'cdc_address',
		);
		$addr_posts = new WP_Query($arg_addr);
		if($addr_posts->have_posts()){ 
			$k = 1;	$opt = $addr = $zip ='';			
			while($addr_posts->have_posts()) : $addr_posts->the_post();
				$addr 	= get_post_meta( $post->ID, 'option_addr_data_address', true );
				$zip 	= get_post_meta( $post->ID, 'option_addr_data_zip', true );
				
				//$opt 	.= '<option value="'.$post->ID.'">'.get_the_title().'</option>';
				$opt 	.= '<option value="'.$addr.' '.$zip.'" data-id="'.$post->ID.'">'.get_the_title().'</option>';
			endwhile; 
		} 
		wp_reset_query();
	}
?>
<section class="cdc-main-content customer-pages">
	<header class="cust_pages-head-content">
		<div class="box">
			<h1>Create Order : Step I</h1>
		</div>
	</header>
	<?php /*-------------------------
			Generate Unique ID ( user_id + date + random  )
			-----------------------*/
		date_default_timezone_set('America/Tortola');
		$date = date('mdy', time());
		
		$userid = get_current_user_id();
		$userid = sprintf("%03d",$userid);
		
		$randalpha = '';
		for($i = 0; $i < 4; $i++){
			$randalpha .= chr(mt_rand(65, 90)); // see the ascii table why 65 to 90.
		}
		
		$order_id = $userid.$date.$randalpha;
	?>

<div class="calc-wrap">
	<!-- <p>Order ID : <strong><?php echo $order_id; ?></strong></p> -->
	<form name="shippingCost" id="shippingCost" method="post">
		<input id="order_id" type="hidden" name="order_id" value="<?php echo $order_id; ?>">
		<div class="block-address">
			<div class="address-orig">
				<h3>Origin</h3>
				<p>
					<label for="originSelector">Saved</label>
					<select id="originSelector" name="originSelector">
					   <option value="" data-id="">Custom</option>
					   <?php echo $opt; ?>
					</select>
					<input id="addr_orig_id" type="hidden" name="addr_orig_id">
				</p>
				<div id="originCustom" class="drop-content">				
				<p>
					<label for="addr_orig">Address</label>
					<textarea id="addr_orig" name="addr_orig"></textarea>
				</p>
				<p>
					<label for="zip_orig">Postal Code</label>
					<input id="zip_orig" type="text" name="zip_orig">
				</p>
				</div>
			</div>
			<div class="address-dest">
				<h3>Destination</h3>
				<p>
					<label for="destSelector">Saved</label>
					<select id="destSelector" name="destSelector">
					   <option value="">Custom</option>
					   <?php echo $opt; ?>
					</select>
					<input id="addr_dest_id" type="hidden" name="addr_dest_id">
				</p>
				<div id="destCustom" class="drop-content">
				<p>
					<label for="addr_dest">Address</label>
					<textarea id="addr_dest" name="addr_dest"></textarea>
				</p>
				<p>
					<label for="zip_dest">Postal Code</label>
					<input id="zip_dest" type="text" name="zip_dest">
				</p>
				</div>
			</div>
			<?php /*-- Generate Address List --*/ ?>
			<div style="display:none;">
				<?php echo $addrs.$zips; ?>
			</div>
		</div>
		
		<div class="block-package">
			<div class="package-goods">
				<div class="package-data">				
					<div class="all-goods">	
						<h3>Shipment(s)</h3>
						<p class="note">If you have additional pieces that vary in size & weight, Please click "Add" button to include.</p>
						<div class="form-group fieldGroup main-form-group">
							<div class="input-group">
								<div class="input-fields">
									<p><label>Number of Item(s)</label><input type="text" name="pack_numb[]" class="form-control" placeholder="1"/></p>
									<p><label>Weight per Item <em>(in Pound)</em></label><input type="text" name="pack_weight[]" class="form-control" /></p>
									<p><label>Dimension</em></label><input type="text" name="pack_dimens[]" class="form-control" placeholder="L x W x H"/><br>									
									<label>Unit</label>
										<select name="pack_unit[]" class="form-control">
											<option value="cm">cm</option>						
											<option value="inch">inch</option>						
										</select>
									</p>
								</div>
								<div class="input-group-addon group-button-add"> 
									<a href="javascript:void(0)" class="btn btn-success addMore">+ Add</a>
								</div>
							</div>
						</div>
					</div>						
				</div>
			</div>
			<div class="package-services">
				<div class="package-plus">
					<h3>Extra Services</h3>
					<p>Checked = YES</p>
					<ul>
						<!-- <li><input type="checkbox" name="plus_wglo" id="plus_wglo" value="plus_wglo"><label for="plus_wglo">White Gloves</label></li> -->
						<li><input type="checkbox" name="plus_help" id="plus_help" value="plus_help"><label for="plus_help">Need Helper? (+ CAD80)</label></li>
						<li><input type="checkbox" name="plus_return_pallet" id="plus_return_pallet" value="plus_return_pallet"><label for="plus_return_pallet">Return Pallet?</label></li>
						<li><input type="checkbox" name="plus_van" id="plus_van" value="plus_van"><label for="plus_van">Van Required?</label></li>
					</ul>
				</div>
			</div>
		</div>
		
		<input id="calculate" type="submit" value="Calculate">
	</form>
	
	<!-- repeat group copy -->
	<div class="form-group fieldGroupCopy" style="display: none;">
		<div class="input-group">
			<div class="input-fields">
				<p><label>Number of Item(s)</label><input type="text" name="pack_numb[]" class="form-control" placeholder="1"/></p>
				<p><label>Weight per Item <em>(in Pound)</em></label><input type="text" name="pack_weight[]" class="form-control" /></p>
				<p><label>Dimension <em>(in CM)</em></label><input type="text" name="pack_dimens[]" class="form-control" placeholder="L x W x H"/><br>
				<label>Unit</label>
					<select name="pack_unit[]" class="form-control">
						<option value="cm" data-id="">cm</option>						
						<option value="inch" data-id="">inch</option>						
					</select>
				</p>
			</div>
			<div class="input-group-addon group-button-remove"> 
				<a href="javascript:void(0)" class="btn btn-danger remove">x Remove</a>
			</div>
		</div>
	</div>
	
	<div id="result" class="calc-result"></div>
</div>
</section>

<div class="loader"><span>calculating...</span></div>

<?php endwhile; endif; ?>
<?php get_footer('customer'); ?>