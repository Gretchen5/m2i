  <?php
  $background_color = get_sub_field('background_color') ? get_sub_field('background_color') : '#CED9E1';

  ?>

  <section class="feature-wrap1 my-0 py-large" style="background-color: <?php echo $background_color; ?>;">
    <div class="container my-0">
      <div class="row justify-content-center text-center" data-aos="fade-up" data-aos-delay="500">
        <div class="col-lg-12">
          <div class="title-area">
            <h2 class="blue-heading text-uppercase text-medium"><?php echo get_sub_field('heading'); ?></h2>
            <p class="fs-md mb-0 lh-2 col-12 col-md-10 mx-auto"><?php echo get_sub_field('subheading'); ?></p>
          </div>
        </div>
      </div>
      <div class="row justify-content-center align-items-center">
        <?php
        if (have_rows('feature_card_repeater')) {
          while (have_rows('feature_card_repeater')) {
            the_row();
            $icon = get_sub_field('icon') ? get_sub_field('icon') : '';
            $heading = get_sub_field('heading');
            $text_area = get_sub_field('text_area');
            $link = get_sub_field('link') ? get_sub_field('link') : '';
            $card_bg = get_sub_field('card_bg');
            $row_index = get_row_index();
        ?>
            <div class="col-12 col-md-6 col-lg-4 row justify-content-center align-items-center my-3 mx-lg-1 mx-xl-0" data-aos="zoom-in-up" data-aos-delay="<?php echo $row_index + 2; ?>50">
              <div class="circle-card text-center text-white d-flex flex-column justify-content-center align-items-center p-3" style="background-color: <?php echo $card_bg; ?>;">
                <?php if ($icon) { ?>
                  <div class="feature-icon"><img style="height: 100px; max-width: 150px;" width="auto" height="100px" src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>"></div>
                <?php } ?>
                <h3 class="h6 text-white border-underline-2 px-3"><?php echo $heading; ?></h3>
                <p class="text-white mb-0 pt-2"><?php echo $text_area; ?></p>
                <?php if ($link) { ?>
                  <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?></a>
                <?php } ?>
              </div>
            </div>
        <?php
          }
        }
        ?>
      </div>
    </div>
    <?php
    if (get_sub_field('below_content_button')) {
    ?>
      <div class="container py-4 mt-4" data-aos="fade-up" data-aos-delay="500">
        <div class="button-container d-flex flex-column justify-content-center align-items-center">
          <span class="h3">Until Now... </span><a href="<?php echo get_sub_field('below_content_button')['url']; ?>" class="vs-btn"><?php echo get_sub_field('below_content_button')['title']; ?></a>
        </div>
      </div>
    <?php } ?>
    <?php if (get_sub_field('cta_heading') || get_sub_field('cta_body') || get_sub_field('cta_button')) { ?>
      <div class="container bg-white my-0 mt-5" data-aos="zoom-in-up" data-aos-delay="550" style="max-width: 1225px;">
        <div class="wrapper mx-auto text-center py-4 px-5" style="max-width: 950px;">
          <?php if (get_sub_field('cta_heading')) { ?>
            <h4 class="body-text-heading"><?php echo get_sub_field('cta_heading'); ?></h4>
          <?php } ?>
          <p><?php echo get_sub_field('cta_body'); ?></p>
          <a href="<?php echo get_sub_field('cta_button')['url']; ?>" class="vs-btn <?php echo get_sub_field('button_class'); ?>"><?php echo get_sub_field('cta_button')['title']; ?></a>
        </div>
      </div>
    <?php } ?>
  </section>