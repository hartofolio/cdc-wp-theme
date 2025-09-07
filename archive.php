<?php get_header(); ?>
<?php if (have_posts()) : ?>
	<section class="cdc-main-content">
		<?php while (have_posts()) : the_post(); 
			$post_icon 		= get_post_meta( get_the_ID(), 'option_post_icon', true );
			$post_icon_id 		= get_post_meta( get_the_ID(), 'option_post_icon_id', true );
			if(trim($post_icon)==''){
				$picon = $themeurl.'/images/logo-post.png';
			} else {
				$picon 		= wp_get_attachment_image_src( $post_icon_id, 'icon-img' );
				$picon 		= $picon[0];
			}
			
			$fimage = $themeurl.'/images/post-heading.jpg';
			if(has_post_thumbnail()){
				$featuredimage 	= wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'banner-img' );
				$fimage 		= $featuredimage[0];
			}	
		?>	<div class="post-item">
			<header class="cdc-head-content" style="background-image:url(<?php echo $fimage; ?>);">
				<div class="box">
					<div class="post-meta">
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php if(is_single()){ ?><p><?php the_time('F d, Y'); ?>. in <?php the_category(', '); ?></p><?php } ?>
					</div>
				</div>
			</header>
			<article class="cdc-body-content">
				<div class="box clr">
					<div class="cdc-logo-box"><img src="<?php echo $picon; ?>"/></div>
					<div class="cdc-content-box post">
						<?php the_excerpt(); ?>
					</div>
				</div>
			</article>
			</div>
		<?php endwhile; ?> 
	</section>
	<?php
		/*--PAGINATION--*/  
		global $wp_query;
		$big = 999999999; // need an unlikely integer
		?><section class="pagination"><div class="box"><?php
		echo paginate_links(array(
			'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
			'format' => '?paged=%#%',
			'current' => max (1, get_query_var('paged')),
			'total' => $wp_query->max_num_pages,
			'prev_text'    => __('PREV'),
			'next_text'    => __('NEXT')
		));		
		?></div></section><?php
		/*--END-PAGINATION--*/
	?>
<?php endif; ?>
<?php get_footer(); ?>