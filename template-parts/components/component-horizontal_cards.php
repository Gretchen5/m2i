<section class=" space-top space-extra-bottom" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/sr-bg-1-1.png">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="title-area">
                    <span class="sec-subtitle"><?php echo get_sub_field('heading'); ?></span>
                    <h2 class="sec-title h2"><?php echo get_sub_field('text_area'); ?></h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <?php
            if (have_rows('card_repeater')) {
                while (have_rows('card_repeater')) {
                    the_row();
                    $image = get_sub_field('image') ? get_sub_field('image') : '';
                    $heading = get_sub_field('heading');
                    $text_area = get_sub_field('text_area');
                    $link = get_sub_field('link') ? get_sub_field('link') : '';
                    $row_index = get_row_index();
            ?>
                    <div class="col-12 col-lg-6" data-aos="zoom-in-up" data-aos-delay="<?php echo $row_index + 2; ?>50">
                        <div class="service-style2">
                            <div class="service-img">
                                <span class="service-number">0<?php echo $row_index; ?></span>
                                <?php if ($image) : ?>
                                    <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                                <?php endif; ?>
                            </div>
                            <div class="service-content">
                                <div class="service-shape" style="background-color: #0b426a;"></div>
                                <h3 class="service-title h5"><a href="<?php echo $link['url']; ?>"><?php echo $heading; ?></a></h3>
                                <?php if ($text_area) { ?>
                                    <p class="service-text"><?php echo $text_area; ?></p>
                                <?php } ?>
                                <?php if ($link) : ?>
                                    <a href="<?php echo $link['url']; ?>" class="link-btn"><?php echo $link['title']; ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</section>