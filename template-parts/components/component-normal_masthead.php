    <?php
    $background_image = get_sub_field('background_image') ? get_sub_field('background_image') : '';
    $heading = get_sub_field('heading');
    $text_area = get_sub_field('text_area');
    $link = get_sub_field('link') ? get_sub_field('link') : '';
    ?>

    <style>
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.375);
            /* Black with 50% opacity */
            z-index: 1;
            /* Ensures overlay is above the background but below the content */
        }
    </style>


    <div class="breadcumb-wrapper pt-100 mt-5" style="position: relative;" data-bg-src="<?php echo $background_image['url']; ?>">
        <div class="overlay">

        </div>
        <div class="container z-index-common" style="position: relative; z-index: 1;">
            <div class="d-flex flex-column justify-content-start align-items-start col-12 col-md-10 col-lg-8">
                <h1 class="breadcumb-title mb-2 text-white"><?php echo $heading; ?></h1>
                <p class="mt-1 mb-3 pb-3 text-white"><?php echo $text_area; ?></p>
                <?php if ($link) { ?>
                    <a href="<?php echo $link['url']; ?>" class="vs-btn"><?php echo $link['title']; ?></a>
                <?php } ?>
            </div>
        </div>
    </div>