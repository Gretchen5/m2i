<section class="component--tagline bg-tan py-50">
  <div class="container">
    <?php
    if (get_sub_field('tagline_text')) {
      echo '<div class="tagline"><h3 class="h5 text-center bm-0">' . get_sub_field('tagline_text') . '</h3></div>';
    }
    ?>
  </div>
</section>