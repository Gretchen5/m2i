<?php
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$image = get_sub_field('image') ? get_sub_field('image') : '';
$background_color = get_sub_field('background_color');
$below_card_text = get_sub_field('below_card_text') ? get_sub_field('below_card_text') : '';
$optional_link = get_sub_field('optional_link') ? get_sub_field('optional_link') : '';
?>

<section class="3-col-process-section py-100" style="background-color: <?php echo $background_color; ?>;">
  <div class="container">
    <div class="heading-wrapper row justify-content-center pb-3">
      <div class="heading-content col-12">
        <h2 class="blue-heading fw-medium text-center"><?php echo $heading; ?></h2>
        <p class="text-center pt-4" style="font-size: 20px;"><?php echo $text_area; ?></p>
      </div>
      <?php if ($image): ?>
        <div class="image-content d-none d-lg-block col-lg-3">
          <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
        </div>
      <?php endif; ?>
    </div>

    <div class="col-repeater-wrapper">
      <?php
      $cards = get_sub_field('col_content');
      $total = is_array($cards) ? count($cards) : 0;
      if (have_rows('col_content')) {
        echo '<div class="row">';
        $current = 0;
        echo '<div class="row align-items-center justify-content-center g-2">';
        while (have_rows('col_content')) {
          the_row();
          $current++;
          $is_last = ($current === $total);
          $chevron_class = $is_last ? '' : 'has-chevron';
      ?>
          <div class="process-card-wrap d-flex flex-column justify-content-center align-items-center circle-card mx-4 mb-4 <?php echo $chevron_class; ?>">
            <div class="col-card text-center p-4">
              <?php if (get_sub_field('title')) : ?>
                <h3 class="fw-medium text-uppercase text-white"><?php echo get_sub_field('title'); ?></h3>
              <?php endif; ?>
              <h4 class="h6"><?php echo get_sub_field('heading'); ?></h4>
              <?php if (get_sub_field('description')) : ?>
                <p class="mb-0"><?php echo get_sub_field('description'); ?></p>
              <?php endif; ?>
            </div>
          </div>
      <?php
        }
        echo '</div>';
      }
      ?>
    </div>
    <?php if ($below_card_text) : ?>
      <div class="list-items pt-5 d-flex justify-content-center align-items-center">
        <div><?php echo $below_card_text; ?></div>

      </div>
    <?php endif; ?>
    <?php if ($optional_link): ?>
      <div class="button-wrapper d-flex justify-content-center align-items-center mt-5">
        <a href="<?php echo $optional_link['url']; ?>" class="vs-btn"><?php echo $optional_link['title']; ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>