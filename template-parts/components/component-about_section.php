 <?php
    $title = get_sub_field('title');
    $heading = get_sub_field('heading');
    $text_area = get_sub_field('text_area');
    $link = get_sub_field('link') ? get_sub_field('link') : '';
    $icon = get_sub_field('icon') ? get_sub_field('icon') : '';
    $label = get_sub_field('label');
    $sub_label = get_sub_field('sub_label');
    $cta_link = get_sub_field('cta_link') ? get_sub_field('cta_link') : '';
    $background_image = get_sub_field('background_image') ? get_sub_field('background_image') : '';
    $foreground_image = get_sub_field('foreground_image') ? get_sub_field('foreground_image') : '';
    $video_link = get_sub_field('video_link');
    ?>

 <section class="position-relative space-extra-top space-extra-bottom">
     <!--       <span class="about-shape1 d-none d-xl-block">M2I</span> -->
     <div class="container z-index-common">
         <div class="row gx-60">
             <div class="col-lg-6 col-xl-5 mb-50 mb-lg-0" data-aos="fade-right" data-aos-delay="400">
                 <div class="img-box1">
                     <?php if ($background_image) : ?>
                         <div class="d-none d-lg-block img-1">
                             <img src="<?php echo $background_image['url']; ?>" alt="<?php echo $background_image['alt']; ?>">
                         </div>
                     <?php endif; ?>
                     <?php if ($foreground_image) : ?>
                         <div class="img-2">
                             <img src="<?php echo $foreground_image['url']; ?>" alt="<?php echo $foreground_image['alt']; ?>">
                             <?php if ($video_link) { ?>
                                 <a class="play-btn style2 position-center popup-video" href="<?php echo $video_link; ?>"><i class=""><i class="fas fa-play"></i></i></a>
                             <?php } ?>
                         </div>
                     <?php endif; ?>
                 </div>
             </div>
             <div class="col-lg-6 col-xl-7 align-self-center" data-aos="fade-left" data-aos-delay="400">
                 <span class="sec-subtitle"><i class="fas fa-bring-forward"></i><?php echo $title; ?></span>
                 <h2 class="sec-title h2"><?php echo $heading; ?></h2>
                 <div class="mb-1 mt-1 pb-1"><?php echo $text_area; ?></div>
                 <?php if ($label && $sub_label) { ?>
                     <div class="call-media" data-aos="fade-left" data-aos-delay="400">
                         <div class="call-media__icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/primary/img/icon/tel-1-1.png" alt="icon"></div>
                         <div class="media-body">
                             <span class="call-media__label"><?php echo $label; ?></span>
                             <?php if ($cta_link) : ?>
                                 <p class="call-media__info"><?php echo $sub_label; ?> <a href="<?php echo $cta_link['url']; ?>"><?php echo $cta_link['title']; ?></a></p>
                             <?php endif; ?>
                         </div>
                     </div>
                 <?php } ?>
                 <?php if ($link) { ?>
                     <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?><i class="far fa-long-arrow-right"></i></a>
                 <?php } ?>
             </div>
         </div>
     </div>
 </section>