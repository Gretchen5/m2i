<?php
/**
 * The template for displaying content in the single.php template.
 *
 */

  $featured_img_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); 
?>
    <section class="vs-blog-wrapper blog-details space-top space-extra-bottom">
        <div class="container">
            <div class="row gx-40">
                <div class="col-lg-8">
                    <div class="vs-blog blog-single">
                        <div class="blog-img">
                            <img width="100%" src="<?php echo $featured_img_url; ?>" alt="<?php the_title(); ?> Image">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <i class="far fa-calendar"></i> <?php echo get_the_date(); ?><span> </span>
								<i class="fal fa-user"></i> by <?php echo get_the_author(); ?>
                            </div>
                            <h1 class="blog-title"><?php the_title(); ?></h1>
                            <?php the_content(); ?>
                        </div>

												<div class="post-pagination">
														<div class="row justify-content-between align-items-center">
																<?php 
																$prev_post = get_previous_post();
																$next_post = get_next_post();
																?>

																<!-- Previous Post -->
																<?php if ( !empty($prev_post) ) : ?>
																		<div class="col">
																				<div class="post-pagi-box prev">
																						<a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>">
																								<?php if ( has_post_thumbnail($prev_post->ID) ) : ?>
																										<img src="<?php echo get_the_post_thumbnail_url($prev_post->ID); ?>" alt="<?php echo esc_attr(get_the_title($prev_post->ID)); ?>">
																								<?php endif; ?>
																								<span>Previous Post</span>
																						</a>
																				</div>
																		</div>
																<?php endif; ?>

																<!-- Home Link (Modify as needed) -->
																<div class="col-auto d-none d-sm-block">
																		<a href="<?php echo esc_url(home_url('/')); ?>" class="pagi-icon"><i class="fas fa-th"></i></a>
																</div>

																<!-- Next Post -->
																<?php if ( !empty($next_post) ) : ?>
																		<div class="col">
																				<div class="post-pagi-box next">
																						<a class="d-flex flex-row-reverse justify-content-center align-items-center" href="<?php echo esc_url(get_permalink($next_post->ID)); ?>">
																								<?php if ( has_post_thumbnail($next_post->ID) ) : ?>
																										<img src="<?php echo get_the_post_thumbnail_url($next_post->ID); ?>" alt="<?php echo esc_attr(get_the_title($next_post->ID)); ?>">
																								<?php endif; ?>
																								<span>Next Post</span>
																						</a>
																				</div>
																		</div>
																<?php endif; ?>
														</div>
												</div>
<!--                         <div class="blog-author">
													<?php $author_id = get_the_author_meta('ID'); ?>
													<div class="media-img">
															<?php echo get_avatar($author_id); ?>
													</div>
													<div class="media-body">
															<h3 class="author-name h4"><?php the_author_meta('display_name', $author_id); ?></h3>
															<p class="author-text"><?php the_author_meta('description', $author_id); ?></p>
													</div>
											</div> -->
                    </div>
                </div>
                <div class="col-lg-4">
                    <aside class="sidebar-area">
                        <div class="widget widget_search   ">
													<form action="<?php echo esc_url(home_url('/')); ?>" class="search-form" method="get">
															<input type="text" name="s" placeholder="Search Here" value="<?php the_search_query(); ?>">
															<button type="submit"><i class="far fa-search"></i></button>
													</form>
                        </div>
                        <div class="widget widget_categories   ">
                            <h3 class="widget_title">Categories</h3>
													<ul>
															<?php 
															$categories = get_categories();
															foreach ( $categories as $category ) {
																	echo '<li><a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a></li>';
															}
															?>
													</ul>
                        </div>
                        <div class="widget  ">
                            <h3 class="widget_title">Recent Posts</h3>
                            <div class="recent-post-wrap">
														<?php 
														$recent_posts_query = new WP_Query( array(
																'posts_per_page' => 3, // Number of recent posts to display
																'post_status' => 'publish',
																'ignore_sticky_posts' => 1
														));

														if ( $recent_posts_query->have_posts() ) : 
																while ( $recent_posts_query->have_posts() ) : $recent_posts_query->the_post(); ?>
																		<div class="recent-post">
																				<div class="media-img">
																						<a href="<?php the_permalink(); ?>">
																								<?php if ( has_post_thumbnail() ) : ?>
																										<img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title_attribute(); ?>">
																								<?php endif; ?>
																						</a>
																				</div>
																				<div class="media-body">
																						<h4 class="post-title"><a class="text-inherit" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
																						<div class="recent-post-meta">
																								<a href="<?php the_permalink(); ?>"><?php echo get_the_date(); ?></a>
																						</div>
																				</div>
																		</div>
																<?php endwhile;
																wp_reset_postdata();
														endif; ?>
												</div>
                        </div>
<!--                         <div class="widget widget_tag_cloud">
                            <h3 class="widget_title">Popular Tags</h3>
														<div class="tagcloud">
																<?php 
																$post_tags = get_the_tags();
																if ( $post_tags ) {
																		foreach( $post_tags as $tag ) {
																				echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '">' . esc_html($tag->name) . '</a>';
																		}
																}
																?>
														</div>
                        </div> -->
                    </aside>
                </div>
            </div>
        </div>
    </section>