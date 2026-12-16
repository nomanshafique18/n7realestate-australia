<section id="explore" class="property-search-section">
    <div class="container" data-animate="fade-up">
        <!-- Category Tabs -->
        <ul class="nav search-tabs" id="propertySearchTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-search-type="buy" type="button" role="tab" aria-selected="true">Buy</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-search-type="rent" type="button" role="tab" aria-selected="false">Rent</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-search-type="sell" type="button" role="tab" aria-selected="false">Sell</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-search-type="lease" type="button" role="tab" aria-selected="false">Lease</button>
            </li>
        </ul>

        <!-- Search Form -->
        <form action="#" method="GET" class="search-bar-form mt-4">
            <input type="hidden" name="type" id="searchTypeInput" value="buy">

            <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-3">
                <div class="search-input-wrap flex-grow-1">
                    <i class="bi bi-search search-input-icon"></i>
                    <input
                        type="text"
                        name="query"
                        class="search-input-pill"
                        placeholder="Search Suburb, Postcode Or State"
                        aria-label="Search Suburb, Postcode Or State"
                    >
                </div>

                <div class="d-flex align-items-center gap-3">
                    <button
                        type="button"
                        class="btn-filters"
                        data-bs-toggle="collapse"
                        data-bs-target="#propertyAdvancedFilters"
                        aria-expanded="false"
                        aria-controls="propertyAdvancedFilters"
                    >
                        <i class="bi bi-sliders"></i>
                        <span>Filters</span>
                    </button>

                    <button type="submit" class="btn-search-gold">
                        Search
                    </button>
                </div>
            </div>

            <!-- Collapsible Filters Panel -->
            <div class="collapse mt-3" id="propertyAdvancedFilters">
                <div class="search-filters-panel">
                    <div class="row g-3">
                        <div class="col-sm-6 col-lg-3">
                            <label class="form-label small text-muted mb-1">Property Type</label>
                            <select name="property_type" class="form-select form-select-sm rounded-pill">
                                <option value="">Any Type</option>
                                <option value="house">House</option>
                                <option value="apartment">Apartment &amp; Unit</option>
                                <option value="townhouse">Townhouse</option>
                                <option value="land">Land</option>
                            </select>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <label class="form-label small text-muted mb-1">Min Price</label>
                            <select name="min_price" class="form-select form-select-sm rounded-pill">
                                <option value="">Any</option>
                                <option value="300000">$300,000</option>
                                <option value="500000">$500,000</option>
                                <option value="750000">$750,000</option>
                                <option value="1000000">$1,000,000</option>
                            </select>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <label class="form-label small text-muted mb-1">Max Price</label>
                            <select name="max_price" class="form-select form-select-sm rounded-pill">
                                <option value="">Any</option>
                                <option value="600000">$600,000</option>
                                <option value="900000">$900,000</option>
                                <option value="1500000">$1,500,000</option>
                                <option value="2500000">$2,500,000+</option>
                            </select>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <label class="form-label small text-muted mb-1">Bedrooms</label>
                            <select name="bedrooms" class="form-select form-select-sm rounded-pill">
                                <option value="">Any</option>
                                <option value="1">1+</option>
                                <option value="2">2+</option>
                                <option value="3">3+</option>
                                <option value="4">4+</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <hr class="section-divider">
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabButtons = document.querySelectorAll('#propertySearchTabs .nav-link');
        const typeInput = document.getElementById('searchTypeInput');

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                tabButtons.forEach(function (b) {
                    b.classList.remove('active');
                    b.setAttribute('aria-selected', 'false');
                });
                btn.classList.add('active');
                btn.setAttribute('aria-selected', 'true');
                if (typeInput) {
                    typeInput.value = btn.getAttribute('data-search-type') || 'buy';
                }
            });
        });
    });
</script>

