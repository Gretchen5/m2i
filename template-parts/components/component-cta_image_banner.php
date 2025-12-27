<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area') ? get_sub_field('text_area') : '';
$link = get_sub_field('link') ? get_sub_field('link') : '';
?>

<section class="component--cta-image-banner bg-tan py-100">
    <div class="container">
        <div class="background-image py-100 rounded rounded-4" style="<?php echo $background_image; ?>">

            <div class="row justify-content-center align-items-start">
                <div class="col-12 col-md-10 px-30 text-center text-md-start">
                    <h2 class="fw-normal text-uppercase text-white text-center text-md-start"><?php echo $heading; ?></h2>
                    <p class="text-white fs-22 pb-3 col-12 col-md-8 text-center text-md-start"><?php echo $text_area; ?></p>
                    <?php if ($link) { ?>
                        <a href="<?php echo $link['url']; ?>" class="vs-btn "><?php echo $link['title']; ?></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>