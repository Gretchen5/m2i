<?php
$heading     = get_sub_field('heading');
$content = get_sub_field('content');

$author_names       = get_sub_field('author_names');
$author_title      = get_sub_field('author_title');
?>

<section class="component--content-quote py-100 bg-tan">
    <div class="container px-4">
        <div class="heading-container col-12 pb-4">
            <h2 class="blue-heading fw-normal text-center text-uppercase"><?php echo $heading; ?></h2>
        </div>
        <div class="row flex-column align-items-center justify-content-center g-2">
            <!-- Left: Quote Text -->
            <div class="col-12 col-md-10 position-relative">
                <div class="quote-icon">“</div>
                <div class="quote-text text-center pt-4">
                    <?php if ($content) : ?><p><?php echo $content; ?></p><?php endif; ?>
                </div>
                <div class="quote-icon-2">”</div>
                <div class="quote-author text-center mt-4">
                    <strong class="text-theme fs-md"><?php echo $author_names; ?></strong><br>
                    <em class="text-theme"><?php echo $author_title; ?></em>
                </div>
            </div>

            <!-- Right: Repeater Bio Images -->
            <div class="col-12 d-flex flex-row gap-3 pt-4 align-items-center justify-content-center">
                <?php if (have_rows('bio_images')) : ?>
                    <?php while (have_rows('bio_images')) : the_row();
                        $image = get_sub_field('image') ? get_sub_field('image') : '';
                        // $bio_name  = get_sub_field('bio_name');
                    ?>
                        <div class="col-6 col-md-3 col-xxl-2 founder-card mb-4 text-md-center">
                            <?php if ($image) : ?>
                                <img width="100%" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="img-fluid rounded-top">
                            <?php endif; ?>
                            <!-- <?php if ($bio_name) : ?>
                                <div class="founder-name"><?php echo $bio_name; ?></div>
                            <?php endif; ?> -->
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>