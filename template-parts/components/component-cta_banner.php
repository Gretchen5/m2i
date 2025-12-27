<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
$logo = get_sub_field('logo') ? get_sub_field('logo') : '';
$heading = get_sub_field('heading');

?>

<section class="component--cta-banner position-relative">
    <div class="background-image py-100" style="<?php echo $background_image; ?>">
        <div class="overlay-blue"></div>
        <div class="container position-relative z-3">
            <div class="row justify-content-center align-items-center">
                <div class="col-12 mx-auto text-center">
                    <?php if ($logo) : ?>
                        <img src="<?php echo $logo['url']; ?>" alt="<?php echo $logo['alt']; ?>" class="cta-banner-img mb-4">
                    <?php endif; ?>
                    <h2 class="cta-banner-heading text-uppercase mt-5 text-white"><?php echo $heading; ?></h2>
                </div>
            </div>
        </div>
    </div>
</section>