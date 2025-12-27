<?php
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$image = get_sub_field('image') ? get_sub_field('image') : '';
$background_color = get_sub_field('background_color');
$optional_link = get_sub_field('optional_link') ? get_sub_field('optional_link') : '';

?>

<section class="3-col-content-section py-100" style="background-color: <?php echo $background_color; ?>;">
  <div class="container">
    <div class="heading-wrapper row justify-content-center pb-3">
      <div class="heading-content col-12 col-lg-8">
        <h2 class="blue-heading text-center"><?php echo $heading; ?></h2>
        <p class="text-center pt-3 mb-0" style="font-size: 20px;"><?php echo $text_area; ?></p>
      </div>
      <?php if ($image) : ?>
        <div class="image-content d-none d-lg-block col-lg-3">
          <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
        </div>
      <?php endif; ?>
    </div>

    <div class="col-repeater-wrapper">
      <?php
      if (have_rows('col_content')) {
        echo '<div class="row">';
        while (have_rows('col_content')) {
          the_row();
      ?>
          <div class="col-12 col-md-6 col-lg-4">
            <div class="col-card text-center py-3 d-flex flex-column justify-content-stretch">
              <h3 class="h4 fw-medium text-theme border-underline py-4 mx-4"><?php echo get_sub_field('heading'); ?></h3>
              <p class="text-theme pt-4 px-3 col-12 col-lg-9 mx-auto"><?php echo get_sub_field('description'); ?></p>
            </div>
          </div>
      <?php
        }
        echo '</div>';
      }
      ?>
    </div>
    <?php if ($optional_link) : ?>
      <div class="button-wrapper d-flex justify-content-center align-items-center mt-5">
        <a href="<?php echo $optional_link['url']; ?>" class="vs-btn"><?php echo $optional_link['title']; ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>