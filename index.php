<?php
/**
 * Template Name: Blog Index
 * Description: The template for displaying the Blog index /blog.
 *
 */

get_header();

$page_id = get_option( 'page_for_posts' );
?>
<!-- <div class="breadcumb-wrapper " data-bg-src="assets/img/breadcumb/breadcumb-bg.jpg">
		<div class="container z-index-common">
				<div class="breadcumb-content">
						<h1 class="breadcumb-title">Blog List</h1>
						<div class="breadcumb-menu-wrap">
								<ul class="breadcumb-menu">
										<li><a href="index.html">Home</a></li>
										<li>Blog List</li>
								</ul>
						</div>
				</div>
		</div>
</div> -->

    <section class="vs-blog-wrapper space-top space-extra-bottom">
        <div class="container">
            <div class="row ">
								<?php
									get_template_part( 'archive', 'loop' );
								?>
            </div>
						<div class="vs-pagination pt-20 text-center">
								<?php
								echo paginate_links(array(
										'prev_text' => '<i class="far fa-arrow-left"></i>',
										'next_text' => '<i class="far fa-arrow-right"></i>',
										'type'      => 'list',
										'before_page_number' => '<span class="screen-reader-text">' . __('Page', 'textdomain') . ' </span>'
								));
								?>
						</div>

        </div>
    </section>



<?php
get_footer();
