<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Search Opportunities";
$pageCss = "search";

include __DIR__ . "/../../backend/settings/guest-connection.php";
include __DIR__ . "/../../backend/database-queries/opportunity-queries.php";
include __DIR__ . "/../../backend/database-queries/user-queries.php";

include __DIR__ . "/../../backend/settings/search-form-data.php";

function makePageLink($pageNumber) {
    $queryData = $_GET;
    $queryData["page"] = $pageNumber;

    return "search.php?" . http_build_query($queryData);
}


$hasMyOrganization = false;

if (isset($_SESSION["user_id"])) {
    include __DIR__ . "/../../backend/database-queries/organization-queries.php";

    $myOrganization = getMyOrganization($connection, $_SESSION["user_id"]);

    if ($myOrganization != null) {
        $hasMyOrganization = true;
    }
}

if (!$hasMyOrganization) {
    $searchView = "all";
}

if ($searchView == "mine") {
    $allResults = getMyOrganizationCards($connection, $_SESSION["user_id"]);
} else {
    $allResults = searchOpportunities($connection, $filters);
}

$totalResults = count($allResults);

$resultsPerPage = 5;
$totalPages = ceil($totalResults / $resultsPerPage);
if ($totalPages < 1) {
    $totalPages = 1;
}

$pageNumber = 1;
if (isset($_GET["page"])) {
    $pageNumber = (int) $_GET["page"];
}
if ($pageNumber < 1) {
    $pageNumber = 1;
}
if ($pageNumber > $totalPages) {
    $pageNumber = $totalPages;
}

$startIndex = ($pageNumber - 1) * $resultsPerPage;
$pageResults = array_slice($allResults, $startIndex, $resultsPerPage);

$countText = $totalResults . " Opportunities";
if ($totalResults == 1) {
    $countText = "1 Opportunity";
}

include __DIR__ . "/../components/header.php";

$savedIds = [];

if ($isLoggedIn) {
    include __DIR__ . "/../../backend/database-queries/saved-opportunity-queries.php";

    $savedIds = getSavedOpportunityIds($connection, $_SESSION["user_id"]);
}
?>

<?php include __DIR__ . "/../components/search-form.php"; ?>


<main class="results-section">

    <?php if ($hasMyOrganization) { ?>
        <div class="view-tabs">
            <a href="search.php" class="view-tab <?php if ($searchView == "all") { echo "active"; } ?>">
                All Opportunities
            </a>

            <a href="search.php?view=mine" class="view-tab <?php if ($searchView == "mine") { echo "active"; } ?>">
                My Organization's Opportunities
            </a>
        </div>
    <?php } ?>

    <p class="result-count"><?php echo $countText; ?></p>

    <?php if ($totalResults == 0 && $searchView == "mine") { ?>
        <div class="no-results">
            <h3>Your organization has no posted opportunities yet</h3>
            <p>Opportunities you publish will show up here, even while they wait for admin approval.</p>
            <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/publish-opportunity.php" class="clear-link">Post an opportunity</a>
        </div>
    <?php } ?>

    <?php if ($totalResults == 0 && $searchView == "all") { ?>
        <div class="no-results">
            <h3>No opportunities found</h3>
            <p>Try changing your keyword, location, or filters.</p>
            <a href="search.php" class="clear-link">Clear all filters</a>
        </div>
    <?php } ?>

    <?php foreach ($pageResults as $opportunity) { ?>

        <?php
            $cardLink = BASE_URL . "/frontend/pages/opportunity.php?id=" . $opportunity["id"];

            if ($searchView == "mine" && $opportunity["status_text"] != "Live") {
                $cardLink = BASE_URL . "/frontend/pages/organization/my-organization.php";
            }
        ?>

        <article class="opportunity-card" data-url="<?php echo $cardLink; ?>">

            <div class="card-image">
                <img src="<?php echo $opportunity["image_url"]; ?>"
                     alt="<?php echo safe($opportunity["title"]); ?>">
            </div>

            <div class="card-body">

                <?php
                    $bookmarkClass = "bookmark-button";

                    if (in_array($opportunity["id"], $savedIds)) {
                        $bookmarkClass = "bookmark-button saved";
                    }
                ?>

                <button type="button"
                        class="<?php echo $bookmarkClass; ?>"
                        data-id="<?php echo $opportunity["id"]; ?>"
                        data-url="<?php echo BASE_URL; ?>/backend/form-actions/save-opportunity-action.php"
                        title="Save opportunity">
                    <img src="<?php echo BASE_URL; ?>/frontend/assets/images/saveoppurtunity-searchoppurtunitiespage.png" alt="" class="bookmark-icon">
                </button>

                <?php if ($searchView == "mine") { ?>
                    <span class="status-badge <?php echo $opportunity["status_class"]; ?>">
                        <?php echo $opportunity["status_text"]; ?>
                    </span>
                <?php } ?>

                <h3 class="card-title">
                    <a href="<?php echo $cardLink; ?>">
                        <?php echo safe($opportunity["title"]); ?>
                    </a>
                </h3>

                <p class="card-organization"><?php echo safe($opportunity["organization"]); ?></p>

                <?php foreach ($opportunity["causes"] as $cause) { ?>
                    <?php if (isset($causeOptions[$cause])) { ?>
                        <span class="cause-tag cause-<?php echo $cause; ?>">
                            <?php echo $causeOptions[$cause]; ?>
                        </span>
                    <?php } ?>
                <?php } ?>

                <hr class="card-line">

                <p class="card-description"><?php echo safe($opportunity["description"]); ?></p>

                <div class="card-tags">

                    <?php if ($opportunity["location_type"] == "Remote") { ?>
                        <span class="tag tag-remote">Remote</span>
                    <?php } else { ?>
                        <span class="tag tag-onsite">On-site</span>
                    <?php } ?>

                    <span class="tag">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/location-searchoppurtunitiespage.png" alt="" class="tag-icon">
                        <?php echo safe($opportunity["city"]); ?>
                    </span>

                    <span class="tag">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/date-searchoppurtunitiespage.png" alt="" class="tag-icon">
                        <?php echo safe($opportunity["date_text"]); ?>
                    </span>

                    <span class="tag">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/goodfor-searchoppurtunitiespage.png" alt="" class="tag-icon">
                        Good for <?php echo safe($opportunity["good_for"]); ?>
                    </span>

                    <span class="tag">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/duration-searchoppurtunitiespage.png" alt="" class="tag-icon">
                        <?php echo safe(isset($durationOptions[$opportunity["duration"]]) ? $durationOptions[$opportunity["duration"]] : "Not set"); ?>
                    </span>

                </div>

            </div>

        </article>

    <?php } ?>


    <?php if ($totalResults > 0) { ?>
        <div class="pagination">

            <?php if ($pageNumber > 1) { ?>
                <a href="<?php echo makePageLink($pageNumber - 1); ?>" class="page-arrow">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
            <?php } else { ?>
                <span class="page-arrow disabled">
                    <i class="fa-solid fa-chevron-left"></i>
                </span>
            <?php } ?>

            <?php for ($number = 1; $number <= $totalPages; $number++) { ?>
                <a href="<?php echo makePageLink($number); ?>"
                   class="page-number <?php if ($number == $pageNumber) { echo "active"; } ?>">
                    <?php echo $number; ?>
                </a>
            <?php } ?>

            <?php if ($pageNumber < $totalPages) { ?>
                <a href="<?php echo makePageLink($pageNumber + 1); ?>" class="page-arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            <?php } else { ?>
                <span class="page-arrow disabled">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>
            <?php } ?>

        </div>
    <?php } ?>

</main>

<?php include __DIR__ . "/../components/unsave-modal.php"; ?>
<?php include __DIR__ . "/../components/saved-toast.php"; ?>

<script src="<?php echo BASE_URL; ?>/frontend/assets/js/search-filter.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/unsave-modal.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/bookmark-toggle.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/search-card.js"></script>

<?php include __DIR__ . "/../components/footer.php"; ?>