<section class=" space-top space-extra-bottom" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/sr-bg-1-1.png">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <div class="title-area">
          <?php if (get_sub_field('title')) { ?>
            <span class="sec-subtitle"><?php echo get_sub_field('title'); ?></span>
          <?php } ?>
          <h2 class="sec-title h2"><?php echo get_sub_field('heading'); ?></h2>
          <p>
            <?php echo get_sub_field('text_area'); ?>
          </p>
        </div>
      </div>
    </div>
    <div class="row justify-content-lg-center">
      <?php
      if (have_rows('card_repeater')) {
        while (have_rows('card_repeater')) {
          the_row();
          $icon = get_sub_field('icon') ? get_sub_field('icon') : '';
          $heading = get_sub_field('heading');
          $text_area = get_sub_field('text_area');
          $link = get_sub_field('link') ? get_sub_field('link') : '';
          $row_index = get_row_index();
      ?>
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $row_index + 2; ?>00" data-aos-duration="350">
            <div class="service-style1">
              <!-- 					  data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/sr-box-bg-1.jpg" -->
              <div class="service-bg"></div>
              <?php if ($icon) : ?>
                <div class="service-icon"><img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>"></div>
              <?php endif; ?>
              <h3 class="service-title h5"><?php echo $heading; ?></h3>
              <p class="service-text"><?php echo $text_area; ?></p>
              <?php if ($link) { ?>
                <a href="<?php echo $link['url']; ?>" class="vs-btn style3"><?php echo $link['title']; ?><i class="far fa-long-arrow-right"></i></a>
              <?php } ?>
            </div>
          </div>
      <?php
        }
      }
      ?>
    </div>
    <?php if (get_sub_field('bottom_button')) { ?>
      <div class="row button-container justify-content-center align-items-center mt-5" data-aos="fade-up" data-aos-delay="400" data-aos-duration="350">
        <div class="button-wrap" style="width: auto;">
          <a href="<?php echo get_sub_field('bottom_button')['url']; ?>" class="vs-btn"><?php echo get_sub_field('bottom_button')['title']; ?><i class="far fa-long-arrow-right"></i></a>
        </div>
      </div>
    <?php } ?>
  </div>
</section>