    <?php
    $heading = get_sub_field('heading');
    $title = get_sub_field('title');
    $link = get_sub_field('link') ? get_sub_field('link') : '';
    ?>

    <section class=" space-top space-extra-bottom" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/process-bg-1-1.jpg" id="processv1">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <div class="title-area" data-aos="fade-up" data-aos-delay="300">
                        <span class="sec-subtitle"><?php echo $title; ?></span>
                        <h2 class="sec-title h2"><?php echo $heading; ?></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                if (have_rows('process_card_repeater')) {
                    while (have_rows('process_card_repeater')) {
                        the_row();
                        $icon = get_sub_field('icon') ? get_sub_field('icon') : '';
                        $heading = get_sub_field('heading');
                        $text_area = get_sub_field('text_area');
                        $row_index = get_row_index();
                ?>
                        <div class="col-sm-6 col-lg-3 process-style1" data-aos="fade-up" data-aos-delay="<?php echo $row_index + 2; ?>00">
                            <div class="process-arrow"><img src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/icon/process-arrow-1-1.png" alt="arrow"></div>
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
            <?php if ($link) { ?>
                <div class="container py-4 mt-5" data-aos="fade-up" data-aos-delay="500">
                    <div class="button-container d-flex flex-column justify-content-center align-items-center">
                        <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?></a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>