<section class="scroll-wrap">
  <div class="container">
    <div class="wp-block-ws-scrollspy">
      <div class="scrollspy-nav-container">
        <?php
        if (have_rows('scrollspy_nav')) {
          echo '<div class="scrollspy-nav">';
          while (have_rows('scrollspy_nav')) {
            the_row();
            $row_index = get_row_index();
            $rowww = $row_index - 1;
            echo '<a href="#section-' . $row_index  . '" class="">Slide ' . $rowww  . '</a>';
          }
          echo '</div>';
        }
        ?>
      </div>
      <div class="scrollspy-images-container">
        <?php
        if (have_rows('scrollspy_image_nav')) {
          echo '<div class="scrollspy-images">';
          while (have_rows('scrollspy_image_nav')) {
            the_row();
            echo '
                <img
                loading="lazy"
                decoding="async"
                src="' . get_sub_field('image')['url'] . '"
                width="1200"
                height="1280"
                alt="' . get_sub_field('image')['alt'] . '"
                data-section="section-' . get_row_index()  . '"
                class=""
              />
              ';
          }
          echo '</div>';
        }
        ?>
      </div>
      <?php
      if (have_rows('scrollspy_content_image_block')) {
        while (have_rows('scrollspy_content_image_block')) {
          the_row();
          $row_index = get_row_index();
          $image = get_sub_field('image') ? get_sub_field('image') : '';
          $title = get_sub_field('title');
          $heading = get_sub_field('heading');
          $text_area = get_sub_field('text_area');
          $link = get_sub_field('link') ? get_sub_field('link') : '';
      ?>
          <div id="section-<?php echo $row_index; ?>" class="wp-block-ws-scrollspy-section justify-content-around">
            <div class="row w-100">
              <?php if ($image) : ?>
                <div class="col-lg-6 scrollspy-mobile-image">
                  <img
                    loading="lazy"
                    decoding="async"
                    src="<?php echo $image['url']; ?>"
                    width="1200"
                    height="1280"
                    alt="<?php echo $image['alt']; ?>"
                    data-section="section-<?php echo $row_index; ?>" />
                </div>
              <?php endif; ?>
              <div class="col-xl-offset-1 col-lg-6">
                <?php if ($title) { ?>
                  <span class="sec-subtitle"><i class="fas fa-bring-forward"></i><?php echo $title; ?></span>
                <?php } ?>

                <h4 class="sec-title h2"><?php echo $heading; ?></h4>

                <p>
                  <?php echo $text_area; ?>
                </p>
                <?php if ($link) : ?>
                  <div class="wp-block-buttons is-layout-flex wp-block-buttons-is-layout-flex">
                    <div class="wp-block-button">
                      <a
                        class="vs-btn"
                        href="<?php echo $link['url']; ?>"><?php echo $link['title']; ?></a>
                    </div>
                  </div>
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