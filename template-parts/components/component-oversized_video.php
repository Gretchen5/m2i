<style>
  .video-wrapper iframe {
    width: 100%;
    height: auto;
  }

  @media screen and (min-width: 992px) {
    .video-wrapper iframe {
      width: 100%;
      height: auto;
      min-height: 700px;
    }
  }
</style>

<section class="oversized-video py-5" style="background-color: <?php echo get_sub_field('background_color'); ?>;">
  <div class="container">
    <?php 
    if(get_sub_field('heading') && get_sub_field('text_area')) { 
      $mt = 'mt-5';
    ?>
    <div class="heading-wrapper col-12 col-lg-8">
      <h2 class="sec-title h2"><?php echo get_sub_field('heading'); ?></h2>
      <p style="font-size: 20px;"><?php echo get_sub_field('text_area'); ?></p>
    </div>
    <?php } ?>
    <div class="video-wrapper <?php echo $mt; ?>">
      <?php echo get_sub_field('video_embed'); ?>
    </div>
  </div>
</section>