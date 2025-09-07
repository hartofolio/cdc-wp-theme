<?php global $themeurl,$sitename,$siteurl,$sitedesc; 
	$to_map 		= myprefix_get_option('to_map');
	$to_cpage 		= myprefix_get_option('to_cpage');
	$to_footertext 	= myprefix_get_option('to_footertext');
?>

<?php if( get_the_ID()!= $to_cpage ){ ?>
<section class="cdc-link-contact <?php echo $to_cpage.' - '.get_the_ID(); ?>">
	<div class="box">
		<a href="<?php echo get_permalink($to_cpage); ?>">CONTACT <strong>City Direct Courier</strong> NOW</a>
	</div>
</section>
<?php } ?>

<section class="cdc-map">
	<div class="map-holder">
		<?php if(trim($to_map)!==''){ echo $to_map; } else { echo '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3432.949688869016!2d-79.38602455101116!3d43.65326362420445!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDPCsDM5JzExLjYiTiA3OcKwMjInNTkuNSJX!5e0!3m2!1sid!2sid!4v1519494996703" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>'; } ?>
	</div>
</section>

<footer class="site-footer">
	<div class="box">
		<div class="cr">
			<p><?php if(trim($to_footertext)!==''){ echo $to_footertext; } else { ?>&copy;2018 <a href="<?php echo $siteurl; ?>"><?php echo $sitename; ?></a> . <em><?php echo $sitedesc; ?></em> . All right reserved<?php } ?></p>
			<p><a target="_blank" title="hartofolio | Web Design and Branding" href="http://hartofolio.com">website by hartofolio</a></p>
		</div>
	</div>
</footer>

</div><!-- .wrap -->
<?php if(is_front_page()){ ?>
<script type="text/javascript" charset="utf-8">
	$(window).load(function() {
		$('#banner-slider').flexslider({
			directionNav: false, 
			start: function(slider) {
				$('#top-content').removeClass('flexloading');
			},
			after: function(slider) {
				if (!slider.playing) {
					slider.play();
				}
			}  			
		});		
		$('.shrow').each(function(){  
			var highestBox = 0;
			$('.shcol', this).each(function(){
				if($(this).height() > highestBox) {
					highestBox = $(this).height(); 
				}
			});  			
			$('.shcol',this).height(highestBox);					
		});
	});
</script>
<?php } ?>
<?php wp_footer(); ?>
</body>
</html>