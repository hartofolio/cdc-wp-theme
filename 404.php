<?php get_header(); ?>
<?php  	
	$fimage = $themeurl.'/images/post-heading.jpg';
	$picon = $themeurl.'/images/logo-post.png';
?>
<section class="cdc-main-content">
	<header class="cdc-head-content" style="background-image:url(<?php echo $fimage; ?>);">
		<div class="box">
			<div class="post-meta">
				<h1>404</h1>
			</div>
		</div>
	</header>
	<article class="cdc-body-content">
		<div class="box clr">
			<div class="cdc-logo-box"><img src="<?php echo $picon; ?>"/></div>
			<div class="cdc-content-box post">
				<p>Content not found.</p>
				<p><a href="<?php echo $siteurl; ?>">Back to Homepage</a></p>
			</div>			
		</div>
	</article>
</section>
<?php get_footer(); ?>