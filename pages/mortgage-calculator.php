<?php
/**
 * Template Name: Mortgage Calculator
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
                                <!-- Container -->
                                <div id="calculator" class="user-calculator-name-here">
                                <div class="mcalc-header">
                                    <h2 aria-label="Mortgage Calculator">Mortgage Calculator</h2>
                                    <p class="mcalc-sub">Fast, accurate, and mobile-friendly</p>
                                </div>

                                <!-- Inputs -->
                                <form class="mcalc-form" aria-label="Mortgage Calculator Form">
                                    <div class="mcalc-row  mcalc-grid-2">
                                        <div>
                                            <label for="mcalc-currency">Currency</label>
                                            <select id="mcalc-currency" aria-label="Currency selector">
                                                <option value="$" selected>$ (USD)</option>
                                                <option value="€">€ (EUR)</option>
                                                <option value="£">£ (GBP)</option>
                                                <option value="AED">AED</option>
                                                <option value="₹">₹ (INR)</option>
                                            </select>
                                        </div>
                                        <div>
                                             <label for="mcalc-principal">Loan Amount (Principal)
                                                <span class="mcalc-help" tabindex="0" aria-label="The total amount you borrow.">?</span>
                                            </label>
                                            <input id="mcalc-principal" type="number" min="0" step="100" placeholder="e.g., 250000" required>
                                            
                                        </div>
                                    </div>

                                    <div class="mcalc-row">
                                    <label for="mcalc-rate">Interest Rate (% APR)
                                        <span class="mcalc-help" tabindex="0" aria-label="Annual Percentage Rate. Example: 6.5">?</span>
                                    </label>
                                    <input id="mcalc-rate" type="number" min="0" max="100" step="0.01" placeholder="e.g., 6.50" required>
                                    </div>

                                    <div class="mcalc-row mcalc-grid-2">
                                    <div>
                                        <label for="mcalc-term-years">Loan Term (Years)</label>
                                        <input id="mcalc-term-years" type="number" min="0" step="1" placeholder="e.g., 30">
                                    </div>
                                    <div>
                                        <label for="mcalc-term-months">Loan Term (Months)
                                        <span class="mcalc-help" tabindex="0" aria-label="Use months if you prefer exact durations like 42 months.">?</span>
                                        </label>
                                        <input id="mcalc-term-months" type="number" min="0" step="1" placeholder="optional">
                                    </div>
                                    </div>
                                    
                                    
                                    <div class="mcalc-row  mcalc-grid-2">
                                        <div>
                                    <label for="mcalc-start">First Payment Date (optional)</label>
                                    <input id="mcalc-start" type="month">
                                    </div>
                                    <div>
                                        <label for="mcalc-extra">Additional Monthly Payment (optional)
                                        <span class="mcalc-help" tabindex="0" aria-label="Extra amount added to each monthly payment to reduce interest and shorten term.">?</span>
                                    </label>
                                    <input id="mcalc-extra" type="number" min="0" step="10" placeholder="e.g., 100">
                                    </div>
                                    </div>

                                    <div class="mcalc-actions">
                                    <button type="button" id="mcalc-calc" class="mcalc-btn" aria-label="Calculate mortgage">Calculate</button>
                                    <button type="button" id="mcalc-reset" class="mcalc-btn-alt" aria-label="Reset calculator">Reset</button>
                                    </div>

                                    <p class="mcalc-note">Tip: Fill the years or months (either works). We’ll convert for you.</p>
                                </form>

                                <!-- Results Cards -->
                                <div class="mcalc-results" aria-live="polite">
                                    <div class="mcalc-card">
                                    <div class="mcalc-card-title">Monthly Payment</div>
                                    <div class="mcalc-value" id="mcalc-monthly">—</div>
                                    </div>
                                    <div class="mcalc-card">
                                    <div class="mcalc-card-title">Total Interest</div>
                                    <div class="mcalc-value" id="mcalc-total-interest">—</div>
                                    </div>
                                    <div class="mcalc-card">
                                    <div class="mcalc-card-title">Total Payment</div>
                                    <div class="mcalc-value" id="mcalc-total-paid">—</div>
                                    </div>
                                    <div class="mcalc-card">
                                    <div class="mcalc-card-title">Pays Off In</div>
                                    <div class="mcalc-value" id="mcalc-paid-off">—</div>
                                    </div>
                                </div>

                                <!-- Tools -->
                                <div class="mcalc-tools">
                                    <button type="button" id="mcalc-toggle-schedule" class="mcalc-btn">Show Amortization</button>
                                    <button type="button" id="mcalc-download-csv" class="mcalc-btn-alt">Download CSV</button>
                                </div>

                                <!-- Amortization Table -->
                                <div id="mcalc-schedule-wrap" class="mcalc-schedule-wrap" hidden>
                                    <div class="mcalc-schedule-head">
                                    <h3>Amortization Schedule</h3>
                                    <div class="mcalc-schedule-legend">
                                        <span class="dot principal"></span> Principal
                                        <span class="dot interest"></span> Interest
                                        <span class="dot balance"></span> Balance
                                    </div>
                                    </div>
                                    <div class="mcalc-table-scroll">
                                    <table class="mcalc-table" aria-label="Amortization Schedule">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>Payment</th>
                                            <th>Principal</th>
                                            <th>Interest</th>
                                            <th>Extra</th>
                                            <th>Balance</th>
                                        </tr>
                                        </thead>
                                        <tbody id="mcalc-tbody"></tbody>
                                    </table>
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
<?php get_template_part('parts/mortgage-calculator'); ?>
</body>
</html>