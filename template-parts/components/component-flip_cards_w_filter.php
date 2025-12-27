<?php
$bg = get_sub_field('bg_color');
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$link = get_sub_field('link') ? get_sub_field('link') : '';
?>

<section class="flip-cards pt-100" style="background-color: <?php echo $bg; ?>;">
  <div class="container">
    <div class="row justify-content-center text-center" data-aos="fade-up" data-aos-delay="500">
      <div class="col-lg-8">
        <div class="title-area">
          <h2 class="sec-title h2"><?php echo $heading; ?></h2>
          <p>
            <?php echo $text_area; ?>
          </p>
        </div>
      </div>
    </div>
    <div class="row d-flex justify-content-center align-items-center mb-4" data-aos="fade-up" data-aos-delay="400">
      <ul class="d-flex justify-content-center align-items-center p-0 m-0" style="list-style: none;">
        <li><a href="#" class="filter-btn" data-filter="all">All</a></li>
        <li><a href="#" class="filter-btn" data-filter="sponsors">Sponsors</a></li>
        <li><a href="#" class="filter-btn" data-filter="advisors">Advisors</a></li>
        <li><a href="#" class="filter-btn" data-filter="investors">Investors</a></li>
      </ul>
    </div>
    <div class="row justify-content-stretch align-items-stretch" data-aos="zoom-in-up" data-aos-delay="250">
      <?php
      if (have_rows('flip_cards_repeater')) {
        while (have_rows('flip_cards_repeater')) {
          the_row();
          $icon = get_sub_field('icon') ? get_sub_field('icon') : '';
          $front_heading = get_sub_field('front_heading');
          $front_description = get_sub_field('front_description');
          $back_heading = get_sub_field('back_heading');
          $back_description = get_sub_field('back_description');
          $background_color = get_sub_field('background_color');
          $cat = get_sub_field('category');
          $cat = get_sub_field('category'); // Assume return format is Array
          $cat_class = is_array($cat) ? implode(' ', $cat) : '';
          $row_index = get_row_index();
      ?>
          <div class="col-md-4 col-sm-6" data-category="<?php echo $cat_class; ?>">
            <div class="flip-card-container manual-flip">
              <div class="flip-card">
                <div class="front h-100" style="background-color: <?php echo $background_color; ?>;">
                  <?php if ($icon) : ?>
                    <div class="user pb-4 text-center text-white">
                      <img width="120px" height="120px" class="img-circle" alt="<?php echo $icon['url']; ?>" src="<?php echo $icon['url']; ?>" />
                    </div>
                  <?php endif; ?>
                  <div class="content d-flex flex-column justify-content-stretch h-100">
                    <div class="main text-white d-flex flex-column justify-content-center h-100">
                      <h3 class="h4 text-center text-white flip-card-border-underline"><?php echo $front_heading; ?></h3>
                      <p class="text-center text-white pt-4"><?php echo $front_description; ?></p>
                    </div>
                    <div class="footer">
                      <button class="btn btn-simple" onclick="rotateCard(this)">
                        <i class="fa fa-plus text-yellow"></i>
                      </button>
                    </div>
                  </div>
                </div> <!-- end front panel -->
                <div class="back" style="background-color: <?php echo $background_color; ?>;">
                  <div class="content">
                    <div class="main text-white">
                      <h4 class="text-center text-white"><?php echo $back_heading; ?></h4>
                      <p class="text-center text-white"><?php echo $back_description; ?></p>
                    </div>
                  </div>
                  <div class="footer">
                    <button class="btn btn-simple" rel="tooltip" title="Flip flip-card" onclick="rotateCard(this)">
                      <i class="fa fa-reply"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
      <?php
        }
      }
      ?>
    </div> <!-- end row -->
    <?php if ($link) : ?>
      <div class="col-lg-auto d-flex justify-content-center align-items-center mt-5 pb-3">
        <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?><i class="far fa-arrow-right"></i></a>
      </div>
    <?php endif; ?>
  </div>
</section>