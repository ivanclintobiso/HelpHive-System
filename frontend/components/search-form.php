<div class="desktop-search">
<form method="get" action="search.php" class="search-form">

    <div class="search-row">

        <div class="input-box keyword-box">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/search-searchoppurtunitiespage.png" alt="" class="field-icon">
            <input type="text"
                   name="keyword"
                   value="<?php echo safe($keyword); ?>"
                   placeholder="Search by keyword, skill, or interest">
        </div>

        <div class="input-box location-box">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/location-searchoppurtunitiespage.png" alt="" class="field-icon">
            <input type="text"
                   name="location"
                   id="location-input"
                   value="<?php echo safe($location); ?>"
                   placeholder="Enter a location">
            <button type="button" id="clear-location" class="clear-location-button">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <button type="submit" class="search-button">Search</button>

    </div>


    <div class="filter-row">

        <div class="filters-label">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/filters-searchoppurtunitiespage.png" alt="" class="filters-icon">
            <span>Filters</span>
        </div>

        <div class="filter-dropdown">
            <button type="button" class="dropdown-button <?php echo getChipClass($selectedLocationTypes); ?>">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/images/locationtype-searchoppurtunitiespage.png" alt="" class="filter-icon">
                <span><?php echo safe($locationTypeLabel); ?></span>
                <i class="fa-solid fa-chevron-up chevron"></i>
            </button>

            <div class="dropdown-menu">
                <?php foreach ($locationTypeOptions as $value => $label) { ?>
                    <label class="dropdown-option">
                        <input type="checkbox"
                               name="location_type[]"
                               value="<?php echo $value; ?>"
                               <?php echo isChecked($value, $selectedLocationTypes); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="filter-dropdown">
            <button type="button" class="dropdown-button <?php echo getChipClass($selectedCauses); ?>">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/images/causeareas-searchoppurtunitiespage.png" alt="" class="filter-icon">
                <span><?php echo safe($causeLabel); ?></span>
                <i class="fa-solid fa-chevron-up chevron"></i>
            </button>

            <div class="dropdown-menu">
                <?php foreach ($causeOptions as $value => $label) { ?>
                    <label class="dropdown-option">
                        <input type="checkbox"
                               name="cause[]"
                               value="<?php echo $value; ?>"
                               <?php echo isChecked($value, $selectedCauses); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="filter-dropdown">
            <button type="button" class="dropdown-button <?php echo getChipClass($selectedGoodFor); ?>">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/images/goodfor-searchoppurtunitiespage.png" alt="" class="filter-icon">
                <span><?php echo safe($goodForLabel); ?></span>
                <i class="fa-solid fa-chevron-up chevron"></i>
            </button>

            <div class="dropdown-menu">
                <?php foreach ($goodForOptions as $value => $label) { ?>
                    <label class="dropdown-option">
                        <input type="checkbox"
                               name="good_for[]"
                               value="<?php echo $value; ?>"
                               <?php echo isChecked($value, $selectedGoodFor); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="filter-dropdown">
            <button type="button" class="dropdown-button <?php echo getChipClass($selectedDurations); ?>">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/images/duration-searchoppurtunitiespage.png" alt="" class="filter-icon">
                <span><?php echo safe($durationLabel); ?></span>
                <i class="fa-solid fa-chevron-up chevron"></i>
            </button>

            <div class="dropdown-menu">
                <?php foreach ($durationOptions as $value => $label) { ?>
                    <label class="dropdown-option">
                        <input type="checkbox"
                               name="duration[]"
                               value="<?php echo $value; ?>"
                               <?php echo isChecked($value, $selectedDurations); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="filter-dropdown">
            <button type="button" class="dropdown-button <?php echo $dateClass; ?>">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/images/date-searchoppurtunitiespage.png" alt="" class="filter-icon">
                <span><?php echo safe($dateLabel); ?></span>
                <i class="fa-solid fa-chevron-up chevron"></i>
            </button>

            <div class="dropdown-menu">
                <label class="date-option">
                    Show opportunities from:
                    <input type="date" name="date" value="<?php echo safe($fromDate); ?>">
                </label>
            </div>
        </div>

        <div class="filter-dropdown">
            <button type="button" class="dropdown-button <?php echo getChipClass($selectedSkills); ?>">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/images/skills-searchoppurtunitiespage.png" alt="" class="filter-icon">
                <span><?php echo safe($skillLabel); ?></span>
                <i class="fa-solid fa-chevron-up chevron"></i>
            </button>

            <div class="dropdown-menu">
                <?php foreach ($skillOptions as $value => $label) { ?>
                    <label class="dropdown-option">
                        <input type="checkbox"
                               name="skill[]"
                               value="<?php echo $value; ?>"
                               <?php echo isChecked($value, $selectedSkills); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <?php if ($hasFilters) { ?>
            <a href="search.php" class="clear-filters-button" title="Clear all filters">
                <i class="fa-solid fa-xmark"></i>
            </a>
        <?php } ?>

    </div>

</form>
</div>


<div class="mobile-search-bar">

    <button type="button" class="mobile-search-trigger" id="mobile-search-open">
        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/search-searchoppurtunitiespage.png" alt="" class="mobile-bar-icon">
        <span>Search opportunities</span>
    </button>

    <button type="button" class="mobile-filter-trigger" id="mobile-filter-open" aria-label="Open filters">
        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/filter.svg" alt="" class="mobile-bar-icon">
        <span>Filters</span>
    </button>

</div>


<div class="mobile-panel" id="mobile-search-panel">

    <div class="mobile-panel-head">
        <span class="mobile-panel-title">Search</span>
        <button type="button" class="mobile-panel-close" data-close-panel="mobile-search-panel" aria-label="Close search">&times;</button>
    </div>

    <form method="get" action="search.php" class="mobile-panel-form">

        <div class="mobile-field">
            <label for="mobile-keyword">Search by keyword, skill, or interest</label>
            <input type="text" id="mobile-keyword" name="keyword" value="<?php echo safe($keyword); ?>">
        </div>

        <div class="mobile-field">
            <label for="mobile-location">Enter a location</label>
            <input type="text" id="mobile-location" name="location" value="<?php echo safe($location); ?>">
        </div>

        <?php foreach ($selectedLocationTypes as $value) { ?>
            <input type="hidden" name="location_type[]" value="<?php echo safe($value); ?>">
        <?php } ?>
        <?php foreach ($selectedCauses as $value) { ?>
            <input type="hidden" name="cause[]" value="<?php echo safe($value); ?>">
        <?php } ?>
        <?php foreach ($selectedGoodFor as $value) { ?>
            <input type="hidden" name="good_for[]" value="<?php echo safe($value); ?>">
        <?php } ?>
        <?php foreach ($selectedDurations as $value) { ?>
            <input type="hidden" name="duration[]" value="<?php echo safe($value); ?>">
        <?php } ?>
        <?php foreach ($selectedSkills as $value) { ?>
            <input type="hidden" name="skill[]" value="<?php echo safe($value); ?>">
        <?php } ?>
        <?php if ($fromDate != "") { ?>
            <input type="hidden" name="date" value="<?php echo safe($fromDate); ?>">
        <?php } ?>

        <div class="mobile-panel-actions">
            <a href="search.php" class="mobile-action-outline">Clear Search</a>
            <button type="submit" class="mobile-action-solid">Search</button>
        </div>

    </form>

</div>


<div class="mobile-panel" id="mobile-filter-panel">

    <div class="mobile-panel-head">
        <span class="mobile-panel-title">Filters</span>
        <button type="button" class="mobile-panel-close" data-close-panel="mobile-filter-panel" aria-label="Close filters">&times;</button>
    </div>

    <form method="get" action="search.php" class="mobile-panel-form mobile-filter-form">

        <input type="hidden" name="keyword" value="<?php echo safe($keyword); ?>">
        <input type="hidden" name="location" value="<?php echo safe($location); ?>">

        <div class="mobile-filter-group">
            <button type="button" class="mobile-filter-toggle">Location Type<i class="fa-solid fa-chevron-down"></i></button>
            <div class="mobile-filter-body">
                <?php foreach ($locationTypeOptions as $value => $label) { ?>
                    <label class="mobile-filter-option">
                        <input type="checkbox" name="location_type[]" value="<?php echo $value; ?>" <?php echo isChecked($value, $selectedLocationTypes); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="mobile-filter-group">
            <button type="button" class="mobile-filter-toggle">Cause Areas<i class="fa-solid fa-chevron-down"></i></button>
            <div class="mobile-filter-body">
                <?php foreach ($causeOptions as $value => $label) { ?>
                    <label class="mobile-filter-option">
                        <input type="checkbox" name="cause[]" value="<?php echo $value; ?>" <?php echo isChecked($value, $selectedCauses); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="mobile-filter-group">
            <button type="button" class="mobile-filter-toggle">Good For<i class="fa-solid fa-chevron-down"></i></button>
            <div class="mobile-filter-body">
                <?php foreach ($goodForOptions as $value => $label) { ?>
                    <label class="mobile-filter-option">
                        <input type="checkbox" name="good_for[]" value="<?php echo $value; ?>" <?php echo isChecked($value, $selectedGoodFor); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="mobile-filter-group">
            <button type="button" class="mobile-filter-toggle">Duration<i class="fa-solid fa-chevron-down"></i></button>
            <div class="mobile-filter-body">
                <?php foreach ($durationOptions as $value => $label) { ?>
                    <label class="mobile-filter-option">
                        <input type="checkbox" name="duration[]" value="<?php echo $value; ?>" <?php echo isChecked($value, $selectedDurations); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="mobile-filter-group">
            <button type="button" class="mobile-filter-toggle">Date<i class="fa-solid fa-chevron-down"></i></button>
            <div class="mobile-filter-body">
                <label class="mobile-filter-option mobile-filter-date">
                    Show opportunities from:
                    <input type="date" name="date" value="<?php echo safe($fromDate); ?>">
                </label>
            </div>
        </div>

        <div class="mobile-filter-group">
            <button type="button" class="mobile-filter-toggle">Skills<i class="fa-solid fa-chevron-down"></i></button>
            <div class="mobile-filter-body">
                <?php foreach ($skillOptions as $value => $label) { ?>
                    <label class="mobile-filter-option">
                        <input type="checkbox" name="skill[]" value="<?php echo $value; ?>" <?php echo isChecked($value, $selectedSkills); ?>>
                        <?php echo $label; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="mobile-panel-actions">
            <a href="search.php" class="mobile-action-outline">Clear Filters</a>
            <button type="submit" class="mobile-action-solid">Apply Filters</button>
        </div>

    </form>

</div>
