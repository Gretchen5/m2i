    <section class=" space-top space-extra-bottom">
        <div class="container wow fadeInUp" data-wow-delay="0.2s">
            <div class="row justify-content-between">
                <div class="col-lg-8 text-center text-lg-start">
                    <div class="title-area">
                        <span class="sec-subtitle"><i class="fas fa-bring-forward"></i><?php echo get_sub_field('title'); ?></span>
                        <h2 class="sec-title h1"><?php echo get_sub_field('heading'); ?></h2>
                    </div>
                </div>
                <div class="col-auto d-none d-lg-block">
                    <div class="sec-btns">
                        <button class="vs-btn style4" data-slick-prev="#testislide1"><i class="far fa-arrow-left"></i>Prev</button>
                        <button class="vs-btn style4" data-slick-next="#testislide1">Next<i class="far fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="row vs-carousel" data-slide-show="3" data-md-slide-show="2" id="testislide1">
                <?php 
                    if( have_rows( 'testimonial_slider' ) ) {
                        while( have_rows( 'testimonial_slider' ) ) {
                            the_row();
                            $row_index = get_row_index();
                ?>
                <div class="col-xl-4" data-aos="zoom-in-up" data-aos-delay="<?php echo $row_index + 2; ?>50">
                    <div class="testi-style1">
                        <div class="testi-icon"><i class="fal fa-quote-right"></i></div>
                        <p class="testi-text"><?php echo get_sub_field('testimony'); ?></p>
                        <h3 class="testi-name h6"><?php echo get_sub_field('name'); ?></h3>
                        <div class="testi-degi"><?php echo get_sub_field('client_type'); ?></div>
                    </div>
                </div>
                <?php
                        }
                    }
                ?>
            </div>
        </div>
    </section>