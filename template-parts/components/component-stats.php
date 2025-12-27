<?php
$link = get_sub_field('link') ? get_sub_field('link') : '';

?>

<section class="stats py-100">
    <div class="container">
        <div class="row justify-content-center text-center" data-aos="fade-up" data-aos-delay="400">
            <div class="col-12 col-lg-11">
                <div class="title-area">
                    <h2 class="blue-heading h2"><?php echo get_sub_field('heading'); ?></h2>
                    <p class="stat-subheading pt-4"><?php echo get_sub_field('subheading'); ?></p>
                    <?php
                    $rows = get_sub_field('list_repeater');
                    $total = is_array($rows) ? count($rows) : 0;
                    if (have_rows('list_repeater')) :

                        $count = 0;
                    ?>
                        <ul class="custom-plus-list d-flex flex-wrap align-items-center justify-content-center list-unstyled m-0 p-0">
                            <?php
                            while (have_rows('list_repeater')) : the_row();
                                $count++;
                            ?>
                                <li class="d-flex align-items-center">
                                    <span class="list-item-text"><?php echo get_sub_field('list_item'); ?></span>
                                    <!-- <span class="plus-icon">+</span> -->
                                    <?php if ($count < $total) : ?>
                                        <span class="plus-icon">+</span>
                                    <?php endif; ?>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row stat-cards">
            <?php
            if (have_rows('stat_cards')) {
                while (have_rows('stat_cards')) {
                    the_row();
                    $row_index = get_row_index();
            ?>
                    <div class="stat-card col-12 col-lg-4 d-flex flex-column justify-content-stretch align-items-center" data-aos="zoom-in-up" data-aos-delay="<?php echo $row_index + 3; ?>50">
                        <p class="large-stat pb-3"><?php echo get_sub_field('large_stat'); ?></p>
                        <p class="small-stat-text text-center" style="margin-top: -2.5rem;"><?php echo get_sub_field('small_stat_text'); ?></p>
                    </div>
            <?php
                }
            }
            ?>
        </div>
        <?php if ($link) : ?>
            <div class="col-lg-auto d-flex justify-content-center align-items-center mt-5 pt-4 pb-3">
                <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?></a>
            </div>
        <?php endif; ?>
    </div>
</section>