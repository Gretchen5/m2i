<?php
$bg_color = '';
if (get_sub_field('image_flip')) {
    $bg = get_sub_field('image_flip')['url'];
} elseif (get_sub_field('bg_color')) {
    $bg = "";
    $bg_color = get_sub_field('bg_color');
} else {
    $bg = "/wp-content/uploads/2024/04/sr-bg-1-1-e1714445757447.png";
}

if (get_sub_field('remove_bottom_padding')) {
    $padding = '';
} else {
    $padding = 'pb-5';
}

?>

<section class="component--content-block pt-5 <?php echo $padding; ?>" style="background-color: <?php echo $bg_color; ?>;">
    <div class="container" data-aos="fade-up" data-aos-delay="400">
        <?php if (get_sub_field('heading')) { ?>
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="title-area">
                        <span class="sec-subtitle"><?php echo get_sub_field('heading'); ?></span>
                        <h2 class="blue-heading fw-medium"><?php echo get_sub_field('text_area'); ?></h2>
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="row justify-content-center">
            <?php echo get_sub_field('wysiwyg'); ?>
        </div>
    </div>
</section>