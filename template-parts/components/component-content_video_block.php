    <?php
    $alignment = get_sub_field('alignment');
    $video_embed = get_sub_field('video_embed');
    $heading = get_sub_field('heading');
    $text_area = get_sub_field('text_area');
    $link = get_sub_field('link') ? get_sub_field('link') : '';
    $bg_color = get_sub_field('background_color');
    ?>

    <section class="video-block py-5">
        <div class="container px-4" style="background-color: <?php echo $bg_color; ?>;">
            <div class="row <?php echo $alignment; ?> justify-content-center align-items-start">
                <div class="video-embed col-lg-5 col-xxl-6 mb-30 pb-20 pb-lg-0 position-relative" style="z-index: 10;" data-aos="fade-right" data-aos-delay="400">
                    <?php echo $video_embed; ?>
                </div>
                <div class="col-lg-7 col-xxl-6 me-xl-auto ps-lg-4" data-aos="fade-left" data-aos-delay="400">
                    <h2 class="sec-title h2"><?php echo $heading; ?></h2>
                    <div class="mb-4 pb-1"><?php echo $text_area; ?></div>
                    <?php if ($link) { ?>
                        <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>