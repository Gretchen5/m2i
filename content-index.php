<?php
/**
 * The template for displaying content in the index.php template.
 */

 $featured_img_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); 
?>
<article class="col-md-6 col-lg-4">
		<div class="vs-blog blog-style1">
				<?php if($featured_img_url) { ?>
				<div class="blog-img">
						<img src="<?php echo $featured_img_url; ?>" alt="<?php the_title(); ?> image" class="w-100">
				</div>
				<?php } ?>
				<div class="blog-content">
						<div class="blog-meta">
								<i class="far fa-calendar"></i> <?php echo get_the_date(); ?><span> </span>
								<i class="fal fa-user"></i> by <?php echo get_the_author(); ?>
						</div>
						<h3 class="blog-title h5"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<a href="<?php the_permalink(); ?>" class="link-btn">Read Details<i class="far fa-arrow-right"></i></a>
				</div>
		</div>
</article>
