<?php

/**
 * Template Name: Page Builder
 * Description: Custom Page Builder
 *
 */

get_header();

the_post();

if (have_rows('page_builder')) {
	// Loop through the components
	while (have_rows('page_builder')) {
		// Setup section info
		the_row();
		get_template_part('template-parts/components/component-' . get_row_layout());
	}
}

get_footer();
