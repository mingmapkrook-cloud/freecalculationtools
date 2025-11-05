<div class="col-lg-4 order-2 order-lg-1">
    <div class="resources-left-box">
        <div class="resources-inner">
            <h6 class="sub-title mb-20">Resources</h6>
            <h3 class="heading">Search <span class="text-color-primary"> Calculator.</span></h3>
            <div class="button mt-30 contact-inner mt-2 position-relative" id="calc-search-wrap">
              <form id="calc-search-form" action="<?php echo esc_url( home_url('/') ); ?>" method="get" autocomplete="off">
                <input
                  id="calc-search"
                  type="search"
                  name="s"
                  placeholder="Search calculator..."
                  class="form-control"
                  required
                  aria-label="Search calculators"
                  aria-autocomplete="list"
                  aria-controls="calc-suggestions"
                  aria-expanded="false"
                  aria-haspopup="listbox"
                  />
                <button type="submit" class="ht-btn ht-btn-md w-100 mt-2">
                  <i class="fas fa-search"></i> Search
                </button>
              </form>

              <!-- Live suggestions -->
              <ul id="calc-suggestions"
                  class="list-unstyled calc-suggest d-none"
                  role="listbox"
                  aria-label="Search suggestions">
              </ul>
            </div>

        </div>
    </div>
</div>