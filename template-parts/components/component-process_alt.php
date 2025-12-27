<?php
$link = get_sub_field('link') ? get_sub_field('link') : '';
if (get_sub_field('image_flip')) {
	$bg = get_sub_field('image_flip')['url'];
} else {
	$bg = "/wp-content/themes/m2i/assets/primary/img/bg/sr-bg-1-1.png";
}
?>

<div class="process py-large">
	<div class="container">
		<div class="row justify-content-center text-center" data-aos="fade-up" data-aos-delay="500">
			<div class="col-lg-10">
				<div class="title-area">
					<h2 class="sec-title h2"><?php echo get_sub_field('heading'); ?></h2>
					<p style="font-size: 18px;"><?php echo get_sub_field('subheading'); ?></p>
				</div>
			</div>
		</div>
		<div class="row justify-content-between">
			<?php
			if (have_rows('process_card_repeater')) {
				while (have_rows('process_card_repeater')) {
					the_row();
					$icon = get_sub_field('icon') ? get_sub_field('icon') : '';
					$heading = get_sub_field('heading');
					$text_area = get_sub_field('text_area');
					$row_index = get_row_index();
			?>

					<div class="col-md-4 col-xl-auto process-style2" data-aos="fade-up" data-aos-delay="<?php echo $row_index + 2; ?>00">
						<div class="process-arrow"><img src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/plus.png" alt="arrow"></div>

						<div class="process-icon">
							<?php if ($icon) : ?>
								<img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
							<?php endif; ?>
							<span class="process-number">0<?php echo get_row_index(); ?></span>
						</div>

						<h3 class="process-title h5"><?php echo $heading; ?></h3>
						<p class="process-text"><?php echo $text_area; ?></p>
					</div>

			<?php
				}
			}
			?>

		</div>
	</div>
	<?php if ($link) { ?>
		<div class="container py-4 mt-5" data-aos="fade-up" data-aos-delay="500">
			<div class="button-container d-flex flex-column justify-content-center align-items-center">
				<a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?></a>
			</div>
		</div>
	<?php } ?>
</div>