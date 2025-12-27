   <section class="py-100">
     <div class="container">
       <div class="sec-line-wrap">
         <div class="sec-line" data-aos="fade-right" data-aos-delay="400"></div>
         <h2 class="text-theme fw-bold mb-0 h5" data-aos="fade-down" data-aos-delay="400"><?php echo get_sub_field('heading'); ?></h2>
         <div class="sec-line" data-aos="fade-left" data-aos-delay="400"></div>
       </div>
       <?php
        if (have_rows('logos')) {
          echo '<div class="row text-center justify-content-center align-items-center" style="padding-bottom: 75px;">';
          while (have_rows('logos')) {
            the_row();
            $logo = get_sub_field('logo') ? get_sub_field('logo') : '';
            $row_index = get_row_index();
            if ($logo) :
              echo '<div class="col-6 col-md-auto" data-aos="fade-up" data-aos-delay="' . ($row_index + 2) . '00"><img width="175px" height="auto" src="' . $logo['url'] . '" alt="' . $logo['alt'] . '"></div>';
            endif;
          }
          echo '</div>';
        }
        ?>

       <?php
        if (get_sub_field('below_logo_call_out')) {
          echo '<div class="below-logo-call-out pt-5 col-12 col-md-8 mx-auto"><h3 class="text-center fw-semibold mb-0 ">' . get_sub_field('below_logo_call_out') . '</h3></div>';
        }
        ?>
     </div>
   </section>