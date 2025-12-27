<?php
$heading = get_sub_field('heading');
$text_area = get_sub_field('text_area');
$background_image = get_sub_field('background_image') ? get_sub_field('background_image') : '';
$video_url = get_sub_field('video_url'); // Ensure you have a field in your CMS for the video URL

if ($video_url) {
    $video_class = "hero-video-background";
}
?>
<style>
    .hero-video-background {
        position: relative;
    }

    .hero-video-background .video-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* This will cover the entire area of the section without stretching the video */
        z-index: 1;
        /* Ensure the video stays in the background */
    }

    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(20, 49, 90, .70);
        /* Adjust opacity as needed */
        z-index: 2;
        /* Make sure this is above the video but below the text and buttons */
    }

    .hero-bg.background-image {
        background-attachment: fixed;
    }

    @media screen and (min-width: 768px) {
        .hero-bg.background-image {
            background-image: none !important;
        }
    }
</style>
<section class=" <?php echo $video_class; ?> ">
    <?php if ($video_url) { ?>

        <video class="video-bg" autoplay loop muted>
            <source src="<?php echo $video_url; ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="video-overlay"></div>
    <?php } ?>
    <div class="hero-layout1">
        <div>
            <div class="hero-inner">
                <!-- <div class="hero-shape1"></div>
                    <div class="hero-shape2"></div> -->
                <?php if ($background_image) : ?>
                    <div class="hero-bg" data-bg-src="<?php echo $background_image; ?>"></div>
                <?php endif; ?>
                <div class="container">
                    <div class="hero-content col-12 col-lg-10 d-flex flex-column mx-auto text-left">
                        <h1 class="hero-title" data-aos="fade-up" data-aos-delay="300"><?php echo $heading; ?></h1>
                        <p class="hero-text" data-aos="fade-up" data-aos-delay="450"><?php echo $text_area; ?></p>

                        <?php
                        if (have_rows('buttons')) {
                            echo '<div class="hero-btns" data-aos="fade-up" data-aos-delay="550">';
                            while (have_rows('buttons')) {
                                the_row();
                                echo '<a href="' . get_sub_field('link')['url'] . '" class="vs-btn ' . get_sub_field('class') . '">' . get_sub_field('link')['title'] . '</a>';
                            }
                            echo '</div>';
                        }

                        ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>