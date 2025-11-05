<?php
/**
 * Template Name: Age Calculator Page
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
                    <?php get_template_part('parts/search'); ?>
                    <div class="col-lg-8 order-1 order-lg-2">
                        <div class="resources-right-box">
                           <div class="resources-right-inner text-center">
                                <div id="calculater" class="scientific-calculator">
                                    <div class="age-calculator card shadow-lg border-0 mx-auto p-4" style="max-width:450px;">
                                        <h3 class="text-center mb-3" style="color:#086AD8;">Age Calculator</h3>
                                        <p class="text-center text-muted mb-4">Find your exact age in seconds.</p>

                                        <div class="form-group mb-3">
                                            <label for="birthDate" class="fw-bold mb-2">Enter Your Date of Birth</label>
                                            <input type="date" id="birthDate" class="form-control form-control-lg text-center">
                                        </div>

                                        <div class="d-grid">
                                            <button id="calculateAge" class="btn btn-lg age-btn">Calculate Age</button>
                                        </div>

                                        <div id="ageResult" class="mt-4 text-center fs-5 fw-semibold text-dark"></div>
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
<?php get_template_part('parts/age-calculater'); ?>
</body>
</html>