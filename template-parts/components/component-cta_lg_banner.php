    <?php
    $image = get_sub_field('image') ? get_sub_field('image') : '';
    $title = get_sub_field('title');
    $heading = get_sub_field('heading');
    $link = get_sub_field('link') ? get_sub_field('link') : '';
    ?>
    <section class="about-wrap2 position-relative space-top space-bottom">
        <div class="about-shape2" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/ab-bg-6-1.jpg"></div>
        <div class="container container-style2">
            <div class="row align-items-center">
                <?php if ($image) : ?>
                    <div class="col-lg-6 col-xxl-auto mb-40 mb-lg-0" data-aos="zoom-in-right" data-aos-delay="350">
                        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                    </div>
                <?php endif; ?>
                <div class="col-lg-6 col-xxl-auto">
                    <div class="about-box3">
                        <span class="sec-subtitle2"><i class="fal fa-arrow-right"></i><?php echo $title; ?></span>
                        <h2 class="sec-title4"><?php echo $heading; ?></h2>
                        <div class="list-style4">
                            <?php
                            if (have_rows('list_items')) {
                                echo '<ul>';
                                while (have_rows('list_items')) {
                                    the_row();
                                    $row_index = get_row_index();
                                    echo '<li data-aos="zoom-in-up" data-aos-delay="' . ($row_index + 1) . '50"><i class="far fa-check"></i>' . get_sub_field('list_item') . '</li>';
                                }
                                echo '</ul>';
                            }
                            ?>
                        </div>
                        <?php if ($link) : ?>
                            <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?><i class="fal fa-long-arrow-right"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>