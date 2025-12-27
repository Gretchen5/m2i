<?php
/**
 * The Template for displaying Search Results pages.
 */

get_header();

if ( have_posts() ) :
?>	

<div class="breadcrumb-wrapper bg-dark mt-5 py-5">
		<div class="container z-index-common">
				<div class="breadcumb-content">
						<h1 class="breadcumb-title text-white"><?php printf( esc_html__( 'Search Results for: %s', 'm2i' ), get_search_query() ); ?></h1>
						
				</div>
		</div>
</div>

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
else :
?>
<?php
endif;
wp_reset_postdata();

get_footer();
