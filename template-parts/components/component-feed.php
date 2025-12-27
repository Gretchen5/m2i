<section class="vs-blog-wrapper space-top space-extra-bottom" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/blog-bg-1-1.jpg">
    <div class="container wow fadeInUp" data-wow-delay="0.2s">
        <!-- Dynamic heading and title -->
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="title-area">
                    <span class="sec-subtitle"><?php echo get_sub_field('section_subtitle'); ?></span>
                    <h2 class="sec-title h2"><?php echo get_sub_field('section_title'); ?></h2>
                </div>
            </div>
        </div>
        <!-- Dynamic blog posts from Relationship field -->
        <div class="row vs-carousel" data-slide-show="3" data-md-slide-show="2">
            <?php 
            $posts = get_field('selected_blog_posts');
            if( $posts ): ?>
                <?php foreach( $posts as $post): // variable must be called $post (IMPORTANT) ?>
                    <?php setup_postdata($post); ?>
                    <div class="col-xl-4">
                        <div class="vs-blog blog-style1">
                            <div class="blog-img">
                                <img src="<?php echo get_the_post_thumbnail_url($post->ID); ?>" alt="<?php echo get_the_title(); ?>" class="w-100">
                                <div class="blog-content">
                                    <div class="blog-meta">
                                        <a href="<?php the_permalink(); ?>"><i class="far fa-calendar"></i><?php echo get_the_date(); ?></a>
                                        <a href="<?php the_permalink(); ?>"><i class="fal fa-user"></i>by <?php the_author(); ?></a>
                                    </div>
                                    <h3 class="blog-title h5"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <a href="<?php the_permalink(); ?>" class="link-btn">Read Details<i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php wp_reset_postdata(); // IMPORTANT - reset the $post object so the rest of the page works correctly ?>
            <?php endif; ?>
        </div>
    </div>
</section>