<?php
/**
 * Template Name: Home Page
 *
 * @package Free_Calculators_Online
 */
get_header(); ?>

<div class="feature-images-wrapper bg-gray section-space--ptb_50">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- section-title-wrap Start -->
                <div class="section-title-wrap text-center section-space--mb_10">
                    <h1 class="heading">Online Free Calculation Tools <br><span class="text-color-primary">  Math, Fitness, Finance, Science highly-tailored IT solutions.</span></h1>
                </div>
                <!-- section-title-wrap Start -->
            </div>
        </div>

        <div class="about-resources-wrapper">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <?php get_template_part('parts/search'); ?>
                    <div class="col-lg-8 order-1 order-lg-2">
                        <div class="resources-right-box">
                           <div class="resources-right-inner text-center">
                                <div id="calculater" class="scientific-calculator">
                                    <!-- Display -->
                                    <div class="calc-display">
                                    <div id="calc-history"></div>
                                    <input type="text" id="calc-screen" readonly>
                                    </div>

                                    <!-- Calculator Body -->
                                    <div class="calc-body">
                                    <!-- Left Section -->
                                    <div class="calc-left">
                                        <button>sin</button>
                                        <button>cos</button>
                                        <button>tan</button>
                                        <button>DegRad</button>

                                        <button>sin⁻¹</button>
                                        <button>cos⁻¹</button>
                                        <button>tan⁻¹</button>
                                        <button>π</button>
                                        <button>e</button>

                                        <button>xʸ</button>
                                        <button>x³</button>
                                        <button>x²</button>
                                        <button>eˣ</button>
                                        <button>10ˣ</button>

                                        <button>ʸ√x</button>
                                        <button>³√x</button>
                                        <button>√x</button>
                                        <button>ln</button>
                                        <button>log</button>

                                        <button>(</button>
                                        <button>)</button>
                                        <button>1/x</button>
                                        <button>%</button>
                                        <button>n!</button>
                                    </div>

                                    <!-- Right Section -->
                                    <div class="calc-right">
                                        <button>7</button>
                                        <button>8</button>
                                        <button>9</button>
                                        <button>+</button>
                                        <button class="back">Back</button>

                                        <button>4</button>
                                        <button>5</button>
                                        <button>6</button>
                                        <button>–</button>
                                        <button>Ans</button>

                                        <button>1</button>
                                        <button>2</button>
                                        <button>3</button>
                                        <button>×</button>
                                        <button>M+</button>

                                        <button>0</button>
                                        <button>.</button>
                                        <button>EXP</button>
                                        <button>/</button>
                                        <button>M-</button>

                                        <button>±</button>
                                        <button>RND</button>
                                        <button class="ac">AC</button>
                                        <button class="equal">=</button>
                                        <button>MR</button>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>       
        <div class="row">
            <div class="col-12">
                <div class="feature-images__two small-mt__10">
                    <div class="modern-grid-image-box row row--30">

                        <div class="modern-grid-image-box row row--30 g-3">
                          <div class="section-under-heading text-center section-space--mt_60">
                            Discover smarter ways to solve everyday problems.
                            <a href="https://freecalculationtools.com/">Explore our free calculators today!</a>
                          </div>
                        
                          <!-- Scientific Calculator -->
                          <div class="single-item wow move-up col-6 col-md-4 col-lg-3 section-space--mt_60 small-mt__40">
                            <a href="<?php echo site_url('/scientific-calculator/'); ?>" class="projects-wrap style-04 wow move-up">
                              <div class="projects-image-box">
                                <div class="content text-center">
                                  <h5 class="heading">Scientific Calculator</h5>
                                  <div class="box-projects-arrow">
                                    <span class="button-text"></span>
                                    <i class="fas fa-arrow-right ml-1"></i>
                                  </div>
                                </div>
                              </div>
                            </a>
                          </div>
                        
                          <!-- Age Calculator -->
                          <div class="single-item wow move-up col-6 col-md-4 col-lg-3 section-space--mt_60 small-mt__40">
                            <a href="<?php echo site_url('/age-calculator-online'); ?>" class="projects-wrap style-04 wow move-up">
                              <div class="projects-image-box">
                                <div class="content text-center">
                                  <h5 class="heading">Age Calculator Online</h5>
                                  <div class="box-projects-arrow">
                                    <span class="button-text"></span>
                                    <i class="fas fa-arrow-right ml-1"></i>
                                  </div>
                                </div>
                              </div>
                            </a>
                          </div>
                        
                          <!-- BMI Calculator -->
                          <div class="single-item wow move-up col-6 col-md-4 col-lg-3 section-space--mt_60 small-mt__40">
                            <a href="<?php echo site_url('/bmi-calculator-online'); ?>" class="projects-wrap style-04 wow move-up">
                              <div class="projects-image-box">
                                <div class="content text-center">
                                  <h5 class="heading">BMI Calculator</h5>
                                  <div class="box-projects-arrow">
                                    <span class="button-text"></span>
                                    <i class="fas fa-arrow-right ml-1"></i>
                                  </div>
                                </div>
                              </div>
                            </a>
                          </div>
                        
                          <!-- Google AdSense Revenue Calculator -->
                          <div class="single-item wow move-up col-6 col-md-4 col-lg-3 section-space--mt_60 small-mt__40">
                            <a href="<?php echo site_url('/google-adsense-revenue'); ?>" class="projects-wrap style-04 wow move-up">
                              <div class="projects-image-box">
                                <div class="content text-center">
                                  <h5 class="heading">Google AdSense Revenue Calculator</h5>
                                  <div class="box-projects-arrow">
                                    <span class="button-text"></span>
                                    <i class="fas fa-arrow-right ml-1"></i>
                                  </div>
                                </div>
                              </div>
                            </a>
                          </div>
                        
                          <!-- NEW: Mortgage Calculator -->
                          <div class="single-item wow move-up col-6 col-md-4 col-lg-3 section-space--mt_60 small-mt__40">
                            <a href="<?php echo site_url('/mortgage-calculator/'); ?>" class="projects-wrap style-04 wow move-up">
                              <div class="projects-image-box">
                                <div class="content text-center">
                                  <h5 class="heading">Mortgage Calculator</h5>
                                  <div class="box-projects-arrow">
                                    <span class="button-text"></span>
                                    <i class="fas fa-arrow-right ml-1"></i>
                                  </div>
                                </div>
                              </div>
                            </a>
                          </div>
                        </div>


                    </div>
                </div>

                

            </div>
        </div>
    </div>
</div>
<div class="blog-section-wrapper section-space--pt_100  section-space--pb_70">
    <div class="container">
        <div class="row">

            <div class="col-lg-12 col-md-12">
                <div class="section-title-wrap text-center section-space--mb_40">
                    <h6 class="section-sub-title mb-20">BLOG &amp; NEWS</h6>
                    <h3 class="heading">Latest Insights and Updates from  <span class="text-color-primary"> Free Calculator Tools Online</span></h3>
                </div>
            </div>
            
        </div>

        <div class="row">
            <?php
            // WordPress loop for blog posts
            $blog_posts = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'post_status' => 'publish'
            ));

            if ($blog_posts->have_posts()) :
                while ($blog_posts->have_posts()) : $blog_posts->the_post();
            ?>
                <div class="col-lg-4 col-md-6 wow move-up animated animated" style="visibility: visible;">
                    <!--======= Single Blog Item Start ========-->
                    <div class="single-blog-item blog-grid">
                        <!-- Post Feature Start -->
                        <div class="post-feature blog-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img class="img-fluid" src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/blog/blog-01-370x230.webp" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </a>
                        </div>
                        <!-- Post Feature End -->

                        <!-- Post info Start -->
                        <div class="post-info lg-blog-post-info">
                            <div class="post-meta">
                                <div class="post-date">
                                    <span class="far fa-calendar meta-icon"></span>
                                    <?php echo get_the_date('F j, Y'); ?>
                                </div>
                            </div>

                            <h5 class="post-title font-weight--bold">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h5>

                            <div class="post-excerpt mt-15">
                                <p><?php echo wp_trim_words(get_the_excerpt(), 20, '…'); ?></p>
                            </div>
                            <div class="btn-text">
                                <a href="<?php the_permalink(); ?>">Read more <i class="ml-1 button-icon fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                        <!-- Post info End -->
                    </div>
                    <!--===== Single Blog Item End =========-->
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</div>

<div class="single-blog-item  wow move-up animated container section-space--mb_40" style="visibility: visible;">

    <!-- Post info Start -->
    <div class="post-info lg-blog-post-info">
        <div class="post-info lg-blog-post-info">
            <h3 class="post-title text-center">
                Explore Smart and Reliable Free Calculator Tools Online
            </h3>

            <div class="post-excerpt mt-15">
                <p><?php echo the_content(); ?></p>
            </div>
        </div>


    </div>
    <!-- Post info End -->
</div>
<?php get_footer(); ?>
<?php get_template_part('parts/index'); ?>
</body>
</html>