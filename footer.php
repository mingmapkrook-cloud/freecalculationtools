<?php
/**
 * The template for displaying the footer
 *
 * @package Free_Calculators_Online
 */
?>  
    <!--====================  footer area ====================-->
    <div class="footer-area-wrapper bg-gray">
        <div class="footer-area section-space--ptb_80">
            <div class="container">
                <div class="row footer-widget-wrapper">
                    <div class="col-lg-4 col-md-6 col-sm-6 footer-widget">
                        <div class="footer-widget__logo mb-30">
                            <a href="<?php echo home_url(); ?>">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo/logo.svg" width="160" height="48" class="img-fluid" alt="<?php bloginfo('name'); ?>">
                            </a>
                        </div>
                        <ul class="footer-widget__list">
                            <li>Empowering creators with free online tools and calculators for smarter digital growth.</li>
                            <li><a href="mailto:info@freecalculationtools.com" class="hover-style-link">info@freecalculationtools.com</a></li>
                            <li><a href="<?php echo home_url(); ?>" class="hover-style-link text-color-primary"><?php echo get_site_url(); ?></a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 footer-widget">
                        <h6 class="footer-widget__title mb-20">IT Services</h6>
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'footer_it_services',
                            'container'      => false,
                            'menu_class'     => 'footer-widget__list',
                            'fallback_cb'    => false,
                            'depth'          => 1,
                        ]);
                        ?>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6 footer-widget">
                        <h6 class="footer-widget__title mb-20">Quick links</h6>
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'footer_quick_links',
                            'container'      => false,
                            'menu_class'     => 'footer-widget__list',
                            'fallback_cb'    => false,
                            'depth'          => 1,
                        ]);
                        ?>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6 footer-widget">
                        <h6 class="footer-widget__title mb-20">Support</h6>
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'footer_support',
                            'container'      => false,
                            'menu_class'     => 'footer-widget__list',
                            'fallback_cb'    => false,
                            'depth'          => 1,
                        ]);
                        ?>
                        </div>


                </div>
            </div>
        </div>
        <div class="footer-copyright-area section-space--pb_30">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <span class="copyright-text">&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <a href="<?php echo home_url(); ?>">All Rights Reserved.</a></span>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <ul class="list ht-social-networks solid-rounded-icon">
                            <li class="item">
                                <a href="#" target="_blank" aria-label="Twitter" class="social-link hint--bounce hint--top hint--primary">
                                    <i class="fab fa-twitter link-icon"></i>
                                </a>
                            </li>
                            <li class="item">
                                <a href="#" target="_blank" aria-label="Facebook" class="social-link hint--bounce hint--top hint--primary">
                                    <i class="fab fa-facebook-f link-icon"></i>
                                </a>
                            </li>
                            <li class="item">
                                <a href="#" target="_blank" aria-label="Instagram" class="social-link hint--bounce hint--top hint--primary">
                                    <i class="fab fa-instagram link-icon"></i>
                                </a>
                            </li>
                            <li class="item">
                                <a href="#" target="_blank" aria-label="Linkedin" class="social-link hint--bounce hint--top hint--primary">
                                    <i class="fab fa-linkedin link-icon"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--====================  End of footer area  ====================-->
    </div>
    <!--====================  scroll top ====================-->
    <a href="#" class="scroll-top" id="scroll-top">
        <i class="arrow-top fas fa-chevron-up"></i>
        <i class="arrow-bottom fas fa-chevron-up"></i>
    </a>

    <!--====================  mobile menu overlay ====================-->
    <div class="mobile-menu-overlay" id="mobile-menu-overlay">
        <div class="mobile-menu-overlay__inner">
            <div class="mobile-menu-overlay__header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-6 col-8">
                            <!-- logo -->
                            <div class="logo">
                                <a href="<?php echo home_url(); ?>">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo/logo.svg" class="img-fluid" alt="<?php bloginfo('name'); ?>">
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 col-4">
                            <!-- mobile menu content -->
                            <div class="mobile-menu-content text-end">
                                <span class="mobile-navigation-close-icon" id="mobile-menu-close-trigger"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mobile-menu-overlay__body">
                <nav class="offcanvas-navigation">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary-menu',
                        'menu_class' => '',
                        'container' => false,
                        'fallback_cb' => false,
                        'walker' => new Custom_Walker_Nav_Menu()
                    ));
                    ?>
                </nav>
            </div>
        </div>
    </div>
    <!--====================  End of mobile menu overlay  ====================-->

    <!-- JS
    ============================================ -->
    <!-- Modernizer JS -->
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/vendor/modernizr-2.8.3.min.js"></script>

    <!-- jQuery JS -->
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/vendor/jquery-3.5.1.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/vendor/jquery-migrate-3.3.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/vendor/bootstrap.min.js"></script>

    <!-- Plugins JS (Please remove the comment from below plugins.min.js for better website load performance and remove plugin js files from avobe) -->

    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/plugins/plugins.min.js"></script>

    <!-- Main JS -->
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/main.js"></script>

    <?php wp_footer(); ?>
