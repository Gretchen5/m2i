<section class="large-cards py-100">
  <div class="container">
    <div class="heading-container col-12 col-lg-10 mx-auto pb-5">
      <h2 class="text-center blue-heading text-uppercase"><?php echo get_sub_field('heading'); ?></h2>
    </div>
    <?php
    if (have_rows('cards')) {
      while (have_rows('cards')) {
        the_row();
        $background_image = get_sub_field('background_image');
        $background_color = get_sub_field('background_color');
        $heading = get_sub_field('heading');
        $body = get_sub_field('body');
        $link = get_sub_field('link') ? get_sub_field('link') : '';
        $row_index = get_row_index();
    ?>

        <div class="rounded shadow px-5 pt-100 pb-100 mb-5" data-aos="zoom-in-up" data-aos-delay="<?php echo $row_index + 2; ?>50" style="background-color: <?php echo $background_color; ?>">
          <div class="row d-flex justify-content-center align-items-center g-3">
            <div class="content-container col-12 col-lg-9 position-relative ps-0 ps-lg-5">
              <h3 class="text-white"><?php echo $heading; ?></h3>
              <p class="text-white mb-4"><?php echo $body; ?></p>
              <?php if (have_rows('list_repeater')) : ?>
                <ul class="list-unstyled ps-1 ms-0 custom-stars text-white">
                  <?php while (have_rows('list_repeater')) : the_row(); ?>
                    <li class="d-flex align-items-center mb-2">
                      <span><?php echo get_sub_field('list_item'); ?></span>
                    </li>
                  <?php endwhile; ?>
                </ul>
              <?php endif; ?>
              <?php if ($link) : ?>
                <a href="<?php echo $link['url']; ?>" class="chevron-link text-white mt-3"><?php echo $link['title']; ?></a><svg class="chevron-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
              <?php endif; ?>
            </div>
            <?php if ($background_image) : ?>
              <div class="image-container col-12 col-lg-3 mt-4 mt-lg-0 d-flex justify-content-center">
                <img class="large-cards-icon" src="<?php echo $background_image['url']; ?>" alt="<?php echo $background_image['alt']; ?>">
              </div>
            <?php endif; ?>
          </div>
        </div>

    <?php
      }
    }
    ?>
  </div>
</section>