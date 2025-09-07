<?php global $themeurl,$sitename,$siteurl,$sitedesc; 
	$to_map 		= myprefix_get_option('to_map');
	$to_cpage 		= myprefix_get_option('to_cpage');
	$to_footertext 	= myprefix_get_option('to_footertext');
?>
<footer class="site-footer">
	<div class="box">
		<div class="cr">
			<p><?php if(trim($to_footertext)!==''){ echo $to_footertext; } else { ?>&copy;2018 <a href="<?php echo $siteurl; ?>"><?php echo $sitename; ?></a> . <em><?php echo $sitedesc; ?></em> . All right reserved<?php } ?></p>
			<p><a target="_blank" title="hartofolio | Web Design and Branding" href="http://hartofolio.com">website by hartofolio</a></p>
		</div>
	</div>
</footer>

</div><!-- .wrap -->
<?php wp_footer(); ?>
<link media="screen" rel="stylesheet" type="text/css" href="<?php echo $themeurl; ?>/calculator/calc-style.css" />	
<?php 
	$calculator = $themeurl.'/calculator/calc-machine.php'; 
	$discount = $themeurl.'/calculator/calc-discount.php'; 
?>
<script type="text/javascript">
	var calculator 	= "<?= $calculator ?>";
	var discount 	= "<?= $discount ?>";
	$(function() {  
		$('#originSelector').change(function(){
			var val1 = $(this).val();
			var origID = $(this).find(':selected').data('id');
			$('#addr_orig_id').val(origID);
			if( val1 =='' ){ 
				$('#originCustom').show(); 
			} else { 
				$('#originCustom').hide(); 
			}
		});
		$('#destSelector').change(function(){
			var val2 = $(this).val();
			var destID = $(this).find(':selected').data('id');
			$('#addr_dest_id').val(destID);
			if( val2 =='' ){ 
				$('#destCustom').show(); 
			} else { 
				$('#destCustom').hide(); 
			}
		});
		<?php if(is_page('submit-order')){ ?>
		var hhh = $('.pickupdelivery-info-group').outerHeight() + $('.additional-info-group').outerHeight() + $('.button-primary').outerHeight() + 40;
		$('.discount-box').css('bottom',hhh + 'px');
		<?php } ?>
	});
</script>	
<script defer src="<?php echo $themeurl; ?>/calculator/calc-script.js"></script>
</body>
</html>