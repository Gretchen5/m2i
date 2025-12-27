   <section class=" space-top space-extra-bottom">
     <div class="container wow fadeInUp" data-wow-delay="0.2s">
       <div class="row justify-content-center text-center">
         <div class="col-lg-8">
           <div class="title-area">
             <span class="sec-subtitle"><?php echo get_sub_field('title'); ?></span>
             <h2 class="sec-title h2"><?php echo get_sub_field('heading'); ?></h2>
           </div>
         </div>
       </div>
       <div class="row">
         <?php
          if (have_rows('team_card_repeater')) {
            while (have_rows('team_card_repeater')) {
              the_row();
              $user_image = get_sub_field('user_image') ? get_sub_field('user_image') : '';
              $name = get_sub_field('name');
              $title = get_sub_field('title');
          ?>
             <div class="col-12 col-md-6 col-xl-3">
               <div class="team-style1">
                 <div class="team-img">
                   <?php if ($user_image) : ?>
                     <a href="/about"><img src="<?php echo $user_image['url']; ?>" alt="<?php echo $user_image['alt']; ?>"></a>
                   <?php endif; ?>
                   <?php
                    if (have_rows('social_links')) {
                      echo '<div class="team-social">';
                      while (have_rows('social_links')) {
                        the_row();
                        $social_link = get_sub_field('social_link') ? get_sub_field('social_link') : '';
                        if (!$social_link) continue;
                        echo '<a href="' . $social_link['url'] . '"><i class="fab fa-' . $social_link['title'] . '"></i></a>';
                      }
                      echo '</div>';
                    }
                    ?>
                 </div>
                 <div class="team-content">
                   <h3 class="team-title"><?php echo $name; ?></h3>
                   <p class="team-degi"><?php echo $title; ?></p>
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