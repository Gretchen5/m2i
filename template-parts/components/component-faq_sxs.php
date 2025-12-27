    <?php
    $title = get_sub_field('title');
    $heading = get_sub_field('heading');
    $background_image = get_sub_field('background_image') ? get_sub_field('background_image') : '';
    $foreground_image = get_sub_field('foreground_image') ? get_sub_field('foreground_image') : '';
    $video_link = get_sub_field('video_link');
    ?>

    <section class="faq-wrap1  ">
      <div class="faq-shape1" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/faq-bg-1-1.jpg"></div>
      <div class="faq-shape2" data-bg-src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/bg/faq-bg-1-2.jpg"></div>
      <div class="container">
        <div class="row gx-60">
          <div class="col-lg-6 pb-20 pb-lg-0">
            <div class="img-box2">
              <?php if ($background_image) : ?>
                <div class="d-none d-lg-block img-1" data-aos="fade-down-right" data-aos-delay="400"><img src="<?php echo $background_image['url']; ?>" alt="<?php echo $background_image['alt']; ?>"></div>
              <?php endif; ?>
              <?php if ($foreground_image) : ?>
                <div class="img-2" data-aos="fade-down-left" data-aos-delay="400"><img src="<?php echo $foreground_image['url']; ?>" alt="<?php echo $foreground_image['alt']; ?>">
                <?php endif; ?>
                <?php if ($video_link) { ?>
                  <a class="play-btn style3 position-center" data-aos="fade-up" data-aos-delay="400" href="<?php echo $video_link; ?>"><i class=""><i class="fas fa-play"></i></i></a>
                <?php } ?>
                </div>
            </div>
          </div>
          <div class="col-lg-6 align-self-center">
            <span class="sec-subtitle text-white" data-aos="fade-left" data-aos-delay="400"><i class="fas fa-bring-forward"></i><?php echo $title; ?></span>
            <h2 class="sec-title text-white mb-4 pb-2 h1" data-aos="fade-left" data-aos-delay="400"><?php echo $heading; ?></h2>
            <div class="accordion accordion-style1" id="faqVersion1">
              <?php
              if (have_rows('accordion')) {
                while (have_rows('accordion')) {
                  the_row();
                  $accordion_heading = get_sub_field('accordion_heading');
                  $accordion_body = get_sub_field('accordion_body');
                  $row_index = get_row_index();

                  if ($row_index == '1') {
                    $target = 'One';
                    $collapsed = 'show';
                  } elseif ($row_index == '2') {
                    $target = 'Two';
                    $collapsed = '';
                  } elseif ($row_index == '3') {
                    $target = 'Three';
                    $collapsed = '';
                  } elseif ($row_index == '4') {
                    $target = 'Four';
                    $collapsed = '';
                  } else {
                    $target = '';
                  }

              ?>
                  <div class="accordion-item" data-aos="fade-up" data-aos-delay="<?php echo $row_index + 2; ?>00">
                    <div class="accordion-header" id="heading<?php echo $target; ?>">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $target; ?>" aria-expanded="true" aria-controls="collapse<?php echo $target; ?>">
                        <?php echo $accordion_heading; ?>
                      </button>
                    </div>
                    <div id="collapse<?php echo $target; ?>" class="accordion-collapse collapse <?php echo $collapsed; ?>" aria-labelledby="heading<?php echo $target; ?>" data-bs-parent="#faqVersion1">
                      <div class="accordion-body">
                        <?php echo $accordion_body; ?>
                      </div>
                    </div>
                  </div>
              <?php
                }
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </section>