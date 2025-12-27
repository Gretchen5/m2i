<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <?php wp_head(); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">


    <?php
    $navbar_scheme   = get_theme_mod('navbar_scheme', 'navbar-light bg-light'); // Get custom meta-value.
    $navbar_position = get_theme_mod('navbar_position', 'static'); // Get custom meta-value.

    $search_enabled  = get_theme_mod('search_enabled', '1'); // Get custom meta-value.
    ?>

<body style="position: relative;" <?php body_class(); ?>>
    <script>
        AOS.init({
            easing: "ease-in-out-sine",
        });
    </script>
    <?php wp_body_open(); ?>

    <a href="#main" class="visually-hidden-focusable"><?php esc_html_e('Skip to main content', 'm2i'); ?></a>

    <div id="wrapper">
        <div class="vs-menu-wrapper">
            <div class="vs-menu-area text-center">
                <button class="vs-menu-toggle"><i class="fal fa-times"></i></button>
                <div class="mobile-logo">
                    <a href="/"><img class="py-4" width="100" height="auto" src="/wp-content/uploads/2025/06/invessio_logo.svg" alt="Invessio" class="logo"></a>
                </div>
                <div class="vs-mobile-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'custom-menu',
                        'walker'         => new Custom_Walker_Nav_Menu(),
                        'container'      => '',
                        'items_wrap'     => '<ul>%3$s</ul>',
                    ));
                    ?>
                </div>
            </div>
        </div>

        <header class="vs-header header-layout5">
            <div class="header-shape1"></div>
            <div class="header-top">
                <div class="container">
                    <div class="row align-items-center justify-content-between gx-20">
                        <div class="col d-none d-md-block">
                            <div class="header-links style-white">
                                <ul>
                                    <li><i class="far fa-envelope"></i><a href="mailto:contact@M2I.com">contact@invessio.com</a></li>
                                    <li><i class="far fa-map-marker-alt"></i>6910 E Chauncey Ln STE 120, Phoenix, AZ 85054</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sticky-wrapper">
                <div class="sticky-active">
                    <div class="menu-area position-relative">
                        <div class="container">
                            <div class="row align-items-center justify-content-between gx-40">
                                <div class="col-auto">
                                    <div class="header-logo">
                                        <a href="/"><img class="py-4" width="250" height="auto" src="/wp-content/uploads/2025/06/invessio_logo.svg" alt="Invessio Logo" class="logo"></a>
                                    </div>
                                </div>
                                <div class="col text-end text-xl-center">
                                    <nav class="main-menu menu-style4 d-none d-lg-block">
                                        <?php
                                        wp_nav_menu(array(
                                            'theme_location' => 'custom-menu',
                                            'walker'         => new Custom_Walker_Nav_Menu(),
                                            'container'      => '',
                                            'items_wrap'     => '<ul>%3$s</ul>',
                                        ));
                                        ?>
                                    </nav>
                                    <button class="vs-menu-toggle d-inline-block d-lg-none"><i class="fal fa-bars"></i></button>
                                </div>
                                <div class="col-auto d-none d-xl-block">
                                    <div class="header-btns align-items-center">
                                        <a href="/register" class="vs-btn style7">Register Now</a>
                                        <!-- <a href="#" id="clickToSearch" class="vs-btn style7 p-3"><i class="m-0 far fa-search"></i></a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="searchBar" class="showSearch">
                            <div class="col-auto">
                                <form action="<?php echo esc_url(home_url('/')); ?>" class="header-search" method="get">
                                    <input type="text" name="s" placeholder="Search here..." value="<?php the_search_query(); ?>">
                                    <button type="submit" aria-label="search-button"><i class="far fa-search"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main id="main" class="main-custom-container" <?php if (isset($navbar_position) && 'fixed_top' === $navbar_position) : echo ' style="padding-top: 100px;"';
                                                        elseif (isset($navbar_position) && 'fixed_bottom' === $navbar_position) : echo ' style="padding-bottom: 100px;"';
                                                        endif; ?>>