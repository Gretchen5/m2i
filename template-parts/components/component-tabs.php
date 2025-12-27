<div class="custom-container space-top space-extra-bottom">
    <?php
    if (have_rows('tab_title')) {
        echo '<div class="filter-menu1 filter-menu-active" data-aos="fade-up" data-aos-delay="300">';
        while (have_rows('tab_title')) {
            the_row();
            $row_index_tabs = get_row_index();
            echo '<button class="tab-button" data-filter=".feature_' . $row_index_tabs . '">' . get_sub_field('tab_title_text') . '</button>';
        }
        echo '</div>';
    }
    ?>


    <?php
    if (have_rows('tab_items')) {
        echo '<div class="row filter-active2" data-aos="fade-up" data-aos-delay="300">';
        while (have_rows('tab_items')) {
            the_row();
            $direction = get_sub_field('direction');
            $image = get_sub_field('image') ? get_sub_field('image') : '';
            $title = get_sub_field('title');
            $heading = get_sub_field('heading');
            $text_area = get_sub_field('text_area');
            $link = get_sub_field('link') ? get_sub_field('link') : '';
            $row_index = get_row_index();
    ?>
            <div class="py-5 filter-item feature_<?php echo $row_index; ?>" data-aos="zoom-in-up" data-aos-delay="<?php echo $row_index + 2; ?>50">
                <div class="row <?php echo $direction; ?> justify-content-center align-items-center">
                    <?php if ($image) : ?>
                        <div class="col-12 col-lg-6 col-xxl-auto mb-30 pb-20 pb-lg-0">
                            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                        </div>
                    <?php endif; ?>
                    <div class="col-12 col-lg-6 col-xxl-6">
                        <span class="sec-subtitle"><i class="fas fa-bring-forward"></i><?php echo $title; ?></span>
                        <h2 class="sec-title h1"><?php echo $heading; ?></h2>
                        <p class="mb-4 pb-1"><?php echo $text_area; ?></p>
                        <?php if ($link) : ?>
                            <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
    <?php
        }
        echo '</div>';
    }

    ?>
</div>
</div>