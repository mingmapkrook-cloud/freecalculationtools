<?php
/**
 * Template Name: Compound Interest Calculator
 * Description: Custom page template for the compound interest calculator.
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
                <!-- section-title-wrap End -->
            </div>
        </div>

        <div class="about-resources-wrapper">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <?php get_template_part('parts/search'); ?>
                    <div class="col-lg-8 order-1 order-lg-2">
                        <div class="resources-right-box">
                            <div class="resources-right-inner text-center">
                                <!-- Calculator Container -->
                                <div id="calculator" class="user-calculator-name-here">
                                    <div class="cic-header">
                                        <h2 aria-label="Compound Interest Calculator">Compound Interest Calculator</h2>
                                        <p class="cic-sub">Plan smarter savings with real-time projections.</p>
                                    </div>

                                    <!-- Form -->
                                    <form class="cic-form" aria-label="Compound Interest Calculator Form">
                                        <div class="cic-row cic-grid-2">
                                            <div>
                                                <label for="cic-currency">Currency</label>
                                                <select id="cic-currency" aria-label="Currency selector">
                                                    <option value="$" selected>$ (USD)</option>
                                                    <option value="€">€ (EUR)</option>
                                                    <option value="£">£ (GBP)</option>
                                                    <option value="₹">₹ (INR)</option>
                                                    <option value="AED">AED</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="cic-principal">Initial Investment
                                                    <span class="cic-help" tabindex="0" aria-label="Starting amount you invest once.">?</span>
                                                </label>
                                                <input id="cic-principal" type="number" min="0" step="0.01" placeholder="e.g., 5000" required>
                                            </div>
                                        </div>

                                        <div class="cic-row cic-grid-2">
                                            <div>
                                                <label for="cic-rate">Annual Interest Rate (%)
                                                    <span class="cic-help" tabindex="0" aria-label="Expected yearly percentage return, like 6.">?</span>
                                                </label>
                                                <input id="cic-rate" type="number" min="0" max="100" step="0.01" placeholder="e.g., 6" required>
                                            </div>
                                            <div>
                                                <label for="cic-compounding">Compounding Frequency
                                                    <span class="cic-help" tabindex="0" aria-label="How often interest is added to your balance.">?</span>
                                                </label>
                                                <select id="cic-compounding" aria-label="Compounding frequency selector">
                                                    <option value="1">Annually</option>
                                                    <option value="2">Semi-Annually</option>
                                                    <option value="4">Quarterly</option>
                                                    <option value="12" selected>Monthly</option>
                                                    <option value="365">Daily</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="cic-row cic-grid-2">
                                            <div>
                                                <label for="cic-years">Years</label>
                                                <input id="cic-years" type="number" min="0" step="1" placeholder="e.g., 10" required>
                                            </div>
                                            <div>
                                                <label for="cic-months">Months (optional)</label>
                                                <input id="cic-months" type="number" min="0" max="11" step="1" placeholder="0-11">
                                            </div>
                                        </div>

                                        <div class="cic-row cic-grid-2">
                                            <div>
                                                <label for="cic-contribution">Regular Contribution
                                                    <span class="cic-help" tabindex="0" aria-label="Extra amount you add on a repeating schedule.">?</span>
                                                </label>
                                                <input id="cic-contribution" type="number" min="0" step="0.01" placeholder="e.g., 200">
                                            </div>
                                            <div>
                                                <label for="cic-contrib-frequency">Contribution Frequency</label>
                                                <select id="cic-contrib-frequency" aria-label="Contribution frequency selector">
                                                    <option value="none" selected>No additional contributions</option>
                                                    <option value="monthly">Monthly</option>
                                                    <option value="yearly">Yearly</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="cic-row">
                                            <label for="cic-contrib-timing">Contribution Timing</label>
                                            <select id="cic-contrib-timing" aria-label="Contribution timing selector">
                                                <option value="end" selected>End of period</option>
                                                <option value="start">Beginning of period</option>
                                            </select>
                                        </div>

                                        <div class="cic-actions">
                                            <button type="button" id="cic-calc" class="cic-btn" aria-label="Calculate compound interest">Calculate</button>
                                            <button type="button" id="cic-reset" class="cic-btn-alt" aria-label="Reset calculator">Reset</button>
                                        </div>

                                        <p class="cic-note">Tip: Fill in both years and months for precise timelines. Leave contributions blank if you only invest once.</p>
                                    </form>

                                    <!-- Result Cards -->
                                    <div class="cic-results" aria-live="polite">
                                        <div class="cic-card">
                                            <div class="cic-card-title">Future Value</div>
                                            <div class="cic-value" id="cic-future">—</div>
                                        </div>
                                        <div class="cic-card">
                                            <div class="cic-card-title">Total Interest Earned</div>
                                            <div class="cic-value" id="cic-interest">—</div>
                                        </div>
                                        <div class="cic-card">
                                            <div class="cic-card-title">Total Contributions</div>
                                            <div class="cic-value" id="cic-contrib-total">—</div>
                                        </div>
                                        <div class="cic-card">
                                            <div class="cic-card-title">Overall Deposits</div>
                                            <div class="cic-value" id="cic-deposits">—</div>
                                        </div>
                                    </div>

                                    <!-- Tools -->
                                    <div class="cic-tools">
                                        <button type="button" id="cic-toggle-table" class="cic-btn">Show Growth Table</button>
                                        <button type="button" id="cic-download-csv" class="cic-btn-alt">Download CSV</button>
                                    </div>

                                    <!-- Growth Table -->
                                    <div id="cic-table-wrap" class="cic-table-wrap" hidden>
                                        <div class="cic-table-head">
                                            <h3>Yearly Growth Summary</h3>
                                            <div class="cic-table-legend">
                                                <span class="dot start"></span> Starting Balance
                                                <span class="dot contrib"></span> Contributions
                                                <span class="dot interest"></span> Interest
                                            </div>
                                        </div>
                                        <div class="cic-table-scroll">
                                            <table class="cic-table" aria-label="Compound interest yearly summary table">
                                                <thead>
                                                    <tr>
                                                        <th>Year</th>
                                                        <th>Starting Balance</th>
                                                        <th>Contributions</th>
                                                        <th>Interest Earned</th>
                                                        <th>Ending Balance</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="cic-tbody"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Calculator Container End -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="single-blog-item  wow move-up animated container section-space--mb_40" style="visibility: visible;">
    <div class="post-info lg-blog-post-info">
        <div class="post-info lg-blog-post-info">
            <div class="post-excerpt mt-15">
                <p><?php echo the_content(); ?></p>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>
<?php get_template_part('parts/compound-interest-calculator'); ?>
</body>
</html>
