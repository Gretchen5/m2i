<?php
/**
 * The Template for displaying Category Archive pages.
 */

get_header();

if ( have_posts() ) :
?>
	<header class="page-header my-5 py-5 bg-theme text-white">
		<div class="container">
		<h1 class="page-title text-white"><?php printf( esc_html__( 'Category Archives: %s', 'm2i' ), single_cat_title( '', false ) ); ?></h1>
		<?php
			$category_description = category_description();
			if ( ! empty( $category_description ) ) :
				echo apply_filters( 'category_archive_meta', '<div class="category-archive-meta">' . $category_description . '</div>' );
			endif;
		?>			
		</div>

	</header>
<?php
	echo '<div class="container">';
	get_template_part( 'archive', 'loop' );
	echo '</div>';
else :
	// 404.
	get_template_part( 'content', 'none' );
endif;

wp_reset_postdata(); // End of the loop.

get_footer();
