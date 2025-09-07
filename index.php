<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$post_icon 		= get_post_meta( get_the_ID(), 'option_post_icon', true );
	$post_icon_id 	= get_post_meta( get_the_ID(), 'option_post_icon_id', true );
	if(trim($post_icon)==''){
		$picon = $themeurl.'/images/logo-post.png';
	} else {
		$picon 		= wp_get_attachment_image_src( $post_icon_id, 'post-img' );
		$picon 		= $picon[0];
	}
 	
	$fimage = $themeurl.'/images/post-heading.jpg';
	if(has_post_thumbnail()){
		$featuredimage 	= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'banner-img' );
		$fimage 		= $featuredimage[0];
	}	
?>
<section class="cdc-main-content">
	<header class="cdc-head-content" style="background-image:url(<?php echo $fimage; ?>);">
		<div class="box">
			<div class="post-meta">
				<h1><?php the_title(); ?></h1>
				<?php if(is_single()){ ?><p><?php the_time('F d, Y'); ?>. in <?php the_category(', '); ?></p><?php } ?>
			</div>
		</div>
	</header>
	<article class="cdc-body-content">
		<div class="box clr">
			<div class="cdc-logo-box"><img src="<?php echo $picon; ?>"/></div>
			<div class="cdc-content-box post">
				<?php the_content(); ?>
			</div>			
		</div>
	</article>
</section>
<?php 
	$to_cdc 		= myprefix_get_option('to_cdc');
	$to_testi_bg 	= myprefix_get_option('to_testi_bg');
	if(trim($to_testi_bg) !==''){
		$testi_bg = $to_testi_bg;
	} else {
		$testi_bg = $themeurl.'/images/testi-bg.jpg';
	}
	if(trim($to_cdc) !=='' && is_page($to_cdc)){
		
		$testi_args = array(
			'post_type' => 'cdc_testimonial',
			'posts_per_page' => -1,
		);
		$testi_q = new WP_Query($testi_args);
		if ($testi_q->have_posts()) :
		echo '<section class="testimonial-content cdc-full-testi" id="customer-testimonials">';
		echo '<div class="bg-holder" style="background-image:url('.$testi_bg.');">';
		echo '<div class="box"><h2>Customer Testimonials</h2>';
		$j = 1;
		while ($testi_q->have_posts()) : $testi_q->the_post();			
			if (has_post_thumbnail()){ 
				$cimage = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'person-img' );
				$cimage = $cimage[0];
			} else {
				$cimage = $themeurl.'/images/person.png';
			}
			if ($j % 2 == 0){
				$kls = 'teim';
			} else {
				$kls = 'imte';
			}
			?>
			<div class="testimo-box <?php echo $kls; ?> clr">
				<div class="testimo-img">
					<img src="<?php echo $cimage; ?>"/>
				</div>
				<div class="testimo-text">
					<?php the_content(); ?>
					<p class="name"><em>- <?php the_title(); ?></em></p>
				</div>
			</div>
			<?php
			$j++;
		endwhile; 
		echo '</div>';
		echo '</div>';
		echo '</section>';
		endif; 
		wp_reset_query();
	}
?>
<?php endwhile; endif; ?>
<?php get_footer(); ?>