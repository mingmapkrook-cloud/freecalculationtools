<?php
/**
 * Template Name: Google AdSense Calculator Page
 * Description: A custom page template that includes the comment section.
 */
get_header(); ?>

<div class="feature-images-wrapper bg-gray section-space--ptb_50">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- section-title-wrap Start -->
                <div class="section-title-wrap text-center section-space--mb_10">
                    <h1 class="heading"><?php echo the_title();?></h1>
                </div>
                <!-- section-title-wrap Start -->
            </div>
        </div>

        <div class="about-resources-wrapper">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-lg-4 order-2 order-lg-1">
                        <div class="resources-left-box">
                            <div class="resources-inner">
                                <h6 class="sub-title mb-20">Resources</h6>
                                <h3 class="heading">Search <span class="text-color-primary"> Calculator.</span></h3>
                                <div class="button mt-30 contact-inner mt-2">
                                    <form action="#" method="get">
                                        <input type="text" name="s" placeholder="Search calculator..." required>
                                       <button type="submit" class="ht-btn ht-btn-md w-100 mt-2">
                                        <i class="fas fa-search"></i> Search
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 order-1 order-lg-2">
                        <div class="resources-right-box">
                           <div class="resources-right-inner text-center">
                                <!-- Adsense Revenue Calculator -->
                                <div id="calculater" class="adsense-calculator">
                                    <h2>Google AdSense Revenue Calculator</h2>

                                    <div class="calc-field">
                                        <label>Select Country</label>
                                        <select id="country"></select>
                                    </div>

                                    <div class="calc-field">
                                        <label>Monthly Pageviews</label>
                                        <input type="range" id="pageviews" min="1000" max="1000000" step="1000" value="30000">
                                        <span id="pageviews-value">30,000</span>
                                    </div>

                                    <div id="result" class="result-box">
                                        <h3>Estimated Monthly Earnings:</h3>
                                        <p id="earning">$0.00</p>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>       
    </div>
</div>

<div class="single-blog-item  wow move-up animated container section-space--mb_40" style="visibility: visible;">

    <!-- Post info Start -->
    <div class="post-info lg-blog-post-info">
        <div class="post-info lg-blog-post-info">
            <div class="post-excerpt mt-15">
                <p><?php echo the_content(); ?></p>
            </div>
        </div>


    </div>
    <!-- Post info End -->
</div>
<?php get_footer(); ?>
<?php get_template_part('parts/google-adsense-calculator'); ?>
</body>
</html>