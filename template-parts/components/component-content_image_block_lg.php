<?php
$direction = get_sub_field('direction');
$image = get_sub_field('image') ? get_sub_field('image') : '';
$title = get_sub_field('title');
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$link = get_sub_field('link') ? get_sub_field('link') : '';

if ($direction = 'flex-row-reverse') {
    $add_style = 'container-style1';
}
?>

<section data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/about-bg-5-1.jpg">
    <div class="container <?php echo $add_style; ?>">
        <div class="row <?php echo $direction; ?> align-items-center gx-70">
            <?php if ($image) : ?>
                <div class="col-lg-6 col-xl">
                    <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                </div>
            <?php endif; ?>
            <div class="col-lg-6 col-xl-auto">
                <div class="about-box2">
                    <span class="sec-subtitle"><i class="fas fa-bring-forward"></i><?php echo $title; ?></span>
                    <h2 class="sec-title3 h1"><?php echo $heading; ?></h2>
                    <p><?php echo $text_area; ?></p>
                    <?php if ($link) : ?>
                        <a href="<?php echo $link['url']; ?>" class="vs-btn mt-4"><?php echo $link['title']; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>