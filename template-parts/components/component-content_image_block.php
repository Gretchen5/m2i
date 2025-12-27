    <?php
    $direction = get_sub_field('direction');
    $image = get_sub_field('image') ? get_sub_field('image') : '';
    $title = get_sub_field('title');
    $heading = get_sub_field('heading');
    $text_area = get_sub_field('text_area');
    $link = get_sub_field('link') ? get_sub_field('link') : '';
    $bg_color = get_sub_field('bg_color');
    ?>

    <section class="py-5">
        <div class="container p-5" style="background-color: <?php echo $bg_color; ?>;">
            <div class="row <?php echo $direction; ?> justify-content-center align-items-center">
                <?php if ($image) : ?>
                    <div class="col-lg-5 col-xxl-6 mb-30 pb-20 pb-lg-0" data-aos="fade-right" data-aos-delay="400">
                        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                    </div>
                <?php endif; ?>
                <div class="col-lg-7 col-xxl-6 me-xl-auto" data-aos="fade-left" data-aos-delay="400">
                    <?php if ($title) { ?>
                        <span class="sec-subtitle"><i class="fas fa-bring-forward"></i><?php echo $title; ?></span>
                    <?php } ?>
                    <h2 class="sec-title h2"><?php echo $heading; ?></h2>
                    <p class="mb-4 pb-1"><?php echo $text_area; ?></p>
                    <?php if ($link) { ?>
                        <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>