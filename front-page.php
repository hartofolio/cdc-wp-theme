<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); 
	$banner 		= get_post_meta( get_the_ID(), 'option_banner', true ); 
	$hexagons 		= get_post_meta( get_the_ID(), 'option_hexagons', true ); 
	$reasons 		= get_post_meta( get_the_ID(), 'option_reasons', true ); 
	
	$fimage = '<li style="background-image:url('.$themeurl.'/images/banner-1.jpg);"></li>';
	if(has_post_thumbnail()){
		$featuredimage 	= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'banner-img' );
		$fimage 		= '<li style="background-image:url('.$featuredimage[0].');"></li>';
	}
	if (!empty($banner)){	
		$fimage = '';
		foreach ( (array) $banner as $key => $entry ) {
			$image = '';
			if ( isset( $entry['image'] ) ) {
				$image = wp_get_attachment_image_src( $entry['image_id'], 'banner-img' );
				$image = $image[0];
				$fimage .= '<li style="background-image:url('.$image.');"></li>';
			}			
		}
	}
?>
<section class="top-content flexloading" id="top-content">
	<div class="banner flexslider" id="banner-slider">
		<ul class="slides"><?php echo $fimage; ?></ul>
	</div>
	<div class="cta-box">
		<div class="xbox">
			<div class="cta">
				<div class="line1"><img src="<?php echo $themeurl; ?>/images/motto-1.png"/></div>
				<div class="line2"><img src="<?php echo $themeurl; ?>/images/motto-2.png"/></div>
			</div>
		</div>
	</div>
</section>

<section class="welcome-content">
	<div class="box">
		<article class="post">
			<?php the_content(); ?>
		</article>
	</div>
</section><?php
if (!empty($hexagons)){	
	echo '<section class="point-content"><div class="box"><div class="boxes">';
	foreach ( (array) $hexagons as $key => $entry ) {
		$line1 = $line2 = '';
		$words = '<div class="point-box"><p>';
		if ( isset( $entry['line1'] ) ) {
			$line1 = $entry['line1'];
			$words .= $line1.'<br>';
		}
		if ( isset( $entry['line2'] ) ) {
			$line2 = $entry['line2'];
			$words .= '<strong>'.$line2.'</strong>';
		}
		echo $words.'</p></div>';
	}
	echo '</div></div></section>';
}
?><?php
$to_cdc 		= myprefix_get_option('to_cdc');
if (!empty($reasons)){	
	echo '<section class="main-content"><div class="box"><h2>WHY CHOOSE <strong>City Direct Courier</strong> ?</h2><div class="value-boxes">';
	echo '<div class="value-row shrow">';
	$k = 1;
	foreach ( (array) $reasons as $key => $entry ) {
		$icon = $themeurl.'/images/icon-quality.png';
		$title = $content = '';
		$text_color = '#231f20';
		$bg_color = 'transparent';
		if ( isset( $entry['icon'] ) ){
			$icon = wp_get_attachment_image_src( $entry['icon_id'], 'icon-img' );
			$icon = $icon[0];
		}	
		if ( isset( $entry['title'] ) ) {
			$title = $entry['title'];
		}
		if ( isset( $entry['content'] ) ) {
			$content = $entry['content'];
		}
		if ( isset( $entry['text_color'] ) ) {
			$text_color = $entry['text_color'];
		}
		if ( isset( $entry['bg_color'] ) ) {
			$bg_color = $entry['bg_color'];
		}
		if(trim($title) !==''){ $title = '<strong>'.$entry['title'].'</strong><br>'; }
		echo '<div class="value-box shcol" style="background:'.$bg_color.';color:'.$text_color.';"><img src="'.$icon.'"/><p>'.$title.$content.'</p></div>';
		if ($k % 2 == 0){
			echo '</div><div class="value-row shrow">';
		}
		$k ++;
	}
	echo '<div class="value-box shcol link-box"><p><a href="'.get_permalink($to_cdc).'"><strong>Want to Know More?</strong><br><em>(Click Here)</em></a></p></div>';
	echo '</div>';
	echo '</div></div></section>';
}
?><?php endwhile; endif; ?>
<?php
	$to_testi_bg 	= myprefix_get_option('to_testi_bg');
	if(trim($to_testi_bg) !==''){
		$testi_bg = $to_testi_bg;
	} else {
		$testi_bg = $themeurl.'/images/testi-bg.jpg';
	}
	$testi_args = array(
		'post_type' => 'cdc_testimonial',
		'posts_per_page' => 1,
		'orderby' => 'rand',
	);
	$testi_q = new WP_Query($testi_args);
	if ($testi_q->have_posts()) :
	echo '<section class="testimonial-content">';
	echo '<div class="bg-holder '.$to_testi_bg.'" style="background-image:url('.$testi_bg.');">';
	echo '<div class="box"><h2>Customer Testimonials</h2>';
		while ($testi_q->have_posts()) : $testi_q->the_post();			
			if (has_post_thumbnail()){ 
				$cimage = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'person-img' );
				$cimage = $cimage[0];
			} else {
				$cimage = $themeurl.'/images/person.png';
			}
			?>
			<div class="testi-outbox">
			<div class="testi-box">
				<div class="testi-text">
					<?php the_content(); ?>
					<p class="name"><em>- <?php the_title(); ?></em></p>
				</div>
				<div class="testi-img">
					<img src="<?php echo $cimage; ?>"/>
				</div>
			</div>
			</div>
			<?php
		endwhile; 
	echo '</div>';
	echo '</div>';
	echo '</section>';
	endif; 
	wp_reset_query();
?>
<?php get_footer(); ?>