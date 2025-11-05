<?php
/**
 * Template Name: BMI Calculator Page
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
                                    <div class="bmi-pro card shadow-lg border-0 mx-auto p-4" style="max-width:720px;">
                                        <h3 class="text-center mb-2" style="color:#086AD8;">BMI Calculator</h3>
                                        <p class="text-center text-muted mb-4">Check your Body Mass Index and detailed health metrics.</p>

                                        <!-- Inputs -->
                                        <div class="row g-3">
                                            <div class="col-6 col-md-3">
                                            <label for="bmiAge" class="fw-bold mb-1">Age <span class="text-muted">(2–120)</span></label>
                                            <input type="number" id="bmiAge" class="form-control text-center" min="2" max="120" value="25">
                                            </div>
                                            <div class="col-6 col-md-3">
                                            <label for="bmiGender" class="fw-bold mb-1">Gender</label>
                                            <select id="bmiGender" class="form-select text-center">
                                                <option value="male" selected>Male</option>
                                                <option value="female">Female</option>
                                                <option value="other">Other</option>
                                            </select>
                                            </div>
                                            <div class="col-6 col-md-3">
                                            <label for="bmiHeight" class="fw-bold mb-1">Height</label>
                                            <div class="input-group">
                                                <input type="number" id="bmiHeight" class="form-control text-center" min="30" max="260" step="0.1" value="180">
                                                <span class="input-group-text">cm</span>
                                            </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                            <label for="bmiWeight" class="fw-bold mb-1">Weight</label>
                                            <div class="input-group">
                                                <input type="number" id="bmiWeight" class="form-control text-center" min="5" max="400" step="0.1" value="65">
                                                <span class="input-group-text">kg</span>
                                            </div>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="d-flex gap-2 mt-3">
                                            <button id="bmiCalculate" class="btn btn-lg bmi-btn flex-fill">Calculate BMI</button>
                                            <button id="bmiCopy" class="btn btn-lg btn-outline-primary flex-fill" style="border-color:#086AD8;color:#ffffff;">Save / Copy</button>
                                        </div>

                                        <!-- Result -->
                                        <div id="bmiResultBlock" class="mt-4" aria-live="polite">
                                            <!-- Summary line -->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                            <div id="bmiSummary" class="fs-5 fw-semibold text-dark">Result will appear here</div>
                                            <span id="bmiBadge" class="badge rounded-pill px-3 py-2"></span>
                                            </div>

                                            <!-- Scale -->
                                            <div class="bmi-scale-wrap mt-3">
                                            <div class="bmi-scale" id="bmiScale">
                                                <div class="bmi-seg seg-under" id="segUnder"></div>
                                                <div class="bmi-seg seg-normal" id="segNormal"></div>
                                                <div class="bmi-seg seg-over" id="segOver"></div>
                                                <div class="bmi-seg seg-obese" id="segObese"></div>
                                                <div class="bmi-pointer" id="bmiPointer" title="Your BMI"></div>
                                            </div>
                                            <div class="bmi-ticks" id="bmiTicks"></div>
                                            <div class="bmi-labels d-flex justify-content-between mt-1 small text-muted">
                                                <span>Underweight</span><span>Normal</span><span>Overweight</span><span>Obesity</span>
                                            </div>
                                            </div>

                                            <!-- Details grid -->
                                            <div class="row g-3 mt-3">
                                            <div class="col-12 col-md-4">
                                                <div class="bmi-tile">
                                                <div class="bmi-tk">BMI</div>
                                                <div class="bmi-tv" id="bmiValue">–</div>
                                                <div class="bmi-sub">kg/m²</div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="bmi-tile">
                                                <div class="bmi-tk">Healthy BMI range</div>
                                                <div class="bmi-tv" id="bmiRange">18.5 – 25</div>
                                                <div class="bmi-sub">kg/m²</div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="bmi-tile">
                                                <div class="bmi-tk">Healthy weight for height</div>
                                                <div class="bmi-tv" id="bmiHealthyWeight">–</div>
                                                <div class="bmi-sub">kg</div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="bmi-tile">
                                                <div class="bmi-tk">BMI Prime</div>
                                                <div class="bmi-tv" id="bmiPrime">–</div>
                                                <div class="bmi-sub">BMI / 25</div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="bmi-tile">
                                                <div class="bmi-tk">Ponderal Index</div>
                                                <div class="bmi-tv" id="bmiPi">–</div>
                                                <div class="bmi-sub">kg/m³</div>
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
<?php get_template_part('parts/bmi-calculater'); ?>
</body>
</html>