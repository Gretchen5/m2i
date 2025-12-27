<?php
/**
 * Template Name: Form LP
 * Description: Form page landing page for registration, subscription, etc.
 */

// Get header
get_header();

// Start the loop.
the_post();
?>

<style>
.container-flex {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch; /* Align items stretch to make children stretch full height */
    justify-content: center;
/*     padding: 20px; */
    height: 100vh; /* Set the minimum height of the container to full viewport height */
}
.image-container {
    flex: 1;
    background-size: cover; /* Cover ensures the background image covers the entire div */
    background-position: center; /* Center the background image */
    min-width: 50%;
	position: relative;
	top: 65px;
	box-shadow: 8px 0px 20px -8px rgba(0, 0, 0, .5);
}

.form-container {
    flex: 1;
    min-width: 50%;
    padding: 50px;
    display: flex;
    align-items: center; /* Center the form vertically */
    justify-content: center;
}
/* Responsive adjustments */
@media (max-width: 992px) {
    .container-flex {
        flex-direction: column;
		height: auto;

    }
	.image-container {
		flex: none;
		height: 50vh;
		top: 0;
		min-width: 100%;
		box-shadow: none;
	}
	
	.form-container {
		padding: 25px;
		position: relative;
        top: -200px;
        background-color: white;
        min-width: 90%;
        margin: 0 auto;
        border-radius: 5px;
		box-shadow: 0px -10px 20px -8px rgba(0, 0, 0, .5);
	}
}
</style>

<div class="container-flex">
	<div class="image-container" style="background-image: url('<?php echo has_post_thumbnail() ? esc_url(get_the_post_thumbnail_url()) : 'path_to_default_image.jpg'; ?>');">
		<!-- Background image set via inline style for PHP dynamic url -->
	</div>
	<div class="form-container">
		<div id="post-<?php the_ID(); ?>" <?php post_class('content'); ?>>
			<h1 class="entry-title fw-normal"><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</div>
	</div>
</div><!-- /.container-flex -->

<?php
// Get footer
get_footer();
?>
