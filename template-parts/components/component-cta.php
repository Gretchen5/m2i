<?php
$background_image = get_sub_field('background_image') ? get_sub_field('background_image') : '';
$background_color = get_sub_field('background_color');

if ($background_image) {
  $att = 'data-bg-src="' . $background_image . '"';
} elseif ($background_color) {
  $att = 'style="background-color: ' . $background_color . ';"';
} else {
  $att = '';
}
?>


<section class="z-index-common space" <?php echo $att; ?>>
  <div class="container">
    <div class="row flex-column text-center text-lg-start align-items-center justify-content-center" style="position: relative; z-index: 1;">
      <div class="col-lg-10">
        <?php if (get_sub_field('title')) { ?>
          <span class="sec-subtitle" data-aos="fade-up" data-aos-delay="350"><?php echo get_sub_field('title'); ?></span>
        <?php } ?>
        <h2 class="blue-heading text-center fw-medium" data-aos="fade-up" data-aos-delay="400"><?php echo get_sub_field('heading'); ?></h2>
        <?php if (get_sub_field('text_area')) { ?>
          <p class="mb-4 mt-3 text-center" data-aos="fade-up" data-aos-delay="450"><?php echo get_sub_field('text_area'); ?></p>
        <?php } ?>
        <?php
        if (have_rows('list')) {
          echo '<ul class="cta-list mx-auto my-5 list-unstyled m-0 p-0" style="max-width: 700px;">';
          while (have_rows('list')) {
            the_row();
            $row_index = get_row_index();
        ?>
            <li class="mb-3" data-aos="zoom-in-up" data-aos-delay="<?php echo $row_index + 2; ?>50"><svg class="chevron-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"></polyline>
              </svg><?php echo get_sub_field('list_item'); ?></li>
        <?php
          }
          echo '</ul>';
        }
        ?>
      </div>
      <?php if (get_sub_field('link')) : ?>
        <div class="col-lg-auto mt-3">
          <a href="<?php echo get_sub_field('link')['url']; ?>" class="vs-btn"><?php echo get_sub_field('link')['title']; ?></a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>