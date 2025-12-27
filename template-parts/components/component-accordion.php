<section class="position-relative space-top space-bottom">
  <div class="title-area text-center">
      <span class="sec-subtitle"><?php echo get_sub_field('title'); ?></span>
      <h2 class="sec-title3 h2"><?php echo get_sub_field('heading'); ?></h2>
  </div>
  <div class="container ">
    <?php 
    if( have_rows( 'accordion_lg' ) ) {
        echo '<div class="accordion accordion-style2" id="faqVersion3">';
        while( have_rows( 'accordion_lg' ) ) {
            the_row();
            $row_index = get_row_index();

            if($row_index == '1') {
            $target = 'One3';
            $collapsed = 'show';
            $ariaExpanded = 'true';
            } elseif( $row_index == '2') {
            $target = 'Two3';
            $collapsed = '';
            $ariaExpanded = 'false';
            } elseif( $row_index == '3') {
            $target = 'Three3';
            $collapsed = '';
            $ariaExpanded = 'false';
            } elseif( $row_index == '4') {
            $target = 'Four3';
            $collapsed = '';
            $ariaExpanded = 'false';
            } else {
            $target = '';
            }
    ?>
        <div class="accordion-item border-none" data-aos="fade-up" data-aos-delay="<?php echo $row_index + 1; ?>00">
            <div class="accordion-header" id="heading<?php echo $target; ?>">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $target; ?>" aria-expanded="<?php echo $ariaExpanded; ?>" aria-controls="collapse<?php echo $target; ?>">
                    <?php echo get_sub_field('accordion_heading'); ?>
                </button>
            </div>
            <div id="collapse<?php echo $target; ?>" class="accordion-collapse collapse <?php echo $collapsed; ?>" aria-labelledby="heading<?php echo $target; ?>" data-bs-parent="#faqVersion3">
                <div class="accordion-body mt-3">
                    <?php echo get_sub_field('accordion_body'); ?>
                </div>
            </div>
        </div>
    <?php 
        }
        echo '</div>';
    }
    ?>
    </div>
</section>