<?php
if ($_SERVER ["REQUEST_METHOD"] == "POST") {
	$errors = $addr_orig = $zip_orig = $addr_dest = $zip_dest = $pack_numb = $pack_weight = $result = '';
	$orig_postid = $dest_postid = '';
	$submit_page = 'http://localhost/site/submit-order';
	
	/*------------------
	DISTANCE
	------------------*/
	/*------------------
	---- Origin
	------------------*/
	if( isset($_POST['addr_orig']) || ($_POST['originSelector'] !=='') ){
		if( $_POST['originSelector'] =='' ){
			$addr_orig = $_POST['addr_orig'];
			$addr_orig = urlencode($addr_orig);
		} else {
			$orig_postid = $_POST['addr_orig_id'];
			$addr_id 	= $_POST['originSelector'];
			//$addr_orig 	= get_post_meta( $addr_id, 'option_addr_data_address', true );
			$addr_orig 	= urlencode($addr_id);
		}
    } else {		
        $errors .= '<br>Origin address not set';
	}	
	
	if( isset($_POST['zip_orig']) || ($_POST['originSelector'] !=='') ){
		if( $_POST['originSelector'] =='' ){
			$zip_orig = $_POST['zip_orig'];
			$zip_orig = preg_replace('/[^a-zA-Z0-9]+/', '', $zip_orig);
			$zip_orig = urlencode($zip_orig);
		} else {
			$addr_id 	= $_POST['originSelector'];
			//$zip_orig 	= get_post_meta( $addr_id, 'option_addr_data_zip', true );
			$zip_orig 	= '';
		}
    } else {		
        $errors .= '<br>Origin Postal Code not set';
	}
	
	$full_orig = $addr_orig.','.$zip_orig;
	$full_orig = urlencode($full_orig);
	
	/*------------------
	---- Destination
	------------------*/
	if( isset($_POST['addr_dest']) || ($_POST['destSelector'] !=='') ){
		if( $_POST['destSelector'] =='' ){
			$addr_dest = $_POST['addr_dest'];
			$addr_dest = urlencode($addr_dest);
		} else {
			$dest_postid = $_POST['addr_dest_id'];
			$addr_id 	= $_POST['destSelector'];
			//$addr_dest 	= get_post_meta( $addr_id, 'option_addr_data_address', true );
			$addr_dest 	= urlencode($addr_id);
		}
    } else {		
        $errors .= '<br>Destination address not set';
	}
	
	if( isset($_POST['zip_dest']) || ($_POST['destSelector'] !=='') ){
		if( $_POST['destSelector'] =='' ){
			$zip_dest = $_POST['zip_dest'];
			$zip_dest = preg_replace('/[^a-zA-Z0-9]+/', '', $zip_dest);
			$zip_dest = urlencode($zip_dest);
		} else {
			$addr_id 	= $_POST['destSelector'];
			//$zip_dest 	= get_post_meta( $addr_id, 'option_addr_data_zip', true );
			$zip_dest 	= '';
		}
    } else {		
        $errors .= '<br>Destination Postal Code not set';
	}
	
	$full_dest = $addr_dest.','.$zip_dest;
	$full_dest = urlencode($full_dest);

	/*------------------
	---- Calculate Distance
	------------------*/

	if(trim($errors) !==''){
		$distance = $errors;
	} else {
		$url = 'http://maps.googleapis.com/maps/api/distancematrix/xml?origins='.$full_orig.'&destinations='.$full_dest.'&mode=driving&sensor=false';
		$xml = simplexml_load_file($url);
		$distance = $xml->row->element->distance->text;
		$distance = preg_replace('/[^0-9,.]/', '', $distance);
	}
	
	/*------------------
	PACKAGES
	------------------*/
	$printPackages = '<table><thead><tr><th>#</th><th>Number<br>of Item(s)</th><th>Weight per Item<br><em>in Pound</em></th><th>Dimension</th><th>Total Weight<br><em>in Pound</em></th></tr></thead><tbody>';	
	$total_items 	= 0;
	$total_weight 	= 0;
	$pack_numb 		= $_POST['pack_numb'];
	$pack_weight 	= $_POST['pack_weight'];
	$pack_dimens 	= $_POST['pack_dimens'];
	$pack_unit 		= $_POST['pack_unit'];
    if(!empty($pack_numb)){
        for($i = 0; $i < count($pack_numb); $i++){
			$pack_weight_i = $pack_dimens_i = $pack_weight_sub = 0;
			$pack_unit_i = '';
            if(!empty($pack_numb[$i])){
				$j = $i + 1;
                $pack_numb_i 		= (int)$pack_numb[$i];
                $pack_weight_i 		= (float)$pack_weight[$i];
                $pack_dimens_i 		= $pack_dimens[$i];
                $pack_unit_i 		= $pack_unit[$i];
				$pack_weight_sub	= $pack_numb_i * $pack_weight_i;
                
				$total_items = $total_items + $pack_numb_i;
				$total_weight = $total_weight + $pack_weight_sub;
				
				$printPackages .= '<tr class="package-'.$j.'"><td>'.$j.'</td><td>'.$pack_numb_i.'</td><td>'.$pack_weight_i.'</td><td>'.$pack_dimens_i.' '.$pack_unit_i.'</td><td>'.$pack_weight_sub.'</td></tr>';                
            }
        }
    }
	$printPackages .= '<tr class="package-all"><td>Total</td><td>'.$total_items.'</td><td></td><td></td><td>'.$total_weight.'</td></tr>';
	$printPackages .= '</tbody></table>';	
	$result .= $printPackages; // print table of package data/information
	
	$add_serv = '';
	if( isset($_POST['plus_return_pallet']) || isset($_POST['plus_help']) || isset($_POST['plus_van'])){
		$add_serv .= '<p>Additional services <em>(NOT available for Inter Transfer)</em>';
		if( isset($_POST['plus_help']) ){ $add_serv .= '<br>- Helper'; } // use helper
		if( isset($_POST['plus_return_pallet']) ){ $add_serv .= '<br>- Return Pallet'; } // use return pallet
		if( isset($_POST['plus_van']) ){ $add_serv .= '<br>- Van Required'; } // use return pallet
		$add_serv .= '</p>';
	}
	$result .= $add_serv;
	
	$passed_data = '';
	
	/* Order ID */
	$passed_data .= '<input id="order_id" type="hidden" name="order_id" value="'.$_POST['order_id'].'">';
	$passed_data .= '<input id="order_total_items" type="hidden" name="order_total_items" value="'.$total_items.'">';
	
	/* Sender Info */
	$passed_data .= '<input id="sender_id" type="hidden" name="sender_id" value="'.$orig_postid.'">';
	$passed_data .= '<input id="sender_addr" type="hidden" name="sender_addr" value="'.$addr_orig.'">';
	//$passed_data .= '<textarea id="sender_addr" name="sender_addr" style="display:none;">'.$addr_orig.'</textarea>';
	$passed_data .= '<input id="sender_zip" type="hidden" name="sender_zip" value="'.$zip_orig.'">';
	
	/* Receiver Info */
	$passed_data .= '<input id="receiver_id" type="hidden" name="receiver_id" value="'.$dest_postid.'">';
	$passed_data .= '<input id="receiver_addr" type="hidden" name="receiver_addr" value="'.$addr_dest.'">';
	//$passed_data .= '<textarea id="receiver_addr" name="receiver_addr" style="display:none;">'.$addr_dest.'</textarea>';
	$passed_data .= '<input id="receiver_zip" type="hidden" name="receiver_zip" value="'.$zip_dest.'">';
	
	/* Package Info */
	//$passed_data .= '<input id="package_items" type="hidden" name="package_items" value="'.$printPackages.'">';
	$passed_data .= '<textarea id="package_items" name="package_items" style="display:none;" readonly>'.$printPackages.'</textarea>';
	$passed_data .= '<textarea id="package_services" name="package_services" style="display:none;" readonly>'.$add_serv.'</textarea>';
	
	/*------------------
	CALCULATION
	------------------*/
	$distanceCost = (float)$distance * 0.55; // all services have same distance rate => $0.55/km
	$weightCost = $total_weight * 0.20; // same weight rate => $0.20/pound
	$weightCost_direct = $total_weight * 0.10; // DIRECT weight rate => $0.10/pound
	$weightCost_pallet = $total_weight * 0.05; // PALLET weight rate => $0.05/pound
	
	$handlingCost = $total_items; // handling rate $1/item-box
	$handlingCost_pallet = $total_items * 25; // handling rate $25/item-box for PALLET
	$handlingCost_inter = $total_items * 2; // handling rate $2/item-box for INTER TRANSFER
	
	$plus_help = 0;
	if( isset($_POST['plus_help']) ){ $plus_help = $plus_help + 80;  } // use helper? +$80
	
	//$totalCost = $distanceCost + $handlingCost + $weightCost;	
	
	$serv_same_day 	= 0;
	$serv_direct 	= 0;
	$serv_next_day 	= 0;
	$serv_pallet 	= 0;
	$serv_inter 	= 0;
	
	$service_options = '';
	/*---------------------
	SAME DAY
	- rate $5
	- white glove $25	
	----------------------*/
	$serv_same_day 	= 5 + $handlingCost + $distanceCost + $weightCost + $plus_help;
	//if( isset($_POST['plus_wglo']) ){ $serv_same_day = $serv_same_day + 25;  }
	$service_options .= '<div class="service-option service-same-say"><p><label><input type="radio" value="same_day|'.$serv_same_day.'" name="services" checked><br><strong>Same Day</strong><br><em>CAD '.$serv_same_day.'</em><span></span></label></p></div>';
	
	/*---------------------
	DIRECT
	- rate $15
	- white glove $30	
	----------------------*/
	$serv_direct 	= 15 + $handlingCost + $distanceCost + $weightCost_direct + $plus_help;
	//if( isset($_POST['plus_wglo']) ){ $serv_direct = $serv_direct + 30;  }
	$service_options .= '<div class="service-option service-direct"><p><label><input type="radio" value="direct|'.$serv_direct.'" name="services"><br><strong>Direct</strong><br><em>CAD '.$serv_direct.'</em><span></span></label></p></div>';
	
	/*---------------------
	NEXT DAY
	- rate $2
	- white glove $25	
	----------------------*/
	$serv_next_day 	= 2 + $handlingCost + $distanceCost + $weightCost + $plus_help;
	//if( isset($_POST['plus_wglo']) ){ $serv_next_day = $serv_next_day + 25;  }
	$service_options .= '<div class="service-option service-next-day"><p><label><input type="radio" value="next_day|'.$serv_next_day.'" name="services"><br><strong>Next Day</strong><br><em>CAD '.$serv_next_day.'</em><span></span></label></p></div>';
	
	/*---------------------
	PALLET
	- rate $40
	- handling $25
	- white glove $30	
	----------------------*/
	$serv_pallet 	= 40 + $handlingCost_pallet + $distanceCost + $weightCost_pallet + $plus_help;
	//if( isset($_POST['plus_wglo']) ){ $serv_pallet = $serv_pallet + 30;  }
	$service_options .= '<div class="service-option service-pallet"><p><label><input type="radio" value="pallet|'.$serv_pallet.'" name="services"><br><strong>Pallet</strong><br><em>CAD '.$serv_pallet.'</em><span></span></label></p></div>';
	
	/*---------------------
	INTER
	- rate 0
	- handling $2
	- white glove & helper not available	
	----------------------*/
	$serv_inter 	= $handlingCost_inter + $distanceCost + $weightCost;
	$service_options .= '<div class="service-option service-inter"><p><label><input type="radio" value="inter|'.$serv_inter.'" name="services"><br><strong>Inter Transfer</strong><br><em>CAD '.$serv_inter.'</em><span></span></label></p></div>';	
	$result .= '<!-- <div class="result-distance"><p>Distance (in km) = '.$distance.'</p></div> -->';
	if(trim($distance) ==''){ $result .= '<p class="is_error">Error on Origin / Destination Address</p>'; } 
	if($total_items !== 0){	
		/*--------------------------------
		PRINTED RESULT
		--------------------------------*/
		$result .= '<div class="services-options"><h3>Select Service</h3><form name="shippingOrder" id="shippingOrder" method="post" action="'.$submit_page.'">'.$passed_data.$service_options.'<input id="do-shipping-order" type="submit" value="SUBMIT"/><input type="hidden" name="order_submission" value="1" /></form></div>';
		
	} else {
		$result .= '<p class="is_error">Error on Shipment\'s Data Information</p>';
	}
    echo $result;
}
?>